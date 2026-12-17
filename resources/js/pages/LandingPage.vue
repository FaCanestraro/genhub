<template>
    <div class="glam landing-page">
        <a href="#conteudo" class="skip-link">Pular para o conteúdo</a>

        <!-- Cabeçalho -->
        <header class="site-header">
            <div class="header-inner">
                <a href="#topo" class="brand-link" aria-label="Creatiq — voltar ao início">
                    <img src="/creatiq-logo.png" alt="Creatiq AI Engine" class="brand-logo" />
                </a>

                <nav class="desktop-nav" aria-label="Navegação principal">
                    <a v-for="item in navigation" :key="item.href" :href="item.href" class="nav-link">{{ item.label }}</a>
                </nav>

                <div class="header-actions">
                    <RouterLink to="/login" class="login-link">Entrar <ArrowUpRight aria-hidden="true" /></RouterLink>
                    <a :href="callsToAction.primary.href" class="button button-primary button-compact">
                        <span>Conhecer</span> <ArrowRight aria-hidden="true" />
                    </a>
                </div>

                <button
                    type="button"
                    class="menu-toggle"
                    :aria-expanded="menuOpen"
                    aria-controls="mobile-navigation"
                    :aria-label="menuOpen ? 'Fechar menu' : 'Abrir menu'"
                    @click="menuOpen = !menuOpen"
                >
                    <X v-if="menuOpen" aria-hidden="true" />
                    <Menu v-else aria-hidden="true" />
                </button>
            </div>

            <nav v-if="menuOpen" id="mobile-navigation" class="mobile-nav" aria-label="Navegação para celular">
                <a v-for="item in navigation" :key="item.href" :href="item.href" @click="menuOpen = false">
                    {{ item.label }} <ArrowRight aria-hidden="true" />
                </a>
                <RouterLink to="/login" @click="menuOpen = false">
                    Acessar plataforma <ArrowUpRight aria-hidden="true" />
                </RouterLink>
            </nav>
        </header>

        <main id="conteudo">
            <!-- Topo -->
            <section id="topo" class="hero-section">
                <div class="aurora aurora-one" aria-hidden="true"></div>
                <div class="aurora aurora-two" aria-hidden="true"></div>
                <div class="hero-grid glam-container">
                    <div class="hero-copy">
                        <div class="eyebrow hero-enter hero-delay-one">
                            <span class="status-dot" aria-hidden="true"></span>
                            CREATIQ · AI ENGINE
                        </div>

                        <h1 class="hero-title hero-enter hero-delay-two">
                            Ofertas que
                            <span class="title-gradient">roubam a cena.</span>
                        </h1>

                        <p class="hero-description hero-enter hero-delay-three">
                            Transforme o catálogo do seu supermercado em imagens, vídeos, carrosséis e legendas
                            que encantam — tudo com a identidade de cada loja.
                        </p>

                        <div class="hero-actions hero-enter hero-delay-four">
                            <a :href="callsToAction.primary.href" class="button button-primary">
                                <span>{{ callsToAction.primary.label }}</span>
                                <ArrowRight aria-hidden="true" />
                            </a>
                            <a :href="callsToAction.secondary.href" class="button button-ghost">
                                <span class="play-icon" aria-hidden="true"><Play /></span>
                                {{ callsToAction.secondary.label }}
                            </a>
                        </div>

                        <div class="hero-formats hero-enter hero-delay-five" aria-label="Formatos disponíveis">
                            <span v-for="format in formats.slice(0, 4)" :key="format">{{ format }}</span>
                        </div>
                    </div>

                    <div class="hero-visual hero-enter hero-delay-three" aria-label="Exemplo de criativo no Creatiq">
                        <div class="orbit orbit-outer" aria-hidden="true"></div>
                        <div class="orbit orbit-inner" aria-hidden="true"></div>
                        <Sparkles class="visual-sparkle sparkle-one" aria-hidden="true" />
                        <Sparkles class="visual-sparkle sparkle-two" aria-hidden="true" />

                        <div class="creation-window">
                            <div class="window-topbar">
                                <div class="window-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                                <span>OFERTAS DA SEMANA</span>
                                <span class="live-label"><span class="status-dot"></span> IA ONLINE</span>
                            </div>

                            <div class="prompt-bar">
                                <WandSparkles aria-hidden="true" />
                                <span>Criar oferta com preço em destaque</span>
                                <span class="prompt-cursor" aria-hidden="true"></span>
                            </div>

                            <div class="hero-creative">
                                <img :src="images.grapes" alt="Uvas roxas em uma composição sofisticada para uma oferta" width="1152" height="1440" fetchpriority="high" class="hero-product-image" />
                                <div class="creative-shade" aria-hidden="true"></div>
                                <div class="creative-brand">MINHA LOJA <span>·</span> OFERTAS</div>
                                <div class="creative-content">
                                    <span class="creative-kicker">FRESCOR QUE ENCANTA</span>
                                    <strong>Uva roxa</strong>
                                    <span class="creative-weight">Bandeja · 500g</span>
                                    <div class="creative-price"><small>R$</small> 6,90</div>
                                </div>
                                <div class="creative-approved"><Check aria-hidden="true" /> Aprovado</div>
                            </div>

                            <div class="window-footer">
                                <span><Layers3 aria-hidden="true" /> 4 variações</span>
                                <span>Campanha salva <Check aria-hidden="true" /></span>
                            </div>
                        </div>

                        <div class="floating-card floating-variations">
                            <span class="floating-icon"><Sparkles aria-hidden="true" /></span>
                            <span><strong>4 variações</strong><small>criadas em um clique</small></span>
                        </div>

                        <a href="#experiencia" class="floating-card floating-next">
                            <span>Explore os formatos</span>
                            <ArrowDown aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <div class="format-marquee" aria-hidden="true">
                    <div class="marquee-track">
                        <span v-for="(format, i) in [...formats, ...formats, ...formats]" :key="`${format}-${i}`">{{ format }}<Sparkles /></span>
                    </div>
                </div>
            </section>

            <!-- Experiência: um produto, vários formatos -->
            <section id="experiencia" class="section showcase-section">
                <div class="glam-container">
                    <div class="section-heading reveal">
                        <span class="section-kicker"><Sparkles aria-hidden="true" /> CRIE SEM COMEÇAR DO ZERO</span>
                        <h2>Um produto.<br /><span class="text-gradient">Tantas possibilidades.</span></h2>
                        <p>Explore como uma mesma ideia se transforma em diferentes peças para a sua rede.</p>
                    </div>

                    <div class="format-switcher reveal" aria-label="Explore os formatos de criação">
                        <button
                            v-for="item in showcaseItems"
                            :key="item.id"
                            type="button"
                            class="format-button"
                            :class="{ active: item.id === activeItem.id }"
                            :aria-pressed="item.id === activeItem.id"
                            @click="activeId = item.id"
                        >
                            <component :is="item.icon" aria-hidden="true" /> {{ item.label }}
                        </button>
                    </div>

                    <div class="showcase-panel" role="region" aria-label="Demonstração do formato selecionado" aria-live="polite">
                        <div :key="`copy-${activeItem.id}`" class="showcase-copy">
                            <span class="showcase-eyebrow">{{ activeItem.eyebrow }}</span>
                            <h3>{{ activeItem.title }}</h3>
                            <p>{{ activeItem.description }}</p>
                            <div class="showcase-meta">
                                <span>{{ activeItem.accent }}</span><span>{{ activeItem.price }}</span>
                            </div>
                            <div class="showcase-status"><Check aria-hidden="true" /> {{ activeItem.status }}</div>
                        </div>

                        <div :key="`visual-${activeItem.id}`" class="showcase-visual">
                            <div class="visual-glow" aria-hidden="true"></div>

                            <!-- Vídeo -->
                            <div v-if="activeItem.id === 'video'" class="demo-video-shell">
                                <div class="demo-video-card">
                                    <img :src="images.produce" alt="Exemplo de vídeo com frutas e legumes frescos" width="1024" height="1024" loading="lazy" />
                                    <div class="demo-offer-overlay"></div>
                                    <span class="demo-store">MINHA LOJA · REELS</span>
                                    <span class="video-play" aria-hidden="true"><Play /></span>
                                    <div class="demo-video-copy"><span>Frescor em</span><strong>cada escolha.</strong></div>
                                    <div class="video-timeline"><span></span><small>00:15</small></div>
                                </div>
                                <span class="video-format-label">9:16 · PRONTO PARA PUBLICAR</span>
                            </div>

                            <!-- Carrossel -->
                            <div v-else-if="activeItem.id === 'carrossel'" class="demo-carousel-shell">
                                <div class="demo-carousel-main">
                                    <img :src="images.artisan" alt="Exemplo de carrossel com pão artesanal, queijo e tomates" width="1472" height="1104" loading="lazy" />
                                    <div class="demo-offer-overlay"></div>
                                    <span class="demo-store">MINHA LOJA · SELEÇÃO</span>
                                    <div class="demo-carousel-copy"><small>SABORES DA SEMANA</small><strong>Uma mesa cheia<br />de possibilidades.</strong></div>
                                </div>
                                <div class="carousel-pagination"><span>01 / 03</span><div><i></i><i></i><i></i></div></div>
                                <div class="carousel-next-card">
                                    <img :src="images.produce" alt="" width="1024" height="1024" loading="lazy" />
                                    <span>Próximo slide <ArrowRight aria-hidden="true" /></span>
                                </div>
                            </div>

                            <!-- Legenda -->
                            <div v-else-if="activeItem.id === 'legenda'" class="caption-composer">
                                <div class="composer-header">
                                    <div class="composer-product">
                                        <img :src="images.grapes" alt="" width="1152" height="1440" loading="lazy" />
                                        <span><strong>Oferta de uva roxa</strong><small>Imagem + legenda</small></span>
                                    </div>
                                    <span class="composer-status"><Sparkles aria-hidden="true" /> Criado com IA</span>
                                </div>
                                <div class="caption-text">
                                    <p>A semana fica mais saborosa com um frescor que todo mundo ama. 💜</p>
                                    <p>Passe na loja e aproveite nossa oferta de uva roxa. Mas corra: é por tempo limitado!</p>
                                    <span>#OfertaDaSemana #Supermercado #Frescor #Creatiq</span>
                                </div>
                                <div class="composer-tags"><Hash aria-hidden="true" /> Hashtags conectadas à campanha <Check aria-hidden="true" /></div>
                                <div class="composer-footer">
                                    <span><Heart aria-hidden="true" /><MessageCircle aria-hidden="true" /><Send aria-hidden="true" /></span>
                                    <small>Pronta para revisar</small>
                                </div>
                            </div>

                            <!-- Imagem -->
                            <div v-else class="demo-offer-card">
                                <img :src="images.grapes" alt="Exemplo de imagem de oferta com uvas roxas" width="1152" height="1440" loading="lazy" />
                                <div class="demo-offer-overlay"></div>
                                <span class="demo-store">MINHA LOJA</span>
                                <div class="demo-offer-copy">
                                    <span>OFERTA DA SEMANA</span>
                                    <strong>Uva roxa</strong>
                                    <small>Bandeja · 500g</small>
                                    <div><small>R$</small> 6,90</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recursos -->
            <section id="recursos" class="section features-section">
                <div class="glam-container">
                    <div class="section-heading section-heading-left reveal">
                        <span class="section-kicker"><Sparkles aria-hidden="true" /> TODO O CICLO CRIATIVO</span>
                        <h2>Menos operação.<br /><span class="text-gradient">Mais criação.</span></h2>
                        <p>Da organização do catálogo à aprovação do time, tudo conversa dentro da mesma plataforma.</p>
                    </div>

                    <div class="features-grid">
                        <article v-for="(feature, index) in features" :key="feature.title" class="feature-card reveal">
                            <div class="feature-card-copy">
                                <span class="feature-icon"><component :is="feature.icon" aria-hidden="true" /></span>
                                <span class="feature-number">0{{ index + 1 }}</span>
                                <h3>{{ feature.title }}</h3>
                                <p>{{ feature.description }}</p>
                            </div>

                            <div v-if="index === 0" class="catalog-preview" aria-hidden="true">
                                <img :src="images.produce" alt="" width="1024" height="1024" loading="lazy" />
                                <div class="catalog-overlay"></div>
                                <span class="catalog-label">CATÁLOGO CONECTADO</span>
                                <div class="catalog-product"><span>Seleção de frescos</span><Check /></div>
                                <div class="catalog-chip chip-one">Imagem</div>
                                <div class="catalog-chip chip-two">Vídeo</div>
                                <div class="catalog-chip chip-three">Carrossel</div>
                            </div>

                            <div v-if="index === 4" class="approval-flow" aria-label="Fluxo de aprovação">
                                <span><i><Check /></i>Criativo gerado</span>
                                <span><i><Check /></i>Revisão do time</span>
                                <span><i><Check /></i>Pronto para publicar</span>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Como funciona -->
            <section id="como-funciona" class="section workflow-section">
                <div class="workflow-orb" aria-hidden="true"></div>
                <div class="glam-container">
                    <div class="workflow-heading reveal">
                        <div>
                            <span class="section-kicker"><Sparkles aria-hidden="true" /> SIMPLICIDADE EM CADA ETAPA</span>
                            <h2>Do produto ao post.<br /><span class="text-gradient">Sem complicação.</span></h2>
                        </div>
                        <p>Um fluxo claro para sua equipe criar, revisar e organizar cada campanha.</p>
                    </div>

                    <div class="steps-grid">
                        <article v-for="(step, index) in steps" :key="step.number" class="step-card reveal">
                            <div class="step-topline">
                                <span>{{ step.number }}</span>
                                <component :is="step.icon" aria-hidden="true" />
                            </div>
                            <h3>{{ step.title }}</h3>
                            <p>{{ step.description }}</p>
                            <ArrowRight v-if="index < steps.length - 1" class="step-arrow" aria-hidden="true" />
                        </article>
                    </div>

                    <div class="workflow-note reveal">
                        <span class="status-dot" aria-hidden="true"></span>
                        Publicação direta no Instagram e Facebook <strong>em breve</strong>
                    </div>
                </div>
            </section>

            <!-- Dúvidas -->
            <section id="duvidas" class="section faq-section">
                <div class="glam-container faq-layout">
                    <div class="faq-heading reveal">
                        <span class="section-kicker"><Sparkles aria-hidden="true" /> DÚVIDAS FREQUENTES</span>
                        <h2>Antes de criar,<br /><span class="text-gradient">vale saber.</span></h2>
                        <p>O essencial para entender como o Creatiq entra na rotina da sua equipe.</p>
                    </div>

                    <div class="faq-list reveal">
                        <article v-for="(faq, index) in faqs" :key="faq.question" class="faq-item" :class="{ open: openIndex === index }">
                            <h3>
                                <button
                                    type="button"
                                    :aria-expanded="openIndex === index"
                                    :aria-controls="`faq-answer-${index}`"
                                    @click="openIndex = openIndex === index ? null : index"
                                >
                                    <span>{{ faq.question }}</span>
                                    <span class="faq-toggle" aria-hidden="true"><Minus v-if="openIndex === index" /><Plus v-else /></span>
                                </button>
                            </h3>
                            <div :id="`faq-answer-${index}`" class="faq-answer-wrap" :hidden="openIndex !== index">
                                <p>{{ faq.answer }}</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        </main>

        <!-- Rodapé -->
        <footer class="site-footer">
            <div class="glam-container">
                <div class="final-cta reveal">
                    <div class="cta-glow" aria-hidden="true"></div>
                    <span class="section-kicker"><Sparkles aria-hidden="true" /> SUA PRÓXIMA CAMPANHA COMEÇA AQUI</span>
                    <h2>Faça sua rede<br /><span class="text-gradient">ser impossível de ignorar.</span></h2>
                    <p>Conheça o Creatiq e descubra uma nova forma de criar para o seu supermercado.</p>
                    <div class="final-actions">
                        <a :href="callsToAction.contact.href" class="button button-primary">
                            <span>{{ callsToAction.contact.label }}</span> <ArrowRight aria-hidden="true" />
                        </a>
                        <RouterLink :to="callsToAction.login.to" class="button button-ghost">
                            {{ callsToAction.login.label }} <ArrowUpRight aria-hidden="true" />
                        </RouterLink>
                    </div>
                </div>

                <div class="footer-bottom">
                    <div class="footer-brand">
                        <img src="/creatiq-logo.png" alt="Creatiq AI Engine" class="brand-logo" />
                        <span>IA criativa para redes de supermercados.</span>
                    </div>
                    <nav class="footer-nav" aria-label="Navegação do rodapé">
                        <a v-for="item in navigation" :key="item.href" :href="item.href">{{ item.label }}</a>
                    </nav>
                    <a class="footer-contact" href="mailto:contato@creatiq.com.br">
                        <Mail aria-hidden="true" /> contato@creatiq.com.br
                    </a>
                </div>
                <div class="footer-legal">
                    <span>© Creatiq. Todos os direitos reservados.</span>
                    <span>Imagens e preços meramente ilustrativos.</span>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import {
    ArrowDown, ArrowRight, ArrowUpRight, Check, Hash, Heart, Layers3, Mail, Menu, MessageCircle,
    Minus, Play, Plus, Send, Sparkles, WandSparkles, X,
} from 'lucide-vue-next'
import { callsToAction, faqs, features, formats, images, navigation, showcaseItems, steps } from '@/utils/landingContent'

const menuOpen = ref(false)
const activeId = ref('imagem')
const activeItem = computed(() => showcaseItems.find(item => item.id === activeId.value) ?? showcaseItems[0])
const openIndex = ref(0)

onMounted(() => { document.title = 'Creatiq — Ofertas que roubam a cena' })
</script>
