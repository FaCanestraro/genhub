<?php

// Configuração do binário ffmpeg, usado pelo StoryboardVideoService para concatenar
// os clipes gerados em vídeos multi-corte.
return [
    'ffmpeg_binary' => env('FFMPEG_BINARY', 'ffmpeg'),
    'ffmpeg_timeout' => (int) env('FFMPEG_TIMEOUT', 120),

    // Servidor local do LM Studio (API compatível com OpenAI) usado como primeira opção pro
    // planejamento de storyboard, antes de cair pro Gemini — evita gastar cota da API pra uma
    // decisão barata (tem corte múltiplo ou não). Se não estiver rodando, o código detecta e
    // cai pro Gemini automaticamente.
    // Rate limit dos endpoints de geração (Denial of Wallet).
    'ai_per_minute' => (int) env('AI_RATE_PER_MINUTE', 5),
    'ai_per_day' => (int) env('AI_RATE_PER_DAY', 100),

    // Permite URLs de IA (ComfyUI) em localhost/rede privada. Só para desenvolvimento.
    'allow_private_ai_urls' => (bool) env('AI_ALLOW_PRIVATE_URLS', env('APP_ENV') === 'local'),

    'local_llm_url' => env('LOCAL_LLM_URL', 'http://localhost:1234/v1'),
];
