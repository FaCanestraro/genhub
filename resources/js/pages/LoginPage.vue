<template>
    <div class="glam login-page">
        <a href="#acesso" class="skip-link">Pular para o acesso</a>

        <section class="login-access" aria-labelledby="login-title">
            <header class="login-topbar">
                <RouterLink to="/" class="brand-link" aria-label="Creatiq — voltar ao início">
                    <img src="/creatiq-logo.png" alt="Creatiq AI Engine" class="brand-logo" />
                </RouterLink>
                <RouterLink v-if="step === 'login'" to="/" class="login-back-link">
                    <ArrowLeft aria-hidden="true" /> Voltar ao site
                </RouterLink>
                <button v-else type="button" class="login-back-link" @click="switchAccount">
                    <LogOut aria-hidden="true" /> Sair
                </button>
            </header>

            <main id="acesso" class="login-access-main">
                <Transition name="glam-step" mode="out-in">
                    <!-- Etapa 1: e-mail e senha -->
                    <div v-if="step === 'login'" key="login">
                        <div class="login-intro login-enter">
                            <span class="login-kicker"><Sparkles aria-hidden="true" /> Creatiq · AI Engine</span>
                            <h1 id="login-title">Bem-vindo <span class="text-gradient">de volta.</span></h1>
                            <p>Entre para criar, revisar e aprovar os criativos da sua rede.</p>
                        </div>

                        <form class="login-form login-enter login-delay-one" @submit.prevent="handleLogin">
                            <div class="login-field">
                                <label for="email">E-mail</label>
                                <div class="login-input-shell">
                                    <Mail aria-hidden="true" />
                                    <input
                                        id="email"
                                        v-model="form.email"
                                        name="email"
                                        type="email"
                                        autocomplete="email"
                                        autofocus
                                        placeholder="voce@supermercado.com.br"
                                        required
                                    />
                                </div>
                            </div>

                            <div class="login-field">
                                <label for="password">Senha</label>
                                <div class="login-input-shell">
                                    <LockKeyhole aria-hidden="true" />
                                    <input
                                        id="password"
                                        v-model="form.password"
                                        name="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        autocomplete="current-password"
                                        placeholder="Digite sua senha"
                                        required
                                    />
                                    <button
                                        type="button"
                                        class="password-toggle"
                                        :aria-label="showPassword ? 'Ocultar senha' : 'Mostrar senha'"
                                        @click="showPassword = !showPassword"
                                    >
                                        <EyeOff v-if="showPassword" aria-hidden="true" />
                                        <Eye v-else aria-hidden="true" />
                                    </button>
                                </div>
                            </div>

                            <div v-if="error" class="login-notice login-notice-error" role="alert">
                                <AlertCircle aria-hidden="true" />
                                <div><strong>Não foi possível entrar.</strong><p>{{ error }}</p></div>
                            </div>

                            <button type="submit" class="button button-primary login-submit" :disabled="loading">
                                <Loader2 v-if="loading" class="glam-spin" aria-hidden="true" />
                                <span>{{ loading ? 'Entrando...' : 'Entrar na plataforma' }}</span>
                                <ArrowRight v-if="!loading" aria-hidden="true" />
                            </button>
                        </form>

                        <div class="login-account-note login-enter login-delay-two">
                            <ShieldCheck aria-hidden="true" />
                            <span>Seu catálogo, campanhas e aprovações em um só lugar.</span>
                        </div>
                    </div>

                    <!-- Etapa 2: escolher a empresa (ou o Painel Admin) -->
                    <div v-else key="choose">
                        <div class="login-intro">
                            <span class="login-kicker"><Sparkles aria-hidden="true" /> Creatiq · AI Engine</span>
                            <h1 id="login-title">Olá, <span class="text-gradient">{{ firstName }}.</span></h1>
                            <p>{{ companyStore.hasMultiple ? 'Sua conta tem acesso a mais de uma empresa. Onde você quer entrar?' : 'Onde você quer entrar?' }}</p>
                        </div>

                        <div class="login-choices" role="list">
                            <button
                                v-for="company in companyStore.companies"
                                :key="company.id"
                                type="button"
                                role="listitem"
                                class="login-choice"
                                @click="enterCompany(company.id)"
                            >
                                <span class="login-choice-avatar">{{ initials(company.name) }}</span>
                                <span class="login-choice-text">
                                    <strong>{{ company.name || '(sem nome cadastrado)' }}</strong>
                                    <small>{{ company.is_owner ? 'Proprietário' : (company.role?.name ?? 'Membro da equipe') }}</small>
                                </span>
                                <ArrowRight aria-hidden="true" />
                            </button>
                        </div>

                        <template v-if="auth.isPlatformAdmin">
                            <div class="login-or"><span>ou</span></div>
                            <button type="button" class="login-choice" @click="router.push('/admin/clients')">
                                <span class="login-choice-avatar"><ShieldCheck aria-hidden="true" /></span>
                                <span class="login-choice-text">
                                    <strong>Painel Admin</strong>
                                    <small>Todos os clientes da plataforma</small>
                                </span>
                                <ArrowRight aria-hidden="true" />
                            </button>
                        </template>

                        <button type="button" class="login-switch" @click="switchAccount">Entrar com outra conta</button>
                    </div>
                </Transition>
            </main>

            <footer class="login-footer">
                <span>© {{ new Date().getFullYear() }} Creatiq · AI Engine</span>
                <a :href="callsToAction.support.href">Precisa de ajuda?</a>
            </footer>
        </section>

        <aside class="login-showcase" aria-label="Prévia de criativos do Creatiq">
            <div class="login-showcase-grid" aria-hidden="true"></div>
            <div class="login-showcase-glow" aria-hidden="true"></div>

            <div class="login-showcase-copy login-enter login-delay-two">
                <span class="login-online"><span class="status-dot"></span> AI Engine · Online</span>
                <h2>Um produto.<br /><span class="text-gradient">Todos os criativos.</span></h2>
                <p>Da oferta à campanha, sua identidade presente em cada peça.</p>
            </div>

            <div class="login-creative-stage login-enter login-delay-three">
                <div class="login-creative-card login-creative-secondary" aria-hidden="true">
                    <img :src="images.produce" alt="" width="1024" height="1024" />
                    <span>Seleção de frescos</span>
                </div>

                <article class="login-creative-card login-creative-main">
                    <img :src="images.grapes" alt="Exemplo de criativo de oferta de uva roxa" width="1152" height="1440" fetchpriority="high" />
                    <div class="login-creative-shade"></div>
                    <span class="login-creative-brand">Minha loja · Ofertas</span>
                    <div class="login-creative-copy">
                        <small>Frescor que encanta</small>
                        <strong>Uva roxa</strong>
                        <span>Bandeja 500g</span>
                        <div><small>R$</small> 6,90</div>
                    </div>
                </article>

                <div class="login-creative-card login-creative-tertiary" aria-hidden="true">
                    <img :src="images.artisan" alt="" width="1472" height="1104" />
                    <span>Campanha artesanal</span>
                </div>

                <div class="login-generated-card">
                    <span><WandSparkles aria-hidden="true" /></span>
                    <div><strong>4 variações criadas</strong><small>Prontas para revisar</small></div>
                    <Check aria-hidden="true" />
                </div>
            </div>

            <div class="login-formats" aria-label="Formatos disponíveis">
                <span>Imagens</span><span>Vídeos</span><span>Carrosséis</span><span>Legendas</span>
            </div>
        </aside>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCompanyStore } from '@/stores/company'
import {
    AlertCircle, ArrowLeft, ArrowRight, Check, Eye, EyeOff, Loader2, LockKeyhole, LogOut, Mail,
    ShieldCheck, Sparkles, WandSparkles,
} from 'lucide-vue-next'
import { callsToAction, images } from '@/utils/landingContent'

const router = useRouter()
const auth = useAuthStore()
const loading = ref(false)
const error = ref('')
const showPassword = ref(false)
const form = ref({ email: '', password: '' })

// /login and /choose-area render this same page: step 2 swaps the form for the company list
// while the showcase panel keeps animating.
const route = useRoute()
const companyStore = useCompanyStore()
const step = computed(() => route.path === '/choose-area' ? 'choose' : 'login')
const firstName = computed(() => auth.user?.name?.split(' ')[0] ?? '')
const initials = (name = '') => name ? name.split(' ').filter(Boolean).slice(0, 2).map(w => w[0]).join('').toUpperCase() : '?'

onMounted(() => { document.title = 'Entrar | Creatiq AI Engine' })

function enterCompany(companyId) {
    companyStore.select(companyId)
    router.push('/dashboard')
}

async function switchAccount() {
    await auth.logout()
    form.value.password = ''
    router.push('/login')
}

async function handleLogin() {
    loading.value = true
    error.value = ''
    try {
        await auth.login(form.value.email, form.value.password)
        // The router guard fetches companies and redirects away from /choose-area on its own
        // if this account doesn't actually face a choice (single company, not also an admin).
        router.push('/choose-area')
    } catch (e) {
        error.value = e.response?.data?.message || 'Verifique seu e-mail e senha.'
    } finally {
        loading.value = false
    }
}
</script>
