# Lapidação escuro premium · CREATIQ (17/12/2026)

Ramo `lapidacao-2026-12-17`. As funções não mudaram: os 6 fluxos passam antes e depois, a conferência das funções diz "Nada sumiu.", o build passa e o console de todas as telas está limpo.

Antes e depois de cada tela: `lapidacao/comparar/<tela>/lado-a-lado.png` e `comparar.html` (com cortina de arrastar). Esses prints ficam só na máquina de quem rodou a lapidação (fora do git, pelo `.gitignore`).

## Números (nota de cara de IA: 0 é melhor)

| Tela | Antes | Depois | Cor viva |
|---|---|---|---|
| Dashboard | 30 | 1 | 10,3% |
| Motor de Criação | 19 | 3 | 1,1% |
| Gerador de Prompts | 37 | 0 | 0,1% |
| Histórico | 21 | 3 | 22,0% |
| Produtos | 23 | 7 | 8,3% |
| Galeria | 12 | 5 | 21,1% |
| Campanhas | 17 | 5 | 2,2% |
| Leads | 20 | 2 | 0,4% |
| Pipeline | 16 | 1 | 1,8% |
| Tarefas | 22 | 4 | 0,5% |
| Configurações | 20 | 2 | 0,1% |
| Meu Usuário | 14 | 2 | 0,6% |

Há pouca cor em Leads, Tarefas, Configurações, Perfil e no Gerador porque são telas de lista e de formulário. Nelas a cor entra só onde há dado: a etapa do lead e o prazo vencido.

## O que mudou

| Onde | Hoje | Troca |
|---|---|---|
| Todo o sistema | Fundo roxo com brilho, vidro com desfoque, grade de pontos | Escuro neutro e opaco, cartões com borda de luz e sombra de verdade (`resources/css/lapidacao/`) |
| Botões e item ativo | Texto branco fixo sobre a cor da marca | Texto preto ou branco, escolhido pelo contraste com a cor de cada empresa (`brandContrast()`) |
| Letras | Space Grotesk e JetBrains Mono, CAIXA ALTA espaçada | Geist e Geist Mono, em caixa de frase. Títulos grandes e leves (56/300) |
| Dashboard | Saudação com emoji, 4 números iguais | Saudação "Boa noite, Fabio" sem emoji, com o dia embaixo. As 3 últimas criações em placas 3D. Barras de orçamento e composição por status |
| Tipos de criação | Ícone e cor variando de tela para tela | Uma cor fixa por tipo, igual no Dashboard, no Histórico e na Galeria |
| Etapas do lead | Selos coloridos de Tailwind | Bolinha com cor fixa por etapa, igual em Leads, Pipeline e no detalhe do lead |
| Pipeline | Só as colunas | Destaque "Leads no funil" com a divisão real por etapa |
| Campanhas | Barra de período na cor da marca | Destaque com o orçamento por status (a mesma conta do Dashboard). Barra acesa, neutra quando a campanha já acabou |
| Gerador de Prompts | Emojis como ícones | Ícones de linha e uma placa 3D com a prévia do que está sendo preenchido (só no computador) |
| Motor de Criação | Conversa ativa com borda verde | Conversa ativa "levantada", como no menu. Tela vazia com a peça 3D |
| Listas vazias | Ícone numa caixa | Duas placas 3D com o ícone da seção (`EmptyState.vue`) |
| Selos de status | Cores variadas | Neutros. Só alerta, erro e "em andamento" ganham cor |

## O que ficou para você decidir

- **Gráfico de criações por dia** no Dashboard: precisa de um dado novo do servidor (contagem por dia), por isso não entrou.
- **O número "Orçamento" saiu do topo do Dashboard**: ele repetia o total do painel "Orçamento por status".
- **Cores das etapas**: escolhi a ordem padrão da direção. Se cada etapa tiver um significado de cor para a equipe, dá para trocar em `utils/leadStages.js`.
- **Não mexi**: páginas públicas (Landing, Login, Cadastro). A área Admin ganhou o mesmo tema (menu, cartões, botões, selos), mas não foi medida nem ganhou peça de destaque própria.
- **Ainda há espaços fora da escala** (6 e 10 px) em botões pequenos de Produtos e Histórico. São detalhes, sem efeito no olho.
