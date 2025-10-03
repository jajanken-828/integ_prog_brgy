<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { registerUser } from '@/services/auth'
import logoUrl from '@/assets/ncs_logo.svg'
import { toast } from 'vue3-toastify'
import 'vue3-toastify/dist/index.css'

const router = useRouter()
const route = useRoute()

const name = ref('')
const email = ref('')
const password = ref('')
const errors = ref({})
const loading = ref(false)

// ✅ If redirected here after successful registration, show login toast
onMounted(() => {
  if (route.query.registered === 'true') {
    toast.success('Registration successful! You can now log in.', {
      autoClose: 3000,
      position: toast.POSITION.TOP_RIGHT,
    })
  }
})

const handleRegister = () => {
  errors.value = {}
  loading.value = true

  registerUser({
    name: name.value,
    email: email.value,
    password: password.value
  })
    .then(response => {
      console.log('Registration successful:', response.data)

      // Clear input fields
      name.value = ''
      email.value = ''
      password.value = ''

      // Redirect to login with query flag
      router.push({ path: '/login', query: { registered: 'true' } })
    })
    .catch(error => {
      if (error.response) {
        console.error('Server Response:', error.response.data)
        if (error.response.status === 422) {
          errors.value = error.response.data

          // Show each validation error as a toast
          Object.values(error.response.data).forEach((msgArr) => {
            if (Array.isArray(msgArr)) {
              msgArr.forEach(msg => {
                toast.error(msg, {
                  autoClose: 3000,
                  position: toast.POSITION.TOP_RIGHT,
                })
              })
            }
          })
        } else {
          toast.error('Registration failed. Please try again.', {
            autoClose: 3000,
            position: toast.POSITION.TOP_RIGHT,
          })
        }
      } else {
        toast.error('Network error. Please check your connection.', {
          autoClose: 3000,
          position: toast.POSITION.TOP_RIGHT,
        })
      }
    })
    .finally(() => {
      loading.value = false
    })
}
</script>

<template>
  <main class="flex min-h-screen">
    <!-- Left Section -->
    <div class="w-1/2 bg-orange-50 flex flex-col justify-center items-center relative p-10 overflow-hidden">
      <h2 class="text-4xl font-bold text-green-700 mb-4">RESIDENT INFO HUB</h2>
      <p class="text-gray-600 text-center max-w-md">
        Create your account to access the Barangay NCST Resident Information System. 
        Stay connected and keep your records updated.
      </p>

      <!-- Floating Shapes -->
      <div class="absolute bottom-16 flex space-x-4">
        <div class="w-16 h-16 bg-green-500 rounded-full shadow-md floating delay-0"></div>
        <div class="w-20 h-20 bg-orange-300 rounded-full shadow-md floating delay-2000"></div>
        <div class="w-12 h-12 bg-pink-400 rounded-full shadow-md floating delay-1000"></div>
        <div class="w-24 h-16 bg-red-300 rounded-lg shadow-md floating delay-3000"></div>
      </div>
    </div>

    <!-- Right Section -->
    <div 
      class="w-1/2 flex flex-col justify-center items-center text-white p-10 
             bg-gradient-to-r from-orange-400 via-orange-600 to-orange-400 
             bg-[length:200%_200%] [animation:gradient_6s_ease_infinite]"
    >
      <!-- Logo -->
      <div class="relative w-32 h-32 mb-5 shine-logo overflow-hidden rounded-full">
        <img 
          :src="logoUrl"
          alt="NCST logo" 
          class="w-full h-full object-contain"
          width="125" 
          height="125" 
        />
      </div>

      <h1 class="text-xl font-bold">NCST RESIDENT SYSTEM</h1>
      <p class="text-sm mb-6">Admin Account Creation</p>

      <!-- Form -->
      <form @submit.prevent="handleRegister" class="w-full max-w-sm space-y-4">
        <!-- Name -->
        <div>
          <input 
            v-model="name"
            type="text" 
            placeholder="Full Name" 
            class="w-full px-4 py-3 rounded-lg text-black focus:ring-2 focus:ring-green-500 focus:outline-none bg-white"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">
            {{ errors.name[0] }}
          </p>
        </div>

        <!-- Email -->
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

        <!-- Password -->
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

        <!-- Button -->
        <button 
          type="submit" 
          class="w-full py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition flex justify-center items-center"
          :disabled="loading"
        >
          <span v-if="loading" class="flex items-center">
            <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            Registering...
          </span>
          <span v-else>Register</span>
        </button>
      </form>

      <!-- Already have account -->
      <p class="mt-6 text-sm">
        Already have an account? 
        <RouterLink to="/login" class="font-semibold hover:underline">Login</RouterLink>
      </p>
    </div>
  </main>
</template>

<style>
@keyframes gradient {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

@keyframes float {
  0%   { transform: translateY(0) translateX(0); }
  50%  { transform: translateY(-20px) translateX(10px); }
  100% { transform: translateY(0) translateX(0); }
}

.floating {
  animation: float 6s ease-in-out infinite;
}

.delay-0 { animation-delay: 0s; }
.delay-1000 { animation-delay: 1s; }
.delay-2000 { animation-delay: 2s; }
.delay-3000 { animation-delay: 3s; }

.shine-logo::after {
  content: "";
  position: absolute;
  top: 0;
  left: -75%;
  width: 50%;
  height: 100%;
  background: linear-gradient(
    120deg, 
    transparent 0%, 
    rgba(255, 255, 255, 0.6) 50%, 
    transparent 100%
  );
  transform: skewX(-25deg);
  animation: shine 3s infinite;
}

@keyframes shine {
  0%   { left: -75%; }
  100% { left: 125%; }
}
</style>
