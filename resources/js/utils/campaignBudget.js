// Orçamento por status das campanhas: a mesma conta e as mesmas cores no Dashboard e em Campanhas.
// Em andamento acende na marca; parado em alerta; o resto (rascunho, concluída, arquivada) fica neutro.
export const STATUS_LABELS = { draft: 'Rascunho', active: 'Ativa', paused: 'Pausada', finished: 'Concluída', archived: 'Arquivada' }
export const STATUS_COLORS = { draft: 'var(--neutro-9)', active: 'var(--lap-dado)', paused: 'var(--cor-alerta)', finished: 'var(--cor-texto-3)', archived: 'var(--neutro-8)' }

export const totalBudget = (campaigns) => campaigns.reduce((s, c) => s + Number(c.budget || 0), 0)

export function budgetByStatus(campaigns) {
    const total = totalBudget(campaigns)
    const totals = {}
    for (const c of campaigns) if (Number(c.budget)) totals[c.status] = (totals[c.status] || 0) + Number(c.budget)
    return Object.entries(totals)
        .sort((a, b) => b[1] - a[1])
        .map(([status, value]) => ({
            status,
            value,
            label: STATUS_LABELS[status] || status,
            color: STATUS_COLORS[status] || 'var(--neutro-9)',
            pct: total ? (value / total) * 100 : 0,
        }))
}
