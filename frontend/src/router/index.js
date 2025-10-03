import { createRouter, createWebHistory } from 'vue-router'
import { useUserStore } from '@/stores/userStore'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'home',
            component: () => import('@/views/authenticated/HomeView.vue'),
            meta: { requiresAuth: true },
        },
        {
            path: '/resident',
            name: 'resident',
            component: () => import('@/views/authenticated/ResidentView.vue'),
            meta: { requiresAuth: true },
        },
        {
            path: '/login',
            name: 'login',
            component: () => import('@/views/guest/LoginView.vue'),
        },
        {
            path: '/register',
            name: 'register',
            component: () => import('@/views/guest/RegisterView.vue'),
        },
    ],
})

router.beforeEach(async (to, from, next) => {
    const userStore = useUserStore()

    // If user has a token but no user info, fetch details first
    if (userStore.token && !userStore.userInfo) {
        try {
            await userStore.fetchUserDetails()
        } catch (err) {
            console.error('Failed to fetch user details:', err)
            userStore.clearState()
            return next({ name: 'login' })
        }
    }

    // Protect routes
    if (to.meta.requiresAuth && !userStore.isLoggedIn) {
        next({ name: 'login', query: { redirect: to.fullPath } })
    } else {
        next()
    }
})

export default router
