import { createApp } from 'vue'
import { createPinia } from 'pinia'
import './assets/styles.css'
import App from './App.vue'
import router from './router'
import { useAuthStore } from './stores/auth'

const pinia = createPinia()
const app = createApp(App)

app.use(pinia)
app.use(router)

window.addEventListener('codex:unauthorized', () => {
  useAuthStore(pinia).clearSession()
})

app.mount('#app')
