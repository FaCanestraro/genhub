// Cor fixa de cada tipo de criação: a mesma no Dashboard, no Histórico e na Galeria.
// Começa na categoria 2 porque a 1 (amarela) se confunde com o selo de alerta ("Pausada").
export const TYPE_COLORS = {
    image: 'var(--lap-cat-2)',
    video: 'var(--lap-cat-3)',
    carousel: 'var(--lap-cat-4)',
    text: 'var(--lap-cat-5)',
    cartaz: 'var(--lap-cat-6)',
    tabloide: 'var(--lap-cat-7)',
}

export const typeColor = (type) => TYPE_COLORS[type] ?? 'var(--neutro-9)'
