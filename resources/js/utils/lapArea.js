import { onMounted, onUnmounted } from 'vue'

// Escopo do estilo escuro no <body> (as janelas com Teleport também ficam dentro dele).
// Usado pelo AppLayout e pelo AdminLayout: ao trocar de um para o outro, só desliga
// se nenhum layout com .lap-app ficou na tela.
export function useLapArea() {
    onMounted(() => document.body.classList.add('lap-area'))
    onUnmounted(() => setTimeout(() => {
        if (!document.querySelector('.lap-app')) document.body.classList.remove('lap-area')
    }))
}
