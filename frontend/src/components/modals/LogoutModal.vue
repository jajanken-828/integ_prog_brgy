<script setup>
import { useUserStore } from '@/stores/userStore'
import { useRouter } from 'vue-router'
import { toast } from 'vue3-toastify'

const router = useRouter()
const userStore = useUserStore()

const handleLogout = async () => {
    try {
        const response = await userStore.handleLogout()

        if (response.status === 200) {
            // toast('Successfully logged out!', {
            //     autoClose: 1000,
                
            // })

           router.push('/login')
            setTimeout(() => {
                toast('Successfully logged out!', {
                autoClose: 5000,
                
            })
        
    }, 1000)
        }
    } catch (error) {
        toast('Failed to logout!', {
            autoClose: 1000,
        })
    }
}
</script>

<template>
    <div
        v-if="userStore.isLogoutModalShown"
        class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50"
    >
        <!-- Modal Box -->
        <div
            class="bg-white border-4 border-orange-200 rounded-3xl shadow-2xl max-w-sm w-full p-6 text-center flex flex-col items-center"
        >
            <!-- NCST Logo -->
            <div class="w-20 h-20 mb-4">
                <img
                    src="@/assets/ncs_logo.svg"
                    alt="NCST Logo"
                    class="w-full h-full object-contain rounded-full border-2 border-orange-400 shine-logo"
                />
            </div>

            <!-- Title -->
            <h2 class="text-2xl font-bold text-orange-600 mb-2">Are you leaving? 🏠</h2>

            <!-- Message -->
            <p class="text-gray-700 mb-6">
                Are you sure you want to logout? <br />
                Come back soon to manage residents! 🙂
            </p>

            <!-- Buttons -->
            <div class="flex justify-center gap-4">
                <button
                    @click="handleLogout"
                    class="px-5 py-2 rounded-full bg-green-600 text-white font-semibold shadow-md hover:bg-green-700 transition"
                >
                    Yes, Logout 🚪
                </button>
                <button
                    @click="userStore.toggleLogoutModal"
                    class="px-5 py-2 rounded-full bg-gray-200 text-gray-700 font-semibold shadow-md hover:bg-gray-300 transition"
                >
                    Stay 🏠
                </button>
            </div>
        </div>
    </div>
</template>

<style>
/* Shine effect reused for logo */
.shine-logo {
  position: relative;
  overflow: hidden;
}
.shine-logo::after {
  content: "";
  position: absolute;
  top: 0;
  left: -75%;
  width: 50%;
  height: 100%;
  background: linear-gradient(120deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
  transform: skewX(-25deg);
  animation: shine 3s infinite;
}
@keyframes shine {
  0% { left: -75%; }
  100% { left: 125%; }
}
</style>
