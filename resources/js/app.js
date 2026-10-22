

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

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
