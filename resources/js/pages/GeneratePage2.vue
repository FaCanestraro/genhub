<template>
    <div class="flex-1 overflow-y-auto px-6 py-8 max-w-5xl mx-auto w-full">
    <div class="flex flex-col lg:grid lg:grid-cols-[minmax(0,1fr)_300px] gap-8 lg:gap-12 items-start">

    <!-- Prévia viva: o que está sendo montado, com os campos de verdade (vazio vira linha apagada) -->
    <aside class="hidden lg:block w-full lg:sticky lg:top-8 lg:order-last" aria-label="Prévia do prompt">
        <div class="lap-previa">
            <div class="lap-pv-cena">
                <span class="lap-pv-chao"></span>
                <div class="lap-pv-placa">
                    <span class="lap-pv-espessura"></span>
                    <div class="lap-pv-face">
                        <div class="lap-pv-topo">
                            <span class="lap-pv-titulo">Prompt</span>
                            <span class="lap-selo">{{ output ? 'Pronto' : 'Rascunho' }}</span>
                        </div>
                        <div class="lap-pv-linha">
                            <span class="lap-pv-campo">
                                <span class="lap-pv-rotulo">Produto</span>
                                <span v-if="produto.trim()" class="lap-pv-valor">{{ produto }}</span>
                                <span v-else class="lap-pv-falsa" style="width: 70%"></span>
                            </span>
                        </div>
                        <div class="lap-pv-linha">
                            <span class="lap-pv-campo lap-pv-destaque">
                                <span class="lap-pv-rotulo">Valor</span>
                                <span v-if="valor.trim()" class="lap-pv-valor">{{ valor }}</span>
                                <span v-else class="lap-pv-falsa" style="width: 58%"></span>
                            </span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <span v-for="item in previewChoices" :key="item.label" class="flex items-center gap-2 text-sm" style="color: var(--cor-texto-2)">
                                <component :is="item.icon" class="w-4 h-4 flex-none" style="color: var(--cor-acento)" />{{ item.label }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <div class="w-full min-w-0">

        <!-- Header -->
        <div class="mb-8 flex flex-col gap-2">
            <h1 class="lap-titulo">Gerador de prompts</h1>
            <p class="text-sm" style="color: var(--cor-texto-2)">Preencha produto e valor; o sistema monta os prompts de imagem e vídeo.</p>
        </div>

        <!-- Produto -->
        <div class="section">
            <label class="field-label">Produto</label>
            <input
                v-model="produto"
                @input="detectCategory"
                type="text"
                class="field-input"
                placeholder="Ex: Coca-Cola 600ml, Detergente Ypê, Biscoito Oreo..."
            />
            <p v-if="detectedTag" class="mt-2 lap-rotulo" style="color: var(--cor-acento)">{{ detectedTag }}</p>
        </div>

        <!-- Valor -->
        <div class="section">
            <label class="field-label">Valor</label>
            <input
                v-model="valor"
                type="text"
                class="field-input"
                placeholder="Ex: R$ 2,95 / unidade"
            />
        </div>

        <!-- Personagem -->
        <div class="section">
            <label class="field-label">Personagem</label>
            <div class="grid grid-cols-2 gap-2">
                <button
                    v-for="p in personagens"
                    :key="p.value"
                    type="button"
                    @click="selected.personagem = p.value"
                    class="chip"
                    :class="{ active: selected.personagem === p.value }"
                >
                    <div class="chip-title"><component :is="p.icon" class="chip-icon" />{{ p.label }}</div>
                    <div class="chip-sub">{{ p.sub }}</div>
                </button>
            </div>
        </div>

        <!-- Mood Visual -->
        <div class="section">
            <label class="field-label">Mood visual</label>
            <div class="grid grid-cols-2 gap-2">
                <button
                    v-for="m in moods"
                    :key="m.value"
                    type="button"
                    @click="selected.mood = m.value"
                    class="chip"
                    :class="{ active: selected.mood === m.value }"
                >
                    <div class="chip-title"><component :is="m.icon" class="chip-icon" />{{ m.label }}</div>
                    <div class="chip-sub">{{ m.sub }}</div>
                </button>
            </div>
        </div>

        <!-- Categoria / Action -->
        <div class="section">
            <label class="field-label">Categoria do produto — Action do vídeo</label>
            <div class="grid grid-cols-3 gap-2">
                <button
                    v-for="a in actions"
                    :key="a.cat"
                    type="button"
                    @click="selected.action = a.cat"
                    class="chip"
                    :class="{ active: selected.action === a.cat }"
                >
                    <div class="chip-title"><component :is="a.icon" class="chip-icon" />{{ a.label }}</div>
                    <div class="chip-sub">{{ a.sub }}</div>
                </button>
            </div>
        </div>

        <!-- Botão gerar -->
        <button
            @click="gerar"
            class="w-full h-11 inline-flex items-center justify-center gap-2 text-sm font-medium btn-primary mt-2"
            :disabled="!produto.trim() || !valor.trim()"
        >
            <Wand2 class="w-4 h-4" /> Gerar prompts
        </button>

        <!-- Output -->
        <div v-if="output" class="mt-8 space-y-4">
            <div class="divider"></div>

            <!-- Prompt Imagem -->
            <div class="out-box">
                <div class="out-label"><Image class="w-4 h-4" /> Prompt 01 · Imagem · Nano Banana / Midjourney</div>
                <pre class="out-text">{{ output.imagem }}</pre>
                <button @click="copiar('imagem')" class="copy-btn">
                    <component :is="copied === 'imagem' ? Check : Copy" class="w-4 h-4" /> {{ copied === 'imagem' ? 'Copiado' : 'Copiar prompt de imagem' }}
                </button>
            </div>

            <!-- Prompt Vídeo -->
            <div class="out-box">
                <div class="out-label"><Video class="w-4 h-4" /> Prompt 02 · Vídeo · Kling / Seedance 2.0</div>
                <pre class="out-text">{{ output.video }}</pre>
                <button @click="copiar('video')" class="copy-btn">
                    <component :is="copied === 'video' ? Check : Copy" class="w-4 h-4" /> {{ copied === 'video' ? 'Copiado' : 'Copiar prompt de vídeo' }}
                </button>
            </div>
        </div>
    </div>
    </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { User, UserRound, Users, Baby, Sunset, Clapperboard, Sun, House, CupSoda, Cookie, SprayCan, Beef, Droplets, Package, Wand2, Image, Video, Check, Copy } from 'lucide-vue-next'

const produto     = ref('')
const valor       = ref('')
const detectedTag = ref('')
const output      = ref(null)
const copied      = ref(null)

const selected = ref({
    personagem: 'mulher',
    mood:       'quente',
    action:     'geral',
})

const personagens = [
    { value: 'mulher',  icon: User, label: 'Mulher Jovem', sub: 'Jovem, brasileira, confiante',  prompt: 'a beautiful young Brazilian woman, confident and natural smile' },
    { value: 'homem',   icon: UserRound, label: 'Homem Jovem',  sub: 'Jovem, brasileiro, dinâmico',   prompt: 'a handsome young Brazilian man, energetic and expressive' },
    { value: 'casal',   icon: Users, label: 'Casal',        sub: 'Família, bem-estar',             prompt: 'a happy Brazilian couple, warm and relaxed' },
    { value: 'crianca', icon: Baby, label: 'Criança',      sub: 'Família, alegria',               prompt: 'a joyful Brazilian child, curious and excited' },
]

const moods = [
    { value: 'quente',        icon: Sunset, label: 'Quente e Vibrante',  sub: 'Energia, impacto, alegria',        prompt: 'warm golden hour lighting, vibrant and energetic, saturated rich colors, sun-kissed atmosphere' },
    { value: 'cinematografico', icon: Clapperboard, label: 'Cinematográfico', sub: 'Premium, sofisticado, impacto',     prompt: 'dark cinematic lighting, premium and dramatic, deep contrast shadows, rich desaturated tones, film noir quality' },
    { value: 'clean',         icon: Sun, label: 'Clean e Fresco',    sub: 'Clareza, confiança, leve',          prompt: 'bright clean studio lighting, fresh and modern, high key, white and blue tones, minimal background' },
    { value: 'familiar',      icon: House, label: 'Familiar',          sub: 'Lar, conforto, afeto',              prompt: 'cozy warm indoor lighting, familiar and comforting, natural earth tones, soft bokeh home environment' },
]

const actions = [
    { cat: 'bebida',    icon: CupSoda, label: 'Bebida',         sub: 'Abre, bebe, reage' },
    { cat: 'alimento',  icon: Cookie, label: 'Alimento',       sub: 'Pega, abre, prova' },
    { cat: 'limpeza',   icon: SprayCan, label: 'Limpeza',        sub: 'Aplica, resultado' },
    { cat: 'hortifruti',icon: Beef, label: 'Açougue/Horti',  sub: 'Exibe, frescor' },
    { cat: 'higiene',   icon: Droplets, label: 'Higiene',        sub: 'Usa, sente, reage' },
    { cat: 'geral',     icon: Package, label: 'Geral',          sub: 'Apresenta, destaca' },
]

// As escolhas do formulário na prévia (só leitura)
const previewChoices = computed(() => [
    personagens.find(p => p.value === selected.value.personagem),
    moods.find(m => m.value === selected.value.mood),
    actions.find(c => c.cat === selected.value.action),
].filter(Boolean))

function getPersonagemPrompt() {
    return personagens.find(p => p.value === selected.value.personagem)?.prompt ?? personagens[0].prompt
}

function getMoodPrompt() {
    return moods.find(m => m.value === selected.value.mood)?.prompt ?? moods[0].prompt
}

function detectCategory() {
    const p = produto.value.toLowerCase()
    let cat = 'geral', tag = ''

    if (/(coca|pepsi|suco|água|cerveja|refrigerante|isotônico|leite|vinho|energético|café|chá|nescau|guaraná)/i.test(p)) {
        cat = 'bebida'; tag = 'Bebida detectada'
    } else if (/(biscoito|bolacha|pão|macarrão|arroz|feijão|farinha|óleo|azeite|chocolate|sorvete|iogurte|queijo|frios|embutido|presunto|salame|mortadela)/i.test(p)) {
        cat = 'alimento'; tag = 'Alimento detectado'
    } else if (/(detergente|sabão|amaciante|desinfetante|limpador|multiuso|esponja|cloro|alvejante|quiboa)/i.test(p)) {
        cat = 'limpeza'; tag = 'Limpeza detectada'
    } else if (/(carne|frango|peixe|salsicha|linguiça|fruta|legume|verdura|tomate|banana|maçã|alface|cenoura)/i.test(p)) {
        cat = 'hortifruti'; tag = 'Açougue/Horti detectado'
    } else if (/(shampoo|condicionador|sabonete|creme|desodorante|escova|pasta|perfume|hidratante)/i.test(p)) {
        cat = 'higiene'; tag = 'Higiene detectada'
    }

    selected.value.action = cat
    detectedTag.value = tag ? tag + ' · ação do vídeo aplicada' : ''
}

const ACTIONS = {
    bebida: (p, persona) =>
        `${persona} grabs the ${p} with a fast confident motion and opens it with a sharp powerful twist — condensation droplets EXPLODE toward camera in extreme slow motion, she lifts it dramatically and takes a long deep sip, eyes close in pure pleasure, head tilts back slightly, camera SPINS around her face in a sweeping arc, then CRASHES into an extreme close-up of the bottle label in razor sharp focus, liquid swirling inside visible through the bottle.`,

    alimento: (p, persona) =>
        `${persona} boldly reaches for the ${p} with excitement, rips it open with a dramatic tearing motion — product contents BURST outward in glorious slow motion beauty shot, she takes a massive first bite captured in extreme close-up with every texture detail visible, eyes go wide with genuine pleasure, camera WHIPS from face to product in a sharp snap cut, then pushes aggressively into the package logo in a powerful crash zoom.`,

    limpeza: (p, persona) =>
        `${persona} grabs the ${p} with determination and sprays it in a powerful dramatic arc — the spray catches the light like liquid diamonds in slow motion, she wipes the surface with one bold confident stroke revealing a GLEAMING clean result, camera swings low in a dramatic low angle capturing the transformation, she turns to camera with a bold satisfied look, product THRUST toward camera in a heroic final frame.`,

    hortifruti: (p, persona) =>
        `${persona} lifts the ${p} in a bold heroic presentation toward camera — camera starts at extreme low angle rotating upward around the product like a cinematic trophy reveal, dramatic golden light EXPLODES on the product surface emphasizing absolute freshness and perfection, slow motion water droplets or texture detail in extreme macro close-up, camera pulls back with a sweeping crane-like movement revealing the full scene, final frame holds on product glowing under perfect light.`,

    higiene: (p, persona) =>
        `${persona} applies the ${p} with a sweeping confident motion, camera follows in extreme close-up capturing every texture and foam detail, face transforms with a sensation of pure freshness — eyes slowly close, head tilts back in pleasure, hair moves in slow motion, camera PULLS BACK dramatically revealing the full confident glowing result, ${persona} opens eyes and looks directly into camera with intensity, product held toward lens in a bold final frame.`,

    geral: (p, persona) =>
        `${persona} presents the ${p} directly to camera with a powerful bold gesture — product FLOATS dramatically into frame from below in cinematic slow motion, camera CRASHES aggressively toward the product in an intense push-in, ${persona} reacts with explosive excitement and energy matching the product, camera circles the product in a fast orbital move, final frame is a bold extreme close-up of the product with perfect cinematic rim lighting and lens flare.`,
}

function gerar() {
    if (!produto.value.trim() || !valor.value.trim()) return

    const p       = produto.value.trim()
    const v       = valor.value.trim()
    const persona = getPersonagemPrompt()
    const mood    = getMoodPrompt()
    const action  = selected.value.action

    const imagem =
`${p} held in hand by ${persona},
commercial advertising photography, product in perfect sharp focus,
${mood},
price tag clearly showing ${v},
shot on ARRI Alexa cinema camera, f/1.2 ultra shallow depth of field,
dramatic bokeh background, hyperdetailed product texture and label,
ultra realistic, 8K, advertising quality,
Brazilian retail commercial campaign --ar 9:16 --style raw --stylize 820 --v 6.1`

    const actionText = (ACTIONS[action] ?? ACTIONS.geral)(p, persona)
    const video =
`${actionText}
${mood}, cinematic color grade, anamorphic lens flare,
dramatic motivated camera movement, motion blur on background,
slow motion impact moments at 120fps, product always sharp and centered,
broadcast commercial quality, 6 seconds, seamless continuous shot.`

    output.value = { imagem, video }
    copied.value = null

    setTimeout(() => {
        document.querySelector('.out-box')?.scrollIntoView({ behavior: 'smooth' })
    }, 50)
}

async function copiar(key) {
    await navigator.clipboard.writeText(output.value[key])
    copied.value = key
    setTimeout(() => { if (copied.value === key) copied.value = null }, 2000)
}
</script>

<style scoped>
@reference "tailwindcss";

.section { @apply mb-6; }

/* rótulo do campo: caixa de frase, 14/500 */
.field-label { display: block; font-size: 14px; line-height: 20px; font-weight: 500; color: var(--cor-texto); margin-bottom: 8px; }

/* campo afundado; foco com anel da marca (app-escuro.css) */
.field-input {
    width: 100%; height: 40px; padding: 0 12px;
    background: var(--cor-superficie-2); border: 1px solid var(--cor-borda-forte); border-radius: var(--raio-2);
    box-shadow: inset 0 1px 2px var(--lap-breu-35);
    color: var(--cor-texto); font-size: 14px; outline: none;
}
.field-input::placeholder { color: var(--cor-texto-3); }

/* opção: cartão quieto; a escolhida levantada, com o ícone na marca */
.chip {
    padding: 12px; text-align: left; cursor: pointer;
    background: var(--cor-superficie); border: 1px solid var(--cor-borda); border-radius: var(--raio-3);
    transition: background-color var(--lap-rapido), border-color var(--lap-rapido);
}
.chip:hover { background: var(--cor-superficie-3); border-color: var(--cor-borda-forte); }
.chip.active { background: var(--lap-elevado), var(--cor-superficie); border-color: transparent; box-shadow: var(--lap-elevado-sombra); }
.chip-title { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--cor-texto-2); margin-bottom: 4px; }
.chip-icon { width: 16px; height: 16px; flex: none; color: var(--cor-texto-3); }
.chip.active .chip-title { color: var(--cor-texto); }
.chip.active .chip-icon { color: var(--cor-acento); }
.chip-sub { font-size: 12px; color: var(--cor-texto-3); padding-left: 24px; }

.divider { height: 1px; background: var(--cor-borda); margin: 8px 0 4px; }

/* resultado: o cartão do prompt, com a borda de luz da direção */
.out-box {
    position: relative; padding: 20px;
    background: var(--lap-cartao-fundo); border: 1px solid var(--lap-cartao-borda); border-radius: var(--lap-raio-cartao);
    box-shadow: var(--lap-cartao-sombra);
}
.out-label { display: flex; align-items: center; gap: 8px; font: var(--lap-rotulo); color: var(--cor-texto-2); margin-bottom: 12px; }
.out-text { font: 13px/1.7 var(--fonte-mono); color: var(--cor-texto-2); white-space: pre-wrap; word-break: break-word; }
.copy-btn {
    width: 100%; height: 36px; margin-top: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    background: var(--cor-superficie); color: var(--cor-texto); border: 0; border-radius: var(--raio-2);
    box-shadow: inset 0 1px 0 var(--lap-luz-4), inset 0 0 0 1px var(--cor-borda);
    font-size: 14px; font-weight: 500; cursor: pointer;
}
.copy-btn:hover { background: var(--cor-superficie-3); }
</style>
