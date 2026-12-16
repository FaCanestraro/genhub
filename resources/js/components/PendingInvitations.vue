<template>
    <div v-if="invitations.length" class="px-4 pt-4 sm:px-6 lg:px-8 flex flex-col gap-2" role="region" aria-label="Convites pendentes">
        <div v-for="inv in invitations" :key="inv.company_id" class="panel !p-3 sm:!p-4 flex flex-wrap items-center gap-3">
            <span class="panel-icon"><MailPlus class="w-4 h-4" /></span>
            <p class="m-0 flex-1 min-w-[12rem] text-sm text-white">
                Você foi convidado para a equipe de <strong>{{ inv.company_name || 'uma empresa' }}</strong>
                <span v-if="inv.role" style="color: var(--text-muted)"> como {{ inv.role }}</span>.
            </p>
            <div class="flex gap-2">
                <button type="button" :disabled="busy === inv.company_id" @click="decline(inv)" class="btn-secondary px-4 py-2 rounded-xl text-sm">Recusar</button>
                <button type="button" :disabled="busy === inv.company_id" @click="accept(inv)" class="btn-primary px-4 py-2 rounded-xl text-sm font-semibold text-white">Aceitar</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { MailPlus } from 'lucide-vue-next'
import api from '@/services/api'
import { useAuthStore } from '@/stores/auth'
import { useCompanyStore } from '@/stores/company'

// Convites para entrar em outra empresa: só viram acesso depois que a própria pessoa aceita.
const auth = useAuthStore()
const companyStore = useCompanyStore()
const invitations = ref([])
const busy = ref(null)

onMounted(async () => {
    invitations.value = (await api.get('/auth/invitations').catch(() => ({ data: [] }))).data
})

async function respond(inv, request) {
    busy.value = inv.company_id
    try {
        await request()
        invitations.value = invitations.value.filter(i => i.company_id !== inv.company_id)
    } finally {
        busy.value = null
    }
}

const accept = inv => respond(inv, async () => {
    await api.post(`/auth/invitations/${inv.company_id}/accept`)
    await Promise.allSettled([auth.fetchMe(), companyStore.fetchCompanies()])
})

const decline = inv => respond(inv, () => api.delete(`/auth/invitations/${inv.company_id}`))
</script>
