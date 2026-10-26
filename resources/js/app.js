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
}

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
