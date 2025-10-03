<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useUserStore } from '@/stores/userStore'
import api from '@/config/axiosConfig'

const router = useRouter()
const userStore = useUserStore()

// Data refs
const residents = ref([])
const loading = ref(true)
const error = ref(null)

// Fetch dashboard data
const fetchDashboardData = async () => {
  try {
    loading.value = true
    error.value = null
    
    const response = await api.get('/residents')
    residents.value = response.data.residents || []
  } catch (err) {
    console.error('Failed to fetch dashboard data:', err)
    error.value = 'Failed to load dashboard data'
  } finally {
    loading.value = false
  }
}

// Computed statistics
const totalResidents = computed(() => residents.value.length)

const totalHouseholds = computed(() => {
  const uniqueHouseholds = new Set(
    residents.value
      .map(r => r.address)
      .filter(address => address && address.trim() !== '')
  )
  return uniqueHouseholds.size
})

const totalVoters = computed(() => {
  return residents.value.filter(r => 
    r.voter_status && r.voter_status.toLowerCase() === 'yes'
  ).length
})

const totalNonVoters = computed(() => {
  return residents.value.filter(r => 
    !r.voter_status || r.voter_status.toLowerCase() === 'no'
  ).length
})

// Recent residents (last 5)
const recentResidents = computed(() => {
  return residents.value.slice(-5).reverse()
})

const confirmLogout = async () => {
  try {
    await userStore.handleLogout()
    router.push('/login')
  } catch (error) {
    console.error('Logout failed:', error)
    alert('Logout failed. Please try again.')
  } finally {
    userStore.toggleLogoutModal()
  }
}

// Fetch data on mount
onMounted(() => {
  fetchDashboardData()
})
</script>

<template>
  <div class="flex min-h-screen bg-orange-50">
    <!-- Sidebar -->
    <aside 
      class="w-64 bg-gradient-to-b from-orange-500 via-orange-600 to-orange-500 text-white p-6 flex flex-col items-center">
      
      <!-- Logo -->
      <div class="relative w-28 h-28 mb-3 shine-logo overflow-hidden rounded-full flex justify-center items-center">
        <img 
          alt="NCST logo" 
          class="w-full h-full object-contain" 
          src="@/assets/ncs_logo.svg" 
          width="125" 
          height="125" 
        />
      </div>
      
      <!-- Title -->
      <h2 class="text-2xl font-bold mb-8 text-center">BRGY NCST</h2>
      
      <!-- Navigation -->
      <nav class="w-full space-y-2">
        <RouterLink 
            to="/" 
            class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-orange-700 transition"
        >
            <img src="@/assets/dash.png" alt="Dashboard" class="w-6 h-6 object-contain" />
            <span>Dashboard</span>
        </RouterLink>
        
        <RouterLink 
            to="/resident" 
            class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-orange-700 transition"
        >
            <img src="@/assets/group.png" alt="Residents" class="w-6 h-6 object-contain" />
            <span>Residents</span>
        </RouterLink>
      </nav>

      <!-- Logout Button -->
      <div class="mt-auto w-full">
        <button 
          @click="userStore.toggleLogoutModal()" 
          class="w-full py-2 bg-green-600 rounded-lg hover:bg-green-700 transition">
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <!-- Topbar -->
      <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-orange-600">Barangay Resident Info System</h1>
        <div class="flex items-center space-x-3">
          <span class="text-gray-600">Admin</span>
          <img src="@/assets/ncs_logo.svg" alt="logo" class="w-10 h-10 rounded-full border-2 border-orange-400 shine-logo"/>
        </div>
      </header>

      <!-- Dashboard Body -->
      <main class="p-6 space-y-6">
        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-12">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
          {{ error }}
          <button @click="fetchDashboardData" class="ml-4 underline">Retry</button>
        </div>

        <!-- Dashboard Content -->
        <template v-else>
          <!-- Cards -->
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center hover:shadow-lg transition">
              <h3 class="text-lg font-semibold text-gray-700">Total Residents</h3>
              <p class="text-3xl font-bold text-green-600 mt-2">{{ totalResidents }}</p>
            </div>
            <!-- <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center hover:shadow-lg transition">
              <h3 class="text-lg font-semibold text-gray-700">Households</h3>
              <p class="text-3xl font-bold text-orange-500 mt-2">{{ totalHouseholds }}</p>
            </div> -->
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center hover:shadow-lg transition">
              <h3 class="text-lg font-semibold text-gray-700">Voters</h3>
              <p class="text-3xl font-bold text-blue-600 mt-2">{{ totalVoters }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md flex flex-col items-center hover:shadow-lg transition">
              <h3 class="text-lg font-semibold text-gray-700">Non-Voters</h3>
              <p class="text-3xl font-bold text-pink-500 mt-2">{{ totalNonVoters }}</p>
            </div>
          </div>

          <!-- Table Preview -->
          <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="flex justify-between items-center mb-4">
              <h3 class="text-lg font-semibold text-gray-700">Recent Residents</h3>
              <RouterLink 
                to="/resident" 
                class="text-orange-600 hover:text-orange-700 font-medium text-sm"
              >
                View All →
              </RouterLink>
            </div>

            <!-- Empty State -->
            <div v-if="residents.length === 0" class="text-center py-8 text-gray-500">
              <p>No residents found. Add your first resident!</p>
              <RouterLink 
                to="/resident" 
                class="mt-4 inline-block px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition"
              >
                Add Resident
              </RouterLink>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-orange-100">
                    <th class="p-3">Picture</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Household</th>
                    <th class="p-3">Age</th>
                    <th class="p-3">Sex</th>
                    <th class="p-3">Voter Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr 
                    v-for="(resident, index) in recentResidents" 
                    :key="index" 
                    class="border-b hover:bg-gray-50 transition"
                  >
                    <td class="p-3">
                      <img
                        v-if="resident.picture"
                        :src="`http://127.0.0.1:8000/storage/${resident.picture}`"
                        :alt="`${resident.firstname} ${resident.lastname}`"
                        class="w-10 h-10 object-cover rounded-full border-2 border-orange-300"
                      />
                      <div v-else class="w-10 h-10 bg-orange-200 rounded-full flex items-center justify-center">
                        <span class="text-orange-600 font-semibold text-sm">
                          {{ resident.firstname.charAt(0) }}{{ resident.lastname.charAt(0) }}
                        </span>
                      </div>
                    </td>
                    <td class="p-3">
                      <div class="font-medium">{{ resident.firstname }} {{ resident.lastname }}</div>
                      <div class="text-xs text-gray-500">{{ resident.middlename || '-' }}</div>
                    </td>
                    <td class="p-3">{{ resident.address || '-' }}</td>
                    <td class="p-3">{{ resident.age }}</td>
                    <td class="p-3">{{ resident.sex }}</td>
                    <td class="p-3">
                      <span 
                        v-if="resident.voter_status && resident.voter_status.toLowerCase() === 'yes'"
                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium"
                      >
                        Voter
                      </span>
                      <span 
                        v-else
                        class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium"
                      >
                        Non-Voter
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </template>
      </main>
    </div>

    <!-- Logout Confirmation Modal -->
    <transition name="fade-scale">
      <div
        v-if="userStore.isLogoutModalShown"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      >
        <div class="bg-white rounded-xl p-6 w-96 shadow-lg flex flex-col items-center">
          <h3 class="text-lg font-semibold mb-4">Confirm Logout</h3>
          <p class="text-gray-600 mb-6 text-center">
            Are you sure you want to logout?
          </p>
          <div class="flex gap-4">
            <button
              @click="confirmLogout"
              class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
            >
              Yes, Logout
            </button>
            <button
              @click="userStore.toggleLogoutModal"
              class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<style>
/* Shine effect reused */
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

/* Modal fade + scale animation */
.fade-scale-enter-active, .fade-scale-leave-active {
  transition: all 0.3s ease;
}
.fade-scale-enter-from, .fade-scale-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
.fade-scale-enter-to, .fade-scale-leave-from {
  opacity: 1;
  transform: scale(1);
}
</style>