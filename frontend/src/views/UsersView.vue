<template>
  <Layout>
    <template #header>
      <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
        <span class="text-slate-800 font-semibold text-lg">User Management</span>
      </div>
    </template>

    <div class="space-y-6">
      <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
        <div v-if="loading" class="flex flex-col items-center justify-center p-20 gap-2">
          <div class="w-8 h-8 border-4 border-teal-100 border-t-teal-600 rounded-full animate-spin"></div>
          <p class="text-xs text-slate-400 font-medium">Reading users data...</p>
        </div>

        <div v-else>
          <div class="grid grid-cols-12 gap-4 px-6 py-3 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-4">Name</div>
            <div class="col-span-4">Email</div>
            <div class="col-span-2">Role</div>
            <div class="col-span-2 text-right">Actions</div>
          </div>

          <div class="divide-y divide-slate-100">
            <div v-if="users.length === 0" class="p-20 text-center text-slate-400 text-sm">
              No users found.
            </div>

            <div
              v-for="user in users"
              :key="user.id"
              class="grid grid-cols-12 gap-4 px-6 py-4 items-center hover:bg-slate-50 transition-colors duration-150"
            >
              <div class="col-span-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 font-bold text-sm">
                  {{ user.name.charAt(0).toUpperCase() }}
                </div>
                <span class="text-sm font-semibold text-slate-800">{{ user.name }}</span>
              </div>
              <div class="col-span-4 text-xs text-slate-600 font-medium">
                {{ user.email }}
              </div>
              <div class="col-span-2">
                <span
                  class="inline-block px-2.5 py-0.5 text-[10px] font-semibold rounded-full uppercase"
                  :class="user.role === 'admin' ? 'bg-teal-50 text-teal-700' : 'bg-slate-100 text-slate-500'"
                >
                  {{ user.role }}
                </span>
              </div>
              <div class="col-span-2 flex items-center justify-end gap-1.5">
                <button
                  @click="openEditModal(user)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition-all shrink-0"
                >
                  <Edit3 class="w-3.5 h-3.5" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Edit User -->
    <CustomModal :isOpen="modalOpen" @close="modalOpen = false" title="Edit User Details">
      <form @submit.prevent="updateUser" class="space-y-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Name</label>
          <input
            type="text"
            v-model="userName"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
          />
        </div>
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Email Address</label>
          <input
            type="email"
            v-model="userEmail"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
          />
        </div>
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">User Role</label>
          <CustomSelect
            v-model="userRole"
            :options="roleOptions"
            placeholder="Select Role"
            required
          />
          <p v-if="showUserErrors && !userRole" class="text-[10px] text-rose-500 font-bold mt-1">Role is required</p>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="modalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl">Cancel</button>
          <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl">Update</button>
        </div>
      </form>
    </CustomModal>

    <!-- Alert Modal / Warning dialog -->
    <AlertModal :isOpen="alertOpen" @close="alertOpen = false" :message="alertMessage" />
  </Layout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import userService from '@/services/userService'
import Layout from '@/components/Layout.vue'
import CustomSelect from '@/components/CustomSelect.vue'
import CustomModal from '@/components/CustomModal.vue'
import AlertModal from '@/components/AlertModal.vue'
import { Edit3 } from 'lucide-vue-next'

const roleOptions = [
  { value: 'viewer', label: 'Viewer' },
  { value: 'admin', label: 'Admin' }
]

const loading = ref(true)
const users = ref([])

const modalOpen = ref(false)
const selectedUser = ref(null)
const userName = ref('')
const userEmail = ref('')
const userRole = ref('')
const showUserErrors = ref(false)

const alertOpen = ref(false)
const alertMessage = ref('')

const fetchUsers = async () => {
  loading.value = true
  try {
    const response = await userService.getAll()
    users.value = response.data.data || []
  } catch (error) {
    console.error('Failed to load users list', error)
  } finally {
    loading.value = false
  }
}

const openEditModal = (user) => {
  selectedUser.value = user
  userName.value = user.name
  userEmail.value = user.email
  userRole.value = user.role
  showUserErrors.value = false
  modalOpen.value = true
}

const updateUser = async () => {
  if (!userRole.value) {
    showUserErrors.value = true
    return
  }
  try {
    await userService.update(selectedUser.value.id, {
      name: userName.value,
      email: userEmail.value,
      role: userRole.value,
    })
    modalOpen.value = false
    fetchUsers()
  } catch (error) {
    alertMessage.value = error.response?.data?.message || 'Failed to update user details.'
    alertOpen.value = true
  }
}

onMounted(() => {
  fetchUsers()
})
</script>
