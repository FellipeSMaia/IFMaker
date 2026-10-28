// O Alpine é carregado e iniciado pelo Livewire (v4). Iniciar outra instância aqui
// quebra wire:click, wire:model e $wire ("Detected multiple instances of Alpine").

// Rótulos das tabelas responsivas: copia o texto de cada <th> para o data-label do <td> correspondente.
// Reaplica quando o Livewire troca o conteúdo da página.
function rotularTabelas() {
    document.querySelectorAll('table.data-table').forEach((tabela) => {
        const cabecalhos = Array.from(tabela.querySelectorAll('thead th')).map((th) => th.textContent.trim());
        tabela.querySelectorAll('tbody tr').forEach((linha) => {
            Array.from(linha.children).forEach((celula, indice) => {
                if (celula.tagName !== 'TD' || celula.hasAttribute('colspan')) return;
                const rotulo = cabecalhos[indice] ?? '';
                if (celula.getAttribute('data-label') !== rotulo) celula.setAttribute('data-label', rotulo);
            });
        });
    });
}

let rotuloAgendado = false;
new MutationObserver(() => {
    if (rotuloAgendado) return;
    rotuloAgendado = true;
    requestAnimationFrame(() => {
        rotuloAgendado = false;
        rotularTabelas();
    });
}).observe(document.documentElement, { childList: true, subtree: true });

document.addEventListener('DOMContentLoaded', rotularTabelas);

// Tema de cores: claro (padrão), escuro ("dark") ou alto contraste ("contrast").
// A escolha fica no localStorage e é aplicada antes da pintura por layouts/theme-init.blade.php.
const CHAVE_TEMA = 'ifmaker-theme';

function temaAtual() {
    return document.documentElement.getAttribute('data-theme') || 'light';
}

function marcarTemaNosMenus() {
    const atual = temaAtual();
    document.querySelectorAll('[data-theme-option]').forEach((opcao) => {
        opcao.setAttribute('aria-checked', String(opcao.dataset.themeOption === atual));
    });
}

function aplicarTema(tema, salvar = true) {
    if (tema === 'dark' || tema === 'contrast') {
        document.documentElement.setAttribute('data-theme', tema);
    } else {
        tema = 'light';
        document.documentElement.removeAttribute('data-theme');
    }

    if (salvar) {
        try {
            localStorage.setItem(CHAVE_TEMA, tema);
        } catch (e) {
            // armazenamento indisponível (modo privado): o tema vale só até recarregar
        }
    }

    marcarTemaNosMenus();
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: tema } }));
}

window.aplicarTema = aplicarTema;
window.temaAtual = temaAtual;

function fecharMenusDeTema(exceto = null) {
    document.querySelectorAll('[data-theme-toggle]').forEach((seletor) => {
        if (seletor === exceto) return;
        const menu = seletor.querySelector('.theme-menu');
        const botao = seletor.querySelector('[data-theme-trigger]');
        if (menu && !menu.hidden) {
            menu.hidden = true;
            botao?.setAttribute('aria-expanded', 'false');
        }
    });
}

document.addEventListener('click', (evento) => {
    const opcao = evento.target.closest('[data-theme-option]');
    if (opcao) {
        aplicarTema(opcao.dataset.themeOption);
        fecharMenusDeTema();
        opcao.closest('[data-theme-toggle]')?.querySelector('[data-theme-trigger]')?.focus();
        return;
    }

    const gatilho = evento.target.closest('[data-theme-trigger]');
    if (gatilho) {
        const seletor = gatilho.closest('[data-theme-toggle]');
        const menu = seletor.querySelector('.theme-menu');
        fecharMenusDeTema(seletor);
        menu.hidden = !menu.hidden;
        gatilho.setAttribute('aria-expanded', String(!menu.hidden));
        if (!menu.hidden) menu.querySelector('[aria-checked="true"]')?.focus();
        return;
    }

    fecharMenusDeTema();
});

document.addEventListener('keydown', (evento) => {
    if (evento.key !== 'Escape') return;
    fecharMenusDeTema();
});

// Mantém várias abas sincronizadas
window.addEventListener('storage', (evento) => {
    if (evento.key === CHAVE_TEMA) aplicarTema(evento.newValue, false);
});

document.addEventListener('DOMContentLoaded', marcarTemaNosMenus);

/*
|--------------------------------------------------------------------------
| Sistema Global de Confirmação e Alertas (Substituto de alert/confirm)
|--------------------------------------------------------------------------
| Permite abrir modais modernos via:
| 1. window.$confirm({ title, message, type, onConfirm, ... })
| 2. const ok = await window.$confirm({ ... })
| 3. window.$alert({ title, message, type })
| 4. $dispatch('open-modal', { ... }) no Alpine
*/

window.$confirm = function (options = {}) {
    if (typeof options === 'string') {
        options = { message: options };
    }

    // Se nenhuma callback onConfirm foi informada, retorna uma Promise para uso com await
    if (!options.onConfirm && typeof Promise !== 'undefined') {
        return new Promise((resolve) => {
            window.dispatchEvent(
                new CustomEvent('open-modal', {
                    detail: {
                        ...options,
                        _resolve: resolve,
                    },
                })
            );
        });
    }

    window.dispatchEvent(
        new CustomEvent('open-modal', {
            detail: options,
        })
    );
};

window.$alert = function (options = {}) {
    if (typeof options === 'string') {
        options = { message: options };
    }

    return window.$confirm({
        title: options.title || 'Aviso',
        message: options.message,
        type: options.type || 'info',
        confirmText: options.confirmText || 'OK',
        isAlert: true,
    });
};

// Registra os mágicos $confirm e $alert no Alpine (carregado via Livewire ou standalone)
const registrarMagicsAlpine = () => {
    if (window.Alpine) {
        if (!window.Alpine.$confirm) {
            window.Alpine.magic('confirm', () => (options) => window.$confirm(options));
        }
        if (!window.Alpine.$alert) {
            window.Alpine.magic('alert', () => (options) => window.$alert(options));
        }
    }
};

document.addEventListener('alpine:init', registrarMagicsAlpine);
if (window.Alpine) {
    registrarMagicsAlpine();
}

// Intercepta automaticamente a diretiva wire:confirm do Livewire para utilizar nosso modal moderno
const interceptarLivewireConfirm = () => {
    if (window.Livewire?.hook) {
        window.Livewire.hook('directive.init', ({ el, directive }) => {
            if (directive.name === 'confirm') {
                const message = (directive.expression || 'Tem certeza que deseja continuar?').replaceAll('\\n', '\n');
                el.__livewire_confirm = (action, instead) => {
                    window.$confirm({
                        title: 'Confirmar ação',
                        message: message,
                        type: 'danger',
                        confirmText: 'Confirmar',
                        cancelText: 'Cancelar',
                        onConfirm: () => action(),
                        onCancel: () => instead(),
                    });
                };
            }
        });
    }
};

document.addEventListener('livewire:init', interceptarLivewireConfirm);
if (window.Livewire) {
    interceptarLivewireConfirm();
}


