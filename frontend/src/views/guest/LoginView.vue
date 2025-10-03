<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useUserStore } from '@/stores/userStore'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()

const email = ref('')
const password = ref('')
const errors = ref({})

const handleLogin = async () => {
  errors.value = {}

  try {
    await userStore.login({
      email: email.value,
      password: password.value
    })

    alert('Login successful!')

    // Redirect to the original page or default to dashboard
    const redirectPath = route.query.redirect || '/'
    router.push(redirectPath)
  } catch (error) {
    if (error.response) {
      if (error.response.status === 422) {
        errors.value = error.response.data
      } else if (error.response.status === 401) {
        alert('Invalid email or password.')
      } else {
        alert('Login failed. Please try again.')
      }
    } else {
      alert('Network error. Please check your connection.')
    }
  }
}
</script>

<template>
  <main class="flex min-h-screen">
    <!-- Left Section (Login Form with animated gradient) -->
    <div 
      class="w-1/2 flex flex-col justify-center items-center text-white p-10 
             bg-gradient-to-r from-orange-400 via-orange-600 to-orange-400 
             bg-[length:200%_200%] [animation:gradient_6s_ease_infinite]"
    >
      <div class="relative w-32 h-32 mb-5 shine-logo overflow-hidden rounded-full">
        <img 
          alt="NCST logo" 
          class="w-full h-full object-contain" 
          src="@/assets/ncs_logo.svg" 
          width="125" 
          height="125" 
        />
      </div>

      <h1 class="text-xl font-bold">NCST RESIDENT SYSTEM</h1>
      <p class="text-sm mb-6">Login to Continue</p>

      <form @submit.prevent="handleLogin" class="w-full max-w-sm space-y-4">
        <div>
          <input 
            v-model="email"
            type="email" 
            placeholder="Email Address" 
            class="w-full px-4 py-3 rounded-lg text-black focus:ring-2 focus:ring-green-500 focus:outline-none bg-white"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">
            {{ errors.email[0] }}
          </p>
        </div>

        <div>
          <input 
            v-model="password"
            type="password" 
            placeholder="Password" 
            class="w-full px-4 py-3 rounded-lg text-black focus:ring-2 focus:ring-green-500 focus:outline-none bg-white"
          />
          <p v-if="errors.password" class="text-red-500 text-sm mt-1">
            {{ errors.password[0] }}
          </p>
        </div>

        <div class="text-right text-sm">
          <a href="#" class="text-white hover:underline">Forgot Password?</a>
        </div>

        <button 
          type="submit" 
          class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition">
          Login
        </button>
      </form>

      <p class="mt-6 text-sm">
        Don’t have an account? 
        <RouterLink to="/register" class="font-semibold hover:underline">Register</RouterLink>
      </p>
    </div>

    <!-- Right Section -->
    <div class="w-1/2 bg-orange-50 flex flex-col justify-center items-center relative overflow-hidden">
      <h2 class="text-4xl font-bold text-green-700 mb-4">RESIDENT INFO HUB</h2>
      <p class="text-gray-600 text-center max-w-md">
        Manage barangay resident records easily. Keep track of household information, 
        personal details, and maintain accurate records for better community service.
      </p>

      <div class="absolute bottom-16 flex space-x-4">
        <div class="w-16 h-16 bg-green-500 rounded-full shadow-md floating delay-0"></div>
        <div class="w-20 h-20 bg-orange-300 rounded-full shadow-md floating delay-2000"></div>
        <div class="w-12 h-12 bg-pink-400 rounded-full shadow-md floating delay-1000"></div>
        <div class="w-24 h-16 bg-red-300 rounded-lg shadow-md floating delay-3000"></div>
      </div>
    </div>
  </main>
</template>

<style>
@keyframes gradient { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
@keyframes float { 0% { transform: translateY(0) translateX(0); } 50% { transform: translateY(-20px) translateX(10px); } 100% { transform: translateY(0) translateX(0); } }
.floating { animation: float 6s ease-in-out infinite; }
.delay-0 { animation-delay: 0s; } .delay-1000 { animation-delay: 1s; } .delay-2000 { animation-delay: 2s; } .delay-3000 { animation-delay: 3s; }

.shine-logo::after {
  content: "";
  position: absolute;
  top: 0; left: -75%;
  width: 50%; height: 100%;
  background: linear-gradient(120deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
  transform: skewX(-25deg);
  animation: shine 3s infinite;
}

@keyframes shine { 0% { left: -75%; } 100% { left: 125%; } }
</style>
