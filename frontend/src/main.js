import { createApp } from 'vue'
import { createPinia } from 'pinia'

import '@/css/base.css'
import 'vue3-toastify/dist/index.css'
import App from './App.vue'
import router from './router'

import { useUserStore } from '@/stores/userStore'

const app = createApp(App)
const pinia = createPinia()
app.use(pinia)
app.use(router)
app.mount('#app')

// ------------------------------
// Auto-login on page reload
// ------------------------------
const userStore = useUserStore()

// If there is a token but user info is not loaded yet
if (userStore.token && !userStore.userInfo) {
  userStore.fetchUserDetails()
}
