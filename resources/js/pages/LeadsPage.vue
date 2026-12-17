<template>
    <div class="p-4 sm:p-6 lg:p-8">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="page-hero-title text-2xl flex items-center gap-3">
                    <Users class="w-6 h-6" style="color: var(--cor-texto-3)" />
                    Leads
                </h1>
                <p class="text-gray-400 mt-1">Gerencie seus leads e acompanhe o progresso.</p>
            </div>
            <button v-if="auth.can('leads', 'create')" @click="openModal()" class="btn-primary flex items-center gap-2">
                <Plus class="w-4 h-4" />
                Novo Lead
            </button>
        </div>

        <!-- Filtros -->
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <div class="relative w-full sm:w-64 flex-shrink-0">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" />
                <input v-model="filters.search" @input="reload" placeholder="Buscar nome, email..." class="input pl-9" />
            </div>
            <select v-model="filters.status" @change="reload" class="filter-select flex-1 min-w-0 sm:flex-none sm:w-44">
                <option value="">Todos os status</option>
                <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
            </select>
            <select v-model="filters.fonte" @change="reload" class="filter-select flex-1 min-w-0 sm:flex-none sm:w-40">
                <option value="">Todas as fontes</option>
                <option v-for="f in fontes" :key="f.value" :value="f.value">{{ f.label }}</option>
            </select>
        </div>

        <!-- Tabela -->
        <div class="glass-modal rounded-2xl overflow-hidden">
            <div v-if="loading" class="p-8 text-center">
                <Loader2 class="w-6 h-6 lap-acento animate-spin mx-auto" />
            </div>

            <div v-else-if="leads.length === 0" class="p-16 text-center">
                <Users class="w-12 h-12 text-gray-700 mx-auto mb-4" />
                <p class="text-gray-400">Nenhum lead encontrado.</p>
                <button v-if="auth.can('leads', 'create')" @click="openModal()" class="btn-primary mt-4">Criar primeiro lead</button>
            </div>

            <!-- Phones: one card per lead instead of a wide table -->
            <template v-else>
            <ul class="md:hidden divide-y divide-gray-800">
                <li v-for="lead in leads" :key="lead.id">
                    <RouterLink :to="`/leads/${lead.id}`" class="flex items-start gap-3 px-4 py-3.5 hover:bg-gray-800/50 transition-colors">
                        <div class="w-9 h-9 rounded-full lap-avatar flex items-center justify-center font-semibold text-sm flex-shrink-0">
                            {{ lead.nome.charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-medium text-white truncate">{{ lead.nome }}</span>
                                <span class="inline-flex items-center gap-2 text-xs flex-shrink-0" style="color: var(--cor-texto-2)"><span class="lap-bolinha" :style="{ '--lap-cor': stageColor(lead.status) }"></span>{{ statusLabel(lead.status) }}</span>
                            </div>
                            <p v-if="lead.email || lead.telefone" class="text-sm text-gray-400 truncate mt-0.5">{{ lead.email || lead.telefone }}</p>
                            <p class="text-xs text-gray-500 mt-1 truncate">
                                {{ fonteLabel(lead.fonte) }}<template v-if="lead.local"> · {{ lead.local }}</template> · {{ formatDate(lead.created_at) }}
                            </p>
                        </div>
                    </RouterLink>
                </li>
            </ul>

            <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
                <thead class="border-b border-gray-800">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Contato</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Fonte</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Local</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Responsável</th>
                        <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Criado</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <tr v-for="lead in leads" :key="lead.id" class="hover:bg-gray-800/50 transition-colors group cursor-pointer" @click="router.push(`/leads/${lead.id}`)">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full lap-avatar flex items-center justify-center font-semibold text-xs flex-shrink-0">
                                    {{ lead.nome.charAt(0).toUpperCase() }}
                                </div>
                                <span class="font-medium text-white">{{ lead.nome }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="text-gray-300">{{ lead.email }}</div>
                            <div class="text-gray-500 text-xs">{{ lead.telefone }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-2 text-xs" style="color: var(--cor-texto-2)">
                                <span class="lap-bolinha" :style="{ '--lap-cor': stageColor(lead.status) }"></span>{{ statusLabel(lead.status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-gray-400 capitalize">{{ fonteLabel(lead.fonte) }}</td>
                        <td class="px-5 py-3.5 text-gray-400">{{ lead.local || '—' }}</td>
                        <td class="px-5 py-3.5 text-gray-400">{{ lead.responsavel || '—' }}</td>
                        <td class="px-5 py-3.5 text-gray-500 text-xs whitespace-nowrap">{{ formatDate(lead.created_at) }}</td>
                        <td class="px-5 py-3.5" @click.stop>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button v-if="auth.can('leads', 'edit')" @click="openModal(lead)" class="p-1.5 text-gray-500 hover:text-white hover:bg-gray-700 rounded-lg transition-colors">
                                    <Pencil class="w-3.5 h-3.5" />
                                </button>
                                <button v-if="auth.can('leads', 'delete')" @click="deleteLead(lead)" class="p-1.5 text-gray-500 hover:text-red-400 hover:bg-gray-700 rounded-lg transition-colors">
                                    <Trash2 class="w-3.5 h-3.5" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
            </template>

            <!-- Paginação -->
            <div v-if="lastPage > 1" class="flex items-center justify-between px-5 py-3 border-t border-gray-800">
                <p class="text-xs text-gray-500">Página {{ page }} de {{ lastPage }}</p>
                <div class="flex gap-2">
                    <button @click="changePage(page - 1)" :disabled="page <= 1" class="px-3 py-1 text-xs bg-gray-800 rounded-lg disabled:opacity-40 hover:bg-gray-700 transition-colors">Anterior</button>
                    <button @click="changePage(page + 1)" :disabled="page >= lastPage" class="px-3 py-1 text-xs bg-gray-800 rounded-lg disabled:opacity-40 hover:bg-gray-700 transition-colors">Próximo</button>
                </div>
            </div>
        </div>

        <!-- Modal Novo/Editar Lead -->
        <div v-if="modal.open" class="fixed inset-0 dialog-backdrop flex items-center justify-center z-50 p-4">
            <div class="glass-dialog rounded-2xl w-full max-w-lg">
                <div class="flex items-center justify-between p-6 border-b border-gray-800">
                    <h2 class="font-semibold text-white">{{ modal.lead ? 'Editar Lead' : 'Novo Lead' }}</h2>
                    <button @click="modal.open = false" class="text-gray-500 hover:text-white"><X class="w-5 h-5" /></button>
                </div>
                <form @submit.prevent="saveLead" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="label">Nome *</label>
                            <input v-model="form.nome" required class="input" placeholder="Nome completo" />
                        </div>
                        <div>
                            <label class="label">Email</label>
                            <input v-model="form.email" type="email" class="input" placeholder="email@exemplo.com" />
                        </div>
                        <div>
                            <label class="label">Telefone</label>
                            <input v-model="form.telefone" class="input" placeholder="(11) 99999-0000" />
                        </div>
                        <div>
                            <label class="label">Status</label>
                            <select v-model="form.status" class="input">
                                <option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Fonte</label>
                            <select v-model="form.fonte" class="input">
                                <option v-for="f in fontes" :key="f.value" :value="f.value">{{ f.label }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="label">Local</label>
                            <input v-model="form.local" class="input" placeholder="Cidade, Estado" />
                        </div>
                        <div>
                            <label class="label">Responsável</label>
                            <input v-model="form.responsavel" class="input" placeholder="Nome do responsável" />
                        </div>
                        <div class="col-span-2">
                            <label class="label">Notas</label>
                            <textarea v-model="form.notas" rows="3" class="input resize-none" placeholder="Observações sobre o lead..."></textarea>
                        </div>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="modal.open = false" class="flex-1 py-2.5 border border-gray-700 rounded-xl text-gray-300 hover:bg-gray-800 transition-colors text-sm">Cancelar</button>
                        <button type="submit" :disabled="saving" class="flex-1 btn-primary">{{ saving ? 'Salvando...' : (modal.lead ? 'Salvar' : 'Criar Lead') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { stageColor } from '@/utils/leadStages'
import { useRouter, RouterLink } from 'vue-router'
import { Users, Plus, Search, Pencil, Trash2, X, Loader2 } from 'lucide-vue-next'
import api from '@/services/api'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth   = useAuthStore()

const leads   = ref([])
const loading = ref(true)
const saving  = ref(false)
const page    = ref(1)
const lastPage = ref(1)

const filters = reactive({ search: '', status: '', fonte: '' })

const modal = reactive({ open: false, lead: null })
const form  = reactive({ nome: '', email: '', telefone: '', status: 'novo_lead', fonte: 'manual', local: '', responsavel: '', notas: '' })

const statuses = [
    { value: 'novo_lead',     label: 'Novo Lead',       class: 'bg-blue-500/20 text-blue-300' },
    { value: 'contato_feito', label: 'Contato Feito',   class: 'bg-cyan-500/20 text-cyan-300' },
    { value: 'qualificacao',  label: 'Qualificação',    class: 'bg-yellow-500/20 text-yellow-300' },
    { value: 'cotacao',       label: 'Cotação',         class: 'bg-orange-500/20 text-orange-300' },
    { value: 'negociacao',    label: 'Negociação',      class: 'bg-purple-500/20 text-purple-300' },
    { value: 'fechado',       label: 'Fechado',         class: 'bg-green-500/20 text-green-300' },
]

const fontes = [
    { value: 'site',      label: 'Site' },
    { value: 'social',    label: 'Social' },
    { value: 'email',     label: 'Email' },
    { value: 'indicacao', label: 'Indicação' },
    { value: 'manual',    label: 'Manual' },
    { value: 'api',       label: 'API' },
]

function statusLabel(v) { return statuses.find(s => s.value === v)?.label ?? v }
function statusClass(v) { return statuses.find(s => s.value === v)?.class ?? '' }
function fonteLabel(v)  { return fontes.find(f => f.value === v)?.label ?? v }

function formatDate(d) {
    return d ? new Date(d).toLocaleDateString('pt-BR') : ''
}

async function fetchLeads() {
    loading.value = true
    try {
        const params = { page: page.value }
        if (filters.search) params.search = filters.search
        if (filters.status) params.status = filters.status
        if (filters.fonte)  params.fonte  = filters.fonte
        const { data } = await api.get('/leads', { params })
        leads.value    = data.data
        lastPage.value = data.last_page
    } finally {
        loading.value = false
    }
}

function reload() { page.value = 1; fetchLeads() }
function changePage(p) { page.value = p; fetchLeads() }

function openModal(lead = null) {
    modal.lead = lead
    Object.assign(form, lead
        ? { nome: lead.nome, email: lead.email ?? '', telefone: lead.telefone ?? '', status: lead.status, fonte: lead.fonte, local: lead.local ?? '', responsavel: lead.responsavel ?? '', notas: lead.notas ?? '' }
        : { nome: '', email: '', telefone: '', status: 'novo_lead', fonte: 'manual', local: '', responsavel: '', notas: '' }
    )
    modal.open = true
}

async function saveLead() {
    saving.value = true
    try {
        if (modal.lead) {
            await api.put(`/leads/${modal.lead.id}`, form)
        } else {
            await api.post('/leads', form)
        }
        modal.open = false
        fetchLeads()
    } finally {
        saving.value = false
    }
}

async function deleteLead(lead) {
    if (!confirm(`Excluir o lead "${lead.nome}"?`)) return
    await api.delete(`/leads/${lead.id}`)
    fetchLeads()
}

onMounted(fetchLeads)
</script>

<style scoped>
@reference "tailwindcss";
.filter-select {
    @apply bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[var(--cor-foco)] transition-colors text-sm;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-right: 2.25rem;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem;
}
.label         { @apply block text-xs text-gray-400 mb-1 font-medium; }
.btn-primary   { @apply bg-violet-600 hover:bg-violet-700 disabled:opacity-50 text-white font-medium px-4 py-2 rounded-lg transition-colors text-sm; }
</style>





