<template>
    <div class="page lap-luz-ambiente flex flex-col gap-6">

        <!-- Topo: saudação, com o dia e a empresa embaixo -->
        <header class="lap-entra flex flex-wrap items-end justify-between gap-4" style="--lap-ordem: 0">
            <div class="flex flex-col gap-2 min-w-0">
                <h1 class="lap-titulo">{{ greeting }}, <span class="lap-apagado">{{ firstName }}</span></h1>
                <p class="text-sm" style="color: var(--cor-texto-2)">
                    {{ weekday }}, {{ dayMonth }} · Visão geral<template v-if="companyName"> da <span style="color: var(--cor-texto)">{{ companyName }}</span></template>
                </p>
            </div>
            <RouterLink v-if="can('generate')" to="/generate" class="btn-primary inline-flex items-center gap-2 h-9 px-4 text-sm font-medium">
                <Sparkles class="w-4 h-4" /> Motor de Criação
            </RouterLink>
        </header>

        <!-- Números: o herói (Criações) + os cartões com a peça de dado real -->
        <div v-if="can('history') || kpis.length" class="lap-entra grid grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr] gap-4" style="--lap-ordem: 1">
            <RouterLink v-if="can('history')" to="/history" class="lap-heroi col-span-2 lg:col-span-1 p-6 flex" style="--lap-heroi-luz-x: 76%; --lap-heroi-luz-y: 72%">
                <div class="lap-heroi-texto flex flex-col gap-3">
                    <p class="text-sm" style="color: var(--cor-texto-2)">Criações</p>
                    <div v-if="loading" class="shimmer h-12 w-24 rounded-md"></div>
                    <p v-else class="lap-numero lap-numero-heroi">{{ generationsTotal }}</p>
                    <p class="lap-variacao">imagens, vídeos e textos</p>
                </div>
                <!-- as 3 últimas criações reais, em placas 3D (decorativo: o número está no texto) -->
                <div v-if="heroStack.length" class="lap-pilha-criacoes" aria-hidden="true">
                    <div class="lap-cena">
                        <span class="lap-chao"></span>
                        <div class="lap-pilha">
                            <div v-for="(c, i) in heroStack" :key="c.id" class="lap-placa" :style="{ '--i': i, zIndex: 3 - i }">
                                <span class="lap-espessura"></span>
                                <span class="lap-face">
                                    <video v-if="c.isVideo" :src="`${c.url}#t=0.1`" muted playsinline preload="metadata"></video>
                                    <img v-else :src="c.url" alt="" loading="lazy" />
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </RouterLink>

            <StatCard v-for="k in kpis" :key="k.label" v-bind="k" :loading="loading">
                <span v-if="k.casas" class="lap-casas mt-1" role="img" :aria-label="k.casas.rotulo" :style="{ '--lap-cor': k.casas.cor }">
                    <span v-for="n in k.casas.cor_n" :key="'c' + n" class="lap-casa-cor"></span>
                    <span v-for="n in k.casas.cinza_n" :key="'g' + n"></span>
                </span>
            </StatCard>
        </div>

        <!-- Atalhos: quietos; no celular rolam de lado numa linha só -->
        <nav v-if="quickActions.length" aria-label="Ações rápidas" class="lap-entra atalhos flex lg:grid lg:grid-cols-4 gap-3 overflow-x-auto" style="--lap-ordem: 2">
            <RouterLink v-for="a in quickActions" :key="a.to" :to="a.to" class="action-card flex-none w-60 lg:w-auto">
                <span class="panel-icon"><component :is="a.icon" class="w-4 h-4" /></span>
                <span class="min-w-0">
                    <span class="block text-sm font-medium" style="color: var(--cor-texto)">{{ a.title }}</span>
                    <span class="block text-xs truncate" style="color: var(--cor-texto-3)">{{ a.text }}</span>
                </span>
            </RouterLink>
        </nav>

        <!-- Main grid -->
        <div class="lap-entra grid grid-cols-1 lg:grid-cols-3 gap-4" style="--lap-ordem: 3">

            <!-- Duas colunas: o trabalho à esquerda, o que pede atenção à direita (sem buraco) -->
            <div class="lg:col-span-2 flex flex-col gap-4 min-w-0">
                <!-- Criações recentes -->
                <Panel v-if="can('history')" title="Criações recentes" :icon="Images" to="/history" link-label="Ver histórico">
                    <div v-if="loading" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div v-for="i in 8" :key="i" class="shimmer aspect-square rounded-xl"></div>
                    </div>
                    <EmptyState
                        v-else-if="!creations.length"
                        :icon="Images"
                        title="Nenhuma criação ainda"
                        text="Gere sua primeira imagem ou vídeo e ela aparece aqui."
                        :cta-to="can('generate') ? '/generate' : null"
                        cta-label="Motor de Criação"
                    />
                    <div v-else class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <RouterLink
                            v-for="c in creations"
                            :key="c.id"
                            to="/history"
                            class="criacao group relative aspect-square rounded-xl overflow-hidden"
                        >
                            <video v-if="c.isVideo" :src="`${c.url}#t=0.1`" muted playsinline preload="metadata" class="w-full h-full object-cover"></video>
                            <img v-else :src="c.url" :alt="c.label" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                            <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 px-3 py-2 text-xs text-white bg-gradient-to-t from-black/80 to-transparent">
                                <span class="flex items-center gap-2"><span class="lap-bolinha" :style="{ '--lap-cor': c.color }"></span>{{ c.label }}</span>
                                <span class="font-mono" style="color: rgb(255 255 255 / .75)">{{ c.when }}</span>
                            </span>
                        </RouterLink>
                    </div>
                </Panel>

                <!-- Campanhas -->
                <Panel v-if="can('campaigns')" title="Campanhas recentes" :icon="Megaphone" to="/campaigns" link-label="Ver todas">
                    <div v-if="loading" class="flex flex-col gap-2">
                        <div v-for="i in 4" :key="i" class="shimmer h-14 rounded-xl"></div>
                    </div>
                    <EmptyState
                        v-else-if="!recentCampaigns.length"
                        :icon="Megaphone"
                        title="Nenhuma campanha ainda"
                        text="Organize suas ações e criativos por campanha."
                        :cta-to="auth.can('campaigns', 'create') ? '/campaigns' : null"
                        cta-label="Nova campanha"
                    />
                    <ul v-else class="flex flex-col gap-2">
                        <li v-for="c in recentCampaigns" :key="c.id">
                            <RouterLink :to="`/campaigns/${c.id}`" class="list-row flex items-center gap-4 px-4 py-3 rounded-xl">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium truncate" style="color: var(--cor-texto)">{{ c.name }}</p>
                                    <p class="lap-rotulo mt-1">{{ c.actions_count || 0 }} {{ c.actions_count === 1 ? 'ação' : 'ações' }}</p>
                                </div>
                                <span v-if="Number(c.budget)" class="lap-barra-valor hidden sm:inline-flex text-sm flex-shrink-0" style="--lap-cor: var(--lap-dado)">
                                    <span class="lap-barra-trilho" style="width: 64px" aria-hidden="true"><span class="lap-barra-cheia" :style="{ width: Math.max(4, budgetPct(c) * 0.64) + 'px' }"></span></span>
                                    <span class="lap-barra-num">R$ {{ numberToCurrency(c.budget) }}</span>
                                </span>
                                <StatusBadge :status="c.status" class="flex-shrink-0" />
                            </RouterLink>
                        </li>
                    </ul>
                </Panel>

            </div>
            <div class="flex flex-col gap-4 min-w-0">
                <!-- Tarefas -->
                <Panel v-if="can('tasks')" title="Tarefas pendentes" :icon="CheckSquare" to="/tasks">
                    <div v-if="loading" class="flex flex-col gap-2">
                        <div v-for="i in 4" :key="i" class="shimmer h-12 rounded-xl"></div>
                    </div>
                    <EmptyState v-else-if="!openTasks.length" :icon="PartyPopper" title="Nada pendente" text="Todas as tarefas estão em dia." />
                    <ul v-else class="flex flex-col gap-2">
                        <li v-for="t in openTasks.slice(0, 6)" :key="t.id" class="list-row flex items-center gap-3 px-3 py-3 rounded-xl">
                            <button
                                v-if="auth.can('tasks', 'edit')"
                                type="button"
                                @click="completeTask(t)"
                                :aria-label="`Concluir tarefa ${t.titulo}`"
                                class="tarefa-check w-5 h-5 flex-shrink-0 rounded-md border flex items-center justify-center group"
                            >
                                <Check class="w-3 h-3 opacity-0 group-hover:opacity-100" />
                            </button>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm truncate" style="color: var(--cor-texto)">{{ t.titulo }}</p>
                                <p v-if="t.lead?.nome" class="text-xs truncate" style="color: var(--cor-texto-3)">{{ t.lead.nome }}</p>
                            </div>
                            <span v-if="t.prazo" class="lap-rotulo flex-shrink-0" :style="isOverdue(t) ? 'color: var(--cor-perigo)' : null">
                                {{ dueLabel(t.prazo) }}
                            </span>
                        </li>
                    </ul>
                </Panel>

                <!-- Orçamento -->
                <Panel v-if="can('campaigns')" title="Orçamento por status" :icon="Wallet">
                    <div v-if="loading" class="flex flex-col gap-3">
                        <div class="shimmer h-8 w-32 rounded-md"></div>
                        <div class="shimmer h-3 rounded-full"></div>
                        <div v-for="i in 3" :key="i" class="shimmer h-5 rounded-md"></div>
                    </div>
                    <EmptyState v-else-if="!budgetByStatus.length" :icon="Wallet" title="Sem orçamento definido" text="Defina um orçamento nas campanhas para acompanhar aqui." />
                    <div v-else class="flex flex-col gap-5">
                        <div>
                            <p class="text-sm" style="color: var(--cor-texto-2)">Total em campanhas</p>
                            <p class="lap-numero mt-1">R$ {{ numberToCurrency(totalBudget) }}</p>
                        </div>
                        <div class="lap-composicao" role="img" :aria-label="budgetAria">
                            <span v-for="row in budgetByStatus" :key="row.status" :style="{ '--lap-cor': row.color, '--lap-peso': row.value }"></span>
                        </div>
                        <ul class="flex flex-col">
                            <li v-for="row in budgetByStatus" :key="row.status" class="flex items-center justify-between gap-3 h-11 text-sm" style="border-top: 1px solid var(--cor-borda)">
                                <span class="flex items-center gap-3" style="color: var(--cor-texto-2)">
                                    <span class="lap-bolinha" :style="{ '--lap-cor': row.color }"></span>
                                    {{ row.label }}
                                </span>
                                <span class="tabular-nums" style="color: var(--cor-texto)">
                                    R$ {{ numberToCurrency(row.value) }}
                                    <span class="lap-rotulo ml-1">{{ Math.round(row.pct) }}%</span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </Panel>

            </div>

            <!-- Produtos -->
            <Panel v-if="can('products')" title="Produtos recentes" :icon="Package" to="/products" link-label="Ver todos" class="lg:col-span-3">
                <div v-if="loading" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    <div v-for="i in 5" :key="i" class="shimmer h-44 rounded-xl"></div>
                </div>
                <EmptyState
                    v-else-if="!products.length"
                    :icon="Package"
                    title="Nenhum produto cadastrado"
                    text="Cadastre produtos para usar como base nas criações."
                    :cta-to="auth.can('products', 'create') ? '/products' : null"
                    cta-label="Cadastrar produto"
                />
                <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                    <RouterLink v-for="p in products" :key="p.id" to="/products" class="list-row group flex flex-col gap-3 p-2 rounded-xl">
                        <span class="aspect-[4/3] rounded-lg overflow-hidden flex items-center justify-center" style="background: var(--cor-superficie-2)">
                            <img v-if="p.images?.length" :src="p.images[0]" :alt="p.name" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                            <Package v-else class="w-6 h-6" style="color: var(--cor-texto-3)" />
                        </span>
                        <span class="min-w-0 px-1 pb-1">
                            <span class="block text-sm font-medium truncate" style="color: var(--cor-texto)">{{ p.name }}</span>
                            <span class="flex items-center justify-between gap-2 mt-1 text-xs">
                                <span class="truncate" style="color: var(--cor-texto-3)">{{ p.category || 'Sem categoria' }}</span>
                                <span v-if="p.price" class="tabular-nums flex-shrink-0" style="color: var(--cor-texto-2)">R$ {{ numberToCurrency(p.price) }}</span>
                            </span>
                        </span>
                    </RouterLink>
                </div>
            </Panel>

        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCompanyStore } from '@/stores/company'
import { useToastStore } from '@/stores/toast'
import { Megaphone, Package, Sparkles, Wallet, Images, CheckSquare, Check, Wand2, PartyPopper, AlertTriangle } from 'lucide-vue-next'
import api from '@/services/api'
import StatCard from '@/components/StatCard.vue'
import StatusBadge from '@/components/StatusBadge.vue'
import Panel from '@/components/ui/Panel.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import { numberToCurrency } from '@/utils/mask'
import { assetUrl } from '@/utils/assetUrl'
import { typeColor } from '@/utils/generationTypes'
import { totalBudget as sumBudget, budgetByStatus as byStatus } from '@/utils/campaignBudget'

const auth = useAuthStore()
const companyStore = useCompanyStore()
const toast = useToastStore()
const can = (menu) => auth.can(menu, 'view')

const loading = ref(true)
const campaigns = ref([])
const products = ref([])
const generations = ref([])
const generationsTotal = ref(0)
const tasks = ref([])

// ── Header ──────────────────────────────────────────────────────
const companyName = computed(() => companyStore.current?.name)
// Formato brasileiro curto: "17 dez." (o Intl escreve "17 de dez.", sem o "de" aqui)
const MONTH = new Intl.DateTimeFormat('pt-BR', { month: 'short' })
const shortDate = (d) => `${d.getDate()} ${MONTH.format(d)}`
const now = new Date()
const weekday = (w => w.charAt(0).toUpperCase() + w.slice(1))(new Intl.DateTimeFormat('pt-BR', { weekday: 'long' }).format(now))
const dayMonth = shortDate(now)
const firstName = computed(() => auth.user?.name?.split(' ')[0] || 'Usuário')
const greeting = (h => h < 12 ? 'Bom dia' : h < 18 ? 'Boa tarde' : 'Boa noite')(now.getHours())

const quickActions = computed(() => [
    { to: '/generate', icon: Sparkles, title: 'Motor de Criação', text: 'Imagens e vídeos com IA', menu: 'generate' },
    { to: '/generate-prompts', icon: Wand2, title: 'Gerar prompts', text: 'Ideias a partir do produto', menu: 'generate_prompts' },
    { to: '/campaigns', icon: Megaphone, title: 'Campanhas', text: 'Planejar ações e entregas', menu: 'campaigns' },
    { to: '/products', icon: Package, title: 'Produtos', text: 'Catálogo usado nas criações', menu: 'products' },
].filter(a => can(a.menu)))

// ── Tasks ───────────────────────────────────────────────────────
const isOverdue = (t) => t.prazo && new Date(t.prazo) < new Date()
// Overdue first, then by nearest due date; undated last.
const openTasks = computed(() => tasks.value
    .filter(t => !t.concluida)
    .sort((a, b) => (a.prazo ? new Date(a.prazo) : Infinity) - (b.prazo ? new Date(b.prazo) : Infinity)))
const overdueCount = computed(() => openTasks.value.filter(isOverdue).length)

function dueLabel(prazo) {
    const d = new Date(prazo)
    const startOfDay = (x) => new Date(x.getFullYear(), x.getMonth(), x.getDate())
    const days = Math.round((startOfDay(d) - startOfDay(new Date())) / 86400000)
    if (days === 0) return `hoje ${d.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' }).replace(':', 'h')}`
    if (days === 1) return 'amanhã'
    if (days === -1) return 'ontem'
    return shortDate(d)
}

async function completeTask(task) {
    await api.patch(`/tasks/${task.id}/toggle`)
    task.concluida = true
    toast.push('Tarefa concluída.', 'success')
}

// ── Creations ───────────────────────────────────────────────────
const TYPE_LABELS = { image: 'Imagem', video: 'Vídeo', carousel: 'Carrossel', text: 'Texto', cartaz: 'Cartaz', tabloide: 'Tabloide' }
const creations = computed(() => generations.value
    .filter(g => g.assets?.length)
    .slice(0, 8)
    .map(g => {
        const asset = g.assets[0]
        return {
            id: g.id,
            url: asset.url ?? assetUrl(asset.path),
            isVideo: asset.type === 'video',
            label: TYPE_LABELS[g.type] || g.type,
            color: typeColor(g.type),
            when: shortDate(new Date(g.created_at)),
        }
    }))
// As 3 últimas, em placas 3D no herói (a primeira na frente)
const heroStack = computed(() => creations.value.slice(0, 3))

// ── Campaigns & budget ──────────────────────────────────────────
const recentCampaigns = computed(() => campaigns.value.slice(0, 5))
const totalBudget = computed(() => sumBudget(campaigns.value))
const maxBudget = computed(() => Math.max(0, ...campaigns.value.map(c => Number(c.budget || 0))))
const budgetPct = (c) => maxBudget.value ? (Number(c.budget) / maxBudget.value) * 100 : 0
const budgetByStatus = computed(() => byStatus(campaigns.value))
const budgetAria = computed(() => budgetByStatus.value.map(r => `${r.label}: ${Math.round(r.pct)}%`).join(', '))

// ── KPIs ────────────────────────────────────────────────────────
const casas = (cor_n, cinza_n, cor, rotulo) => (cor_n + cinza_n > 0 && cor_n + cinza_n <= 24 ? { cor_n, cinza_n, cor, rotulo } : null)
const kpis = computed(() => {
    const list = []
    if (can('campaigns')) {
        const active = campaigns.value.filter(c => c.status === 'active').length
        const total = campaigns.value.length
        list.push({
            label: 'Campanhas ativas', value: active, icon: Megaphone, to: '/campaigns', hint: `de ${total} no total`,
            casas: casas(active, total - active, 'var(--lap-dado)', `${active} ativas de ${total}`),
        })
    }
    if (can('tasks')) {
        const open = openTasks.value.length
        list.push({
            label: 'Tarefas abertas',
            value: open,
            icon: overdueCount.value ? AlertTriangle : CheckSquare,
            to: '/tasks',
            hint: overdueCount.value ? `${overdueCount.value} atrasada${overdueCount.value > 1 ? 's' : ''}` : 'nenhuma atrasada',
            warning: overdueCount.value > 0,
            casas: casas(overdueCount.value, open - overdueCount.value, 'var(--cor-perigo)', `${open} abertas, ${overdueCount.value} atrasadas`),
        })
    }
    return list
})

// ── Load ────────────────────────────────────────────────────────
onMounted(async () => {
    // Only fetch what this user may see; one failing section doesn't blank the others.
    const [c, p, g, t] = await Promise.allSettled([
        can('campaigns') ? api.get('/campaigns?per_page=100') : null,
        can('products') ? api.get('/products?per_page=5') : null,
        can('history') ? api.get('/generations') : null,
        can('tasks') ? api.get('/tasks') : null,
    ])
    if (c.value) campaigns.value = c.value.data.data
    if (p.value) products.value = p.value.data.data.slice(0, 5)
    if (g.value) {
        generations.value = g.value.data.data
        generationsTotal.value = g.value.data.total || 0
    }
    if (t.value) tasks.value = t.value.data
    loading.value = false
})
</script>
