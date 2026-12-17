// Cor fixa de cada etapa do lead: a mesma no Leads, no Pipeline e no detalhe do lead (categorias na ordem).
export const STAGE_COLORS = {
    novo_lead: 'var(--lap-cat-1)',
    contato_feito: 'var(--lap-cat-2)',
    qualificacao: 'var(--lap-cat-3)',
    cotacao: 'var(--lap-cat-4)',
    negociacao: 'var(--lap-cat-5)',
    fechado: 'var(--lap-cat-6)',
}

export const stageColor = (value) => STAGE_COLORS[value] ?? 'var(--neutro-9)'
