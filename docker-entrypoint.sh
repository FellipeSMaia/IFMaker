
#!/bin/sh
set -eu

echo "DIAGNOSTICO: docker-entrypoint.sh foi iniciado."

: "${TS_AUTHKEY:?Configure TS_AUTHKEY nas variáveis do Render}"
DB_TAILSCALE_HOST="${DB_TAILSCALE_HOST:-100.97.106.114}"

SOCKET=/var/run/tailscale/tailscaled.sock
mkdir -p /var/run/tailscale

cleanup() {
    [ -n "${GOST_PID:-}" ] && kill "$GOST_PID" 2>/dev/null || true
    [ -n "${TAILSCALED_PID:-}" ] && kill "$TAILSCALED_PID" 2>/dev/null || true
}
trap cleanup EXIT INT TERM

# Inicia o Tailscale em modo userspace.
tailscaled \
    --tun=userspace-networking \
    --state=mem: \
    --socket="$SOCKET" \
    --socks5-server=127.0.0.1:1055 &

TAILSCALED_PID=$!


# Aguarda o socket de controle do Tailscale.
echo "DIAGNOSTICO: aguardando socket do Tailscale."

i=0
until [ -S "$SOCKET" ]; do
    i=$((i + 1))

    if ! kill -0 "$TAILSCALED_PID" 2>/dev/null; then
        echo "ERRO: processo tailscaled encerrou."
        exit 1
    fi

    if [ "$i" -ge 30 ]; then
        echo "ERRO: socket do Tailscale nao foi criado."
        exit 1
    fi

    sleep 1
done

echo "DIAGNOSTICO: socket criado."

echo "DIAGNOSTICO: comando status respondeu."
cat /tmp/tailscale-status.log || true



# Autentica o dispositivo.
echo "DIAGNOSTICO: iniciando autenticacao Tailscale."

if tailscale --socket="$SOCKET" up \
    --auth-key="$TS_AUTHKEY" \
    --hostname=render-ifmaker \
    --accept-dns=false; then
    echo "DIAGNOSTICO: autenticacao concluida."
else
    echo "ERRO: autenticacao Tailscale falhou."
    exit 1
fi

echo "DIAGNOSTICO: verificando estado do Tailscale."

if tailscale --socket="$SOCKET" status >/tmp/tailscale-final-status.log 2>&1; then
    echo "DIAGNOSTICO: comando status terminou."
else
    echo "ERRO_DIAGNOSTICO: comando status retornou erro."
fi

cat /tmp/tailscale-final-status.log || true


# Inicia o encaminhador TCP pelo proxy SOCKS5.
gost \
    -L="tcp://127.0.0.1:3307/${DB_TAILSCALE_HOST}:3306" \
    -F="socks5://127.0.0.1:1055" &

GOST_PID=$!
sleep 2

if ! kill -0 "$GOST_PID" 2>/dev/null; then
    echo "ERRO_DIAGNOSTICO: GOST encerrou. Verifique as mensagens anteriores."
    exit 1
fi

echo "DIAGNOSTICO: processo GOST em execução."


# Aguarda a porta local do encaminhador responder.
i=0
until php -r '
$s = @fsockopen("127.0.0.1", 3307, $errno, $errstr, 2);
if (!$s) exit(1);
fclose($s);
' >/dev/null 2>&1; do
    if ! kill -0 "$GOST_PID" 2>/dev/null; then
        echo "Erro: GOST encerrou inesperadamente."
        exit 1
    fi

    i=$((i + 1))
    if [ "$i" -ge 30 ]; then
        echo "Erro: encaminhador não abriu a porta 3307."
        exit 1
    fi
    sleep 1
done


echo "DIAGNOSTICO: testando conexao com MySQL."

i=0
until php -r '
try {
    $dsn = sprintf(
        "mysql:host=127.0.0.1;port=3307;dbname=%s;charset=utf8mb4",
        getenv("DB_DATABASE") ?: "inventario"
    );

    new PDO(
        $dsn,
        getenv("DB_USERNAME") ?: "",
        getenv("DB_PASSWORD") ?: "",
        [PDO::ATTR_TIMEOUT => 3]
    );

    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "ERRO PDO: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
'; do
    i=$((i + 1))

    if [ "$i" -ge 10 ]; then
        echo "ERRO: teste de conexao com MySQL excedeu as tentativas."
        exit 1
    fi

    sleep 2
done

echo "DIAGNOSTICO: conexao MySQL confirmada."
echo "DIAGNOSTICO: executando config:cache."

php artisan config:cache

echo "DIAGNOSTICO: config:cache concluido."
echo "DIAGNOSTICO: iniciando Apache."

exec apache2-foreground
