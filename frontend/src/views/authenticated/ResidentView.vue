<script setup>
import { ref, reactive, onMounted } from "vue"
import { useUserStore } from "@/stores/userStore"
import { useRouter } from "vue-router"
import api from "@/config/axiosConfig"
import logoUrl from "@/assets/ncs_logo.svg"

const router = useRouter()
const userStore = useUserStore()

// Logout handler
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

// Residents
const showModal = ref(false)
const showEditModal = ref(false)
const residents = ref([])
const editingResident = ref(null)

// New resident form
const newResident = reactive({
  lastname: "",
  firstname: "",
  middlename: "",
  address: "",
  email: "",
  marital_status: "",
  age: "",
  sex: "",
  bday: "",
  nationality: "",
  ethnicity: "",
  voter_status: "",
  picture: null,
})

// Edit resident form
const editResident = reactive({
  id: null,
  lastname: "",
  firstname: "",
  middlename: "",
  address: "",
  email: "",
  marital_status: "",
  age: "",
  sex: "",
  bday: "",
  nationality: "",
  ethnicity: "",
  voter_status: "",
  picture: null,
})

const imagePreview = ref(null)
const editImagePreview = ref(null)

// File upload handler for new resident
const handleFileUpload = (event) => {
  const file = event.target.files[0]
  newResident.picture = file
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => (imagePreview.value = e.target.result)
    reader.readAsDataURL(file)
  } else {
    imagePreview.value = null
  }
}

// File upload handler for edit resident
const handleEditFileUpload = (event) => {
  const file = event.target.files[0]
  editResident.picture = file
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => (editImagePreview.value = e.target.result)
    reader.readAsDataURL(file)
  } else {
    editImagePreview.value = null
  }
}

// Fetch residents from backend
const fetchResidents = async () => {
  try {
    const response = await api.get("/residents")
    residents.value = response.data.residents
  } catch (error) {
    console.error("Failed to fetch residents:", error)
  }
}

// Add resident
const addResident = async () => {
  try {
    const formData = new FormData()
    Object.keys(newResident).forEach((key) => {
      if (newResident[key] !== null && newResident[key] !== "") {
        formData.append(key, newResident[key])
      }
    })

    const response = await api.post("/residents", formData, {
      headers: { "Content-Type": "multipart/form-data" },
    })

    residents.value.push(response.data.resident)

    // Reset form
    Object.keys(newResident).forEach((key) => (newResident[key] = ""))
    newResident.picture = null
    imagePreview.value = null
    showModal.value = false
    alert("Resident added successfully!")
  } catch (error) {
    console.error("Failed to add resident:", error)
    alert("Failed to add resident!")
  }
}

// Open edit modal
const openEditModal = (resident) => {
  editResident.id = resident.id
  editResident.lastname = resident.lastname
  editResident.firstname = resident.firstname
  editResident.middlename = resident.middlename || ""
  editResident.address = resident.address
  editResident.email = resident.email || ""
  editResident.marital_status = resident.marital_status || ""
  editResident.age = resident.age
  editResident.sex = resident.sex
  editResident.bday = resident.bday || ""
  editResident.nationality = resident.nationality || ""
  editResident.ethnicity = resident.ethnicity || ""
  editResident.voter_status = resident.voter_status || ""
  editResident.picture = null
  
  // Set existing image preview
  if (resident.picture) {
    editImagePreview.value = `http://127.0.0.1:8000/storage/${resident.picture}`
  } else {
    editImagePreview.value = null
  }
  
  showEditModal.value = true
}

// Update resident
const updateResident = async () => {
  try {
    const formData = new FormData()
    formData.append("_method", "PUT")
    
    Object.keys(editResident).forEach((key) => {
      if (key !== "id" && editResident[key] !== null && editResident[key] !== "") {
        formData.append(key, editResident[key])
      }
    })

    const response = await api.post(`/residents/${editResident.id}`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    })

    // Update the resident in the list
    const index = residents.value.findIndex(r => r.id === editResident.id)
    if (index !== -1) {
      residents.value[index] = response.data.resident
    }

    // Reset form
    Object.keys(editResident).forEach((key) => (editResident[key] = ""))
    editResident.picture = null
    editImagePreview.value = null
    showEditModal.value = false
    alert("Resident updated successfully!")
  } catch (error) {
    console.error("Failed to update resident:", error)
    alert("Failed to update resident!")
  }
}

// Delete resident
const deleteResident = async (id) => {
  if (!confirm("Are you sure you want to delete this resident?")) {
    return
  }

  try {
    await api.delete(`/residents/${id}`)
    
    // Remove from list
    residents.value = residents.value.filter(r => r.id !== id)
    alert("Resident deleted successfully!")
  } catch (error) {
    console.error("Failed to delete resident:", error)
    alert("Failed to delete resident!")
  }
}

// Download CSV
const downloadCSV = () => {
  if (residents.value.length === 0) {
    alert("No residents to export!")
    return
  }

  // Define CSV headers
  const headers = [
    "Last Name",
    "First Name", 
    "Middle Name",
    "Address",
    "Email",
    "Marital Status",
    "Age",
    "Sex",
    "Birthday",
    "Nationality",
    "Ethnicity",
    "Voter Status"
  ]

  // Map data to CSV rows
  const rows = residents.value.map(resident => [
    resident.lastname || "",
    resident.firstname || "",
    resident.middlename || "",
    resident.address || "",
    resident.email || "",
    resident.marital_status || "",
    resident.age || "",
    resident.sex || "",
    resident.bday || "",
    resident.nationality || "",
    resident.ethnicity || "",
    resident.voter_status || ""
  ])

  // Combine headers and rows
  const csvContent = [
    headers.join(","),
    ...rows.map(row => row.map(cell => `"${cell}"`).join(","))
  ].join("\n")

  // Create blob and download
  const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" })
  const link = document.createElement("a")
  const url = URL.createObjectURL(blob)
  
  link.setAttribute("href", url)
  link.setAttribute("download", `residents_${new Date().toISOString().split('T')[0]}.csv`)
  link.style.visibility = "hidden"
  
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

// Fetch residents on component mount
onMounted(() => {
  fetchResidents()
})
</script>

<template>
  <div class="flex min-h-screen bg-orange-50">
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-orange-500 via-orange-600 to-orange-500 text-white p-6 flex flex-col items-center">
      <div class="relative w-28 h-28 mb-3 shine-logo overflow-hidden rounded-full flex justify-center items-center">
        <img :src="logoUrl" alt="NCST logo" class="w-full h-full object-contain" />
      </div>
      <h2 class="text-2xl font-bold mb-8 text-center">BRGY NCST</h2>

      <nav class="w-full space-y-2">
        <RouterLink to="/" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-orange-700 transition">
          <img src="@/assets/dash.png" alt="Dashboard" class="w-6 h-6 object-contain" />
          <span>Dashboard</span>
        </RouterLink>
        <RouterLink to="/resident" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-orange-700 transition">
          <img src="@/assets/group.png" alt="Residents" class="w-6 h-6 object-contain" />
          <span>Residents</span>
        </RouterLink>
      </nav>

      <!-- Logout -->
      <div class="mt-auto w-full">
        <button @click="userStore.toggleLogoutModal()" class="w-full py-2 bg-green-600 rounded-lg hover:bg-green-700 transition">
          Logout
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-orange-600">Barangay Resident Info System</h1>
        <div class="flex items-center space-x-3">
          <span class="text-gray-600">Admin</span>
          <img :src="logoUrl" alt="logo" class="w-10 h-10 rounded-full border-2 border-orange-400 shine-logo"/>
        </div>
      </header>

      <main class="p-6 space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
          <h2 class="text-2xl font-bold text-gray-700">Residents Management</h2>
          <div class="flex gap-3">
            <button 
              @click="downloadCSV" 
              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition flex items-center gap-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Export CSV
            </button>
            <button 
              @click="showModal = true" 
              class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-md transition"
            >
              + Add Resident
            </button>
          </div>
        </div>

        <!-- Residents Table -->
        <div class="bg-white p-6 rounded-xl shadow-md overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-orange-100">
                <th class="p-3">Picture</th>
                <th class="p-3">Last Name</th>
                <th class="p-3">First Name</th>
                <th class="p-3">Middle Name</th>
                <th class="p-3">Household</th>
                <th class="p-3">Age</th>
                <th class="p-3">Sex</th>
                <th class="p-3">Marital Status</th>
                <th class="p-3">Voter Status</th>
                <th class="p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(resident, index) in residents" :key="index" class="border-b hover:bg-gray-50">
                <td class="p-3">
                  <img
                    v-if="resident.picture"
                    :src="`http://127.0.0.1:8000/storage/${resident.picture}`"
                    class="w-12 h-12 object-cover rounded-full border"
                  />
                  <span v-else>-</span>
                </td>
                <td class="p-3">{{ resident.lastname }}</td>
                <td class="p-3">{{ resident.firstname }}</td>
                <td class="p-3">{{ resident.middlename || '-' }}</td>
                <td class="p-3">{{ resident.address }}</td>
                <td class="p-3">{{ resident.age }}</td>
                <td class="p-3">{{ resident.sex }}</td>
                <td class="p-3">{{ resident.marital_status || '-' }}</td>
                <td class="p-3">{{ resident.voter_status || '-' }}</td>
                <td class="p-3">
                  <div class="flex gap-2">
                    <button 
                      @click="openEditModal(resident)"
                      class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded transition"
                    >
                      Edit
                    </button>
                    <button 
                      @click="deleteResident(resident.id)"
                      class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white text-sm rounded transition"
                    >
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </main>
    </div>

    <!-- Add Resident Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black/40 flex justify-center items-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative max-h-[90vh] overflow-y-auto">
        <div class="flex justify-center mb-4">
          <img :src="logoUrl" alt="NCST logo" class="w-24 h-24 object-contain" />
        </div>
        <h2 class="text-2xl font-bold text-orange-600 mb-4 text-center">Add New Resident</h2>
        <form @submit.prevent="addResident" class="space-y-3">
          <input v-model="newResident.lastname" type="text" placeholder="Last Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" required />
          <input v-model="newResident.firstname" type="text" placeholder="First Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" required />
          <input v-model="newResident.middlename" type="text" placeholder="Middle Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" />
          <input v-model="newResident.address" type="text" placeholder="Address" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" required />
          <input v-model="newResident.email" type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" />
          <select v-model="newResident.marital_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
            <option disabled value="">Marital Status</option>
            <option>Single</option>
            <option>Married</option>
            <option>Divorced</option>
            <option>Widowed</option>
          </select>
          <input v-model="newResident.age" type="number" placeholder="Age" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" required />
          <select v-model="newResident.sex" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" required>
            <option disabled value="">Sex</option>
            <option>Male</option>
            <option>Female</option>
          </select>
          <input v-model="newResident.bday" type="date" placeholder="Birthday" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" />
          <input v-model="newResident.nationality" type="text" placeholder="Nationality" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" />
          <input v-model="newResident.ethnicity" type="text" placeholder="Ethnicity" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500" />
          <select v-model="newResident.voter_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
            <option disabled value="">Voter Status</option>
            <option>Yes</option>
            <option>No</option>
          </select>
          <input type="file" @change="handleFileUpload" class="w-full py-2" accept="image/*" />

          <div v-if="imagePreview" class="flex justify-center">
            <img :src="imagePreview" class="w-24 h-24 object-cover rounded-full border" />
          </div>

          <div class="flex justify-end space-x-3 pt-4">
            <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Add</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Resident Modal -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black/40 flex justify-center items-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative max-h-[90vh] overflow-y-auto">
        <div class="flex justify-center mb-4">
          <img :src="logoUrl" alt="NCST logo" class="w-24 h-24 object-contain" />
        </div>
        <h2 class="text-2xl font-bold text-blue-600 mb-4 text-center">Edit Resident</h2>
        <form @submit.prevent="updateResident" class="space-y-3">
          <input v-model="editResident.lastname" type="text" placeholder="Last Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required />
          <input v-model="editResident.firstname" type="text" placeholder="First Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required />
          <input v-model="editResident.middlename" type="text" placeholder="Middle Name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
          <input v-model="editResident.address" type="text" placeholder="Address" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required />
          <input v-model="editResident.email" type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
          <select v-model="editResident.marital_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            <option disabled value="">Marital Status</option>
            <option>Single</option>
            <option>Married</option>
            <option>Divorced</option>
            <option>Widowed</option>
          </select>
          <input v-model="editResident.age" type="number" placeholder="Age" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required />
          <select v-model="editResident.sex" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            <option disabled value="">Sex</option>
            <option>Male</option>
            <option>Female</option>
          </select>
          <input v-model="editResident.bday" type="date" placeholder="Birthday" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
          <input v-model="editResident.nationality" type="text" placeholder="Nationality" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
          <input v-model="editResident.ethnicity" type="text" placeholder="Ethnicity" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
          <select v-model="editResident.voter_status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            <option disabled value="">Voter Status</option>
            <option>Yes</option>
            <option>No</option>
          </select>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Change Picture (optional)</label>
            <input type="file" @change="handleEditFileUpload" class="w-full py-2" accept="image/*" />
          </div>

          <div v-if="editImagePreview" class="flex justify-center">
            <img :src="editImagePreview" class="w-24 h-24 object-cover rounded-full border" />
          </div>

          <div class="flex justify-end space-x-3 pt-4">
            <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Update</button>
          </div>
        </form>
      </div>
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