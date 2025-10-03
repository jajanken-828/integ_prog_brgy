import { defineStore } from 'pinia'
import { loginUser, logoutUser } from '@/services/auth'
import { setAuthToken } from '@/config/axiosConfig'
import { me } from '@/services/user'

export const useUserStore = defineStore('userStore', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
        isLoggingOut: false,
        isLoggingOutModalVisible: false,
        isInitialized: false, // new: to prevent multiple fetches
    }),

    getters: {
        userInfo: (state) => state.user,
        userToken: (state) => state.token,
        isLoggedIn: (state) => !!state.token,
        isLogoutModalShown: (state) => state.isLoggingOutModalVisible,
    },

    actions: {
        async login({ email, password }) {
            try {
                const response = await loginUser({ email, password })

                if (response.data?.data && response.data?.token) {
                    this.user = response.data.data
                    this.token = response.data.token
                    localStorage.setItem('token', response.data.token)
                    setAuthToken(response.data.token)
                }

                return response
            } catch (error) {
                throw error
            }
        },

        async fetchUserDetails() {
            if (!this.token) return
            try {
                const response = await me()
                if (response.status === 200) {
                    this.user = response.data
                    this.isInitialized = true
                }
            } catch (error) {
                console.error('Failed to fetch user:', error)
                this.clearState()
            }
        },

        async handleLogout() {
            try {
                const response = await logoutUser()
                if (response.status === 200) {
                    this.clearState()
                }
                return response
            } catch (error) {
                throw error
            }
        },

        toggleLogoutModal() {
            this.isLoggingOutModalVisible = !this.isLoggingOutModalVisible
        },

        clearState() {
            this.user = null
            this.token = null
            this.isLoggingOutModalVisible = false
            this.isInitialized = false
            localStorage.removeItem('token')
            setAuthToken(null)
        },

        // Optional setters
        setUserToken(token) {
            this.token = token
            localStorage.setItem('token', token)
            setAuthToken(token)
        },

        setUserData(user) {
            this.user = user
        },
    },
})
