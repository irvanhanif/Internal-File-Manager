<template>
  <Layout>
    <template #header>
      <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
        <span class="text-slate-800 font-semibold text-lg">Departments</span>
      </div>
    </template>

    <template #actions>
      <button
        v-if="authStore.isAdmin"
        @click="openCreateModal"
        class="flex items-center gap-1.5 px-3 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl transition-all shadow-sm shadow-teal-600/10"
      >
        <Plus class="w-3.5 h-3.5" />
        <span>New Department</span>
      </button>
    </template>

    <div class="space-y-6">
      <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
        <div v-if="loading" class="flex flex-col items-center justify-center p-20 gap-2">
          <div class="w-8 h-8 border-4 border-teal-100 border-t-teal-600 rounded-full animate-spin"></div>
          <p class="text-xs text-slate-400 font-medium">Reading departments...</p>
        </div>

        <div v-else>
          <div class="grid grid-cols-12 gap-4 px-6 py-3 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-8">Department Name</div>
            <div class="col-span-4 text-right" v-if="authStore.isAdmin">Actions</div>
          </div>

          <div class="divide-y divide-slate-100">
            <div v-if="departments.length === 0" class="p-20 text-center text-slate-400 text-sm">
              No departments found.
            </div>

            <div
              v-for="dept in departments"
              :key="dept.id"
              class="grid grid-cols-12 gap-4 px-6 py-4 items-center hover:bg-slate-50 transition-colors duration-150"
            >
              <div class="col-span-8 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                  <Building2 class="w-4.5 h-4.5" />
                </div>
                <span class="text-sm font-semibold text-slate-800">{{ dept.name }}</span>
              </div>
              <div class="col-span-4 flex items-center justify-end gap-1.5" v-if="authStore.isAdmin">
                <button
                  @click="openEditModal(dept)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition-all shrink-0"
                >
                  <Edit3 class="w-3.5 h-3.5" />
                </button>
                <button
                  @click="confirmDelete(dept)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all shrink-0"
                >
                  <Trash2 class="w-3.5 h-3.5" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Form (Create/Edit) -->
    <CustomModal :isOpen="modalOpen" @close="modalOpen = false" :title="editingDept ? 'Edit Department' : 'Create Department'">
      <form @submit.prevent="saveDepartment" class="space-y-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Department Name</label>
          <input
            type="text"
            v-model="deptName"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
            placeholder="e.g. Legal & Contracts"
          />
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="modalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl">Cancel</button>
          <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl">Save</button>
        </div>
      </form>
    </CustomModal>

    <!-- Custom Delete Confirmation Modal -->
    <ConfirmModal
      :isOpen="confirmOpen"
      @close="confirmOpen = false"
      @confirm="executeConfirmAction"
      :title="confirmTitle"
      :message="confirmMessage"
    />

    <!-- Alert Modal / Warning dialog -->
    <AlertModal :isOpen="alertOpen" @close="alertOpen = false" :message="alertMessage" />
  </Layout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import departmentService from '@/services/departmentService'
import Layout from '@/components/Layout.vue'
import CustomModal from '@/components/CustomModal.vue'
import ConfirmModal from '@/components/ConfirmModal.vue'
import AlertModal from '@/components/AlertModal.vue'
import { Building2, Plus, Edit3, Trash2 } from 'lucide-vue-next'

const authStore = useAuthStore()
const loading = ref(true)
const departments = ref([])

const modalOpen = ref(false)
const editingDept = ref(null)
const deptName = ref('')

const alertOpen = ref(false)
const alertMessage = ref('')

const confirmOpen = ref(false)
const confirmTitle = ref('')
const confirmMessage = ref('')
const executeConfirmAction = ref(() => {})

const fetchDepartments = async () => {
  loading.value = true
  try {
    const response = await departmentService.getAll()
    departments.value = response.data.data || []
  } catch (error) {
    console.error('Failed to load departments', error)
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  editingDept.value = null
  deptName.value = ''
  modalOpen.value = true
}

const openEditModal = (dept) => {
  editingDept.value = dept
  deptName.value = dept.name
  modalOpen.value = true
}

const saveDepartment = async () => {
  try {
    if (editingDept.value) {
      await departmentService.update(editingDept.value.id, { name: deptName.value })
    } else {
      await departmentService.create({ name: deptName.value })
    }
    modalOpen.value = false
    fetchDepartments()
  } catch (error) {
    alertMessage.value = error.response?.data?.message || 'Failed to save department.'
    alertOpen.value = true
  }
}

const confirmDelete = async (dept) => {
  confirmTitle.value = 'Delete Department'
  confirmMessage.value = `Are you sure you want to delete department "${dept.name}"? This action is permanent.`
  executeConfirmAction.value = async () => {
    try {
      await departmentService.delete(dept.id)
      confirmOpen.value = false
      fetchDepartments()
    } catch (error) {
      confirmOpen.value = false
      alertMessage.value = error.response?.data?.message || 'Failed to delete department. Some files may still refer to it.'
      alertOpen.value = true
    }
  }
  confirmOpen.value = true
}

onMounted(() => {
  fetchDepartments()
})
</script>
