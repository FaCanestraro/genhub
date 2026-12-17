import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'
import '../css/app.css'
import '../css/lapidacao/tokens.css'
import '../css/lapidacao/direcao.css'
import '../css/lapidacao/app-escuro.css'

const app = createApp(App)
app.use(createPinia())
app.use(router)
app.mount('#app')
