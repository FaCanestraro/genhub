// Conteúdo da Landing e do Login (layout "glamour in motion").
import {
    Blocks, Clapperboard, FolderKanban, Images, Layers3, PackageOpen, ShieldCheck, Sparkles, Store, WandSparkles,
} from 'lucide-vue-next'

// Fotos dos criativos de exemplo (as do layout original, em public/landing/).
export const images = {
    grapes: '/landing/grapes-editorial.webp',  // uva roxa (oferta principal)
    produce: '/landing/fresh-produce.webp',    // frutas e frescos
    artisan: '/landing/artisan-table.webp',    // mesa artesanal
}

export const navigation = [
    { label: 'Experiência', href: '#experiencia' },
    { label: 'Recursos', href: '#recursos' },
    { label: 'Como funciona', href: '#como-funciona' },
    { label: 'Dúvidas', href: '#duvidas' },
]

export const formats = ['Imagens', 'Vídeos', 'Carrosséis', 'Legendas', 'Campanhas']

export const callsToAction = {
    primary: { label: 'Explorar o Creatiq', href: '#experiencia' },
    secondary: { label: 'Ver como funciona', href: '#como-funciona' },
    login: { label: 'Acessar plataforma', to: '/login' },
    contact: { label: 'Falar com a gente', href: 'mailto:contato@creatiq.com.br?subject=Quero%20conhecer%20o%20Creatiq' },
    support: { label: 'Precisa de ajuda?', href: 'mailto:contato@creatiq.com.br?subject=Preciso%20de%20ajuda%20para%20acessar%20o%20Creatiq' },
}

export const showcaseItems = [
    {
        id: 'imagem', label: 'Imagem', icon: Images, eyebrow: 'Oferta da semana', title: 'Do catálogo ao criativo.',
        description: 'Escolha o produto, defina a campanha e gere peças com preço, identidade da loja e chamada prontas para encantar.',
        accent: 'Uva roxa · 500g', price: 'R$ 6,90', status: 'Criativo aprovado',
    },
    {
        id: 'video', label: 'Vídeo', icon: Clapperboard, eyebrow: 'Reels que movimentam', title: 'Sua oferta ganha movimento.',
        description: 'Transforme o mesmo produto em vídeos curtos para Reels e TikTok, sem começar cada peça do zero.',
        accent: 'Oferta relâmpago', price: '15 segundos', status: 'Pronto para baixar',
    },
    {
        id: 'carrossel', label: 'Carrossel', icon: Layers3, eyebrow: 'Mais produtos, uma história', title: 'Uma ideia. Vários slides.',
        description: 'Crie sequências de ofertas e novidades com unidade visual para contar uma história do primeiro ao último slide.',
        accent: 'Seleção da semana', price: '5 slides', status: 'Campanha organizada',
    },
    {
        id: 'legenda', label: 'Legenda', icon: Sparkles, eyebrow: 'Copy que acompanha a peça', title: 'A legenda já vem no pacote.',
        description: 'Receba textos e hashtags conectados ao criativo e à campanha, prontos para revisar e publicar.',
        accent: 'Texto + hashtags', price: '4 variações', status: 'Revisão do time',
    },
]

export const features = [
    { icon: PackageOpen, title: 'Um catálogo, infinitos criativos', description: 'Cadastre produtos com foto e preço uma única vez. Depois, use-os em qualquer oferta, lançamento ou campanha.' },
    { icon: WandSparkles, title: 'Modelos que aceleram', description: 'Comece de uma galeria de modelos prontos e adapte cada peça à sua marca.' },
    { icon: Store, title: 'Cada loja, sua identidade', description: 'Cores, marca e equipe organizadas por unidade, sem misturar a comunicação da rede.' },
    { icon: FolderKanban, title: 'Campanhas sob controle', description: 'Peças, prazos e orçamento reunidos em um só lugar para o time trabalhar com clareza.' },
    { icon: ShieldCheck, title: 'Aprovação sem ruído', description: 'Compare variações, aprove com o time e acompanhe tudo pelo histórico e log de auditoria.' },
]

export const steps = [
    { number: '01', title: 'Escolha', description: 'Selecione produtos do catálogo, a campanha e um modelo da galeria.', icon: PackageOpen },
    { number: '02', title: 'Crie', description: 'Gere imagens, vídeos, carrosséis e legendas em até quatro variações.', icon: WandSparkles },
    { number: '03', title: 'Aprove', description: 'Compare as peças com o time, refine e aprove no histórico da campanha.', icon: ShieldCheck },
    { number: '04', title: 'Publique', description: 'Baixe em alta e leve sua campanha para as redes. A publicação direta chega em breve.', icon: Blocks },
]

export const faqs = [
    { question: 'O que consigo criar com o Creatiq?', answer: 'Imagens de ofertas, vídeos curtos, carrosséis e legendas com hashtags. Tudo parte do seu catálogo e fica organizado por campanha.' },
    { question: 'Preciso criar cada peça do zero?', answer: 'Não. Você combina produtos do catálogo com modelos prontos e pode gerar até quatro variações por vez para comparar com o time.' },
    { question: 'O Creatiq atende redes com várias lojas?', answer: 'Sim. Cada loja pode manter sua própria marca, cores e equipe, com permissões por perfil e registro das ações.' },
    { question: 'Já posso publicar direto nas redes sociais?', answer: 'Hoje você baixa os criativos em alta qualidade para publicar. A publicação direta no Instagram e no Facebook está prevista para chegar em breve.' },
]
