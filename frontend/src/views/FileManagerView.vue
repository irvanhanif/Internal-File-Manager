<template>
  <Layout>
    <!-- Header/Breadcrumbs -->
    <template #header>
      <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium select-none">
        <button @click="navigateToRoot" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
          <Home class="w-3.5 h-3.5" />
          <span>Root</span>
        </button>
        <template v-for="(crumb, idx) in breadcrumbs" :key="crumb.id">
          <ChevronRight class="w-3 h-3 text-slate-300" />
          <button
            @click="navigateToFolder(crumb.id)"
            class="hover:text-slate-800 transition-colors"
            :class="{ 'text-slate-800 font-semibold': idx === breadcrumbs.length - 1 }"
          >
            {{ crumb.name }}
          </button>
        </template>
      </div>
    </template>

    <!-- Header Actions -->
    <template #actions>
      <div class="flex items-center gap-2" v-if="authStore.isAdmin">
        <button
          @click="openNewFolderModal"
          class="flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-all"
        >
          <Plus class="w-3.5 h-3.5" />
          <span>New Folder</span>
        </button>
        <button
          @click="openUploadModal"
          class="flex items-center gap-1.5 px-3 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-xl transition-all shadow-sm shadow-teal-600/10"
        >
          <Upload class="w-3.5 h-3.5" />
          <span>Upload File</span>
        </button>
      </div>
    </template>

    <div class="space-y-6">
      <!-- Toolbar: Search and Filter -->
      <div class="flex flex-col sm:flex-row gap-4 justify-between bg-white border border-slate-200/60 p-4 rounded-2xl shadow-sm">
        <div class="relative flex-1">
          <Search class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Search by title or filename..."
            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all text-xs"
          />
        </div>
        <div class="w-full sm:w-64">
          <CustomSelect
            v-model="selectedDept"
            :options="departmentOptions"
            placeholder="All Departments"
            allow-empty
            empty-label="All Departments"
          />
        </div>
      </div>

      <!-- Content Explorer -->
      <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden min-h-[300px]">
        <div v-if="loading" class="flex flex-col items-center justify-center p-20 gap-2">
          <div class="w-8 h-8 border-4 border-teal-100 border-t-teal-600 rounded-full animate-spin"></div>
          <p class="text-xs text-slate-400 font-medium">Reading files...</p>
        </div>

        <div v-else>
          <!-- List Headers -->
          <div class="grid grid-cols-12 gap-4 px-6 py-3 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-6">Name</div>
            <div class="col-span-3">Department</div>
            <div class="col-span-2">Size</div>
            <div class="col-span-1 text-right">Actions</div>
          </div>

          <!-- Items Row -->
          <div class="divide-y divide-slate-100">
            <!-- Empty Folder Message -->
            <div v-if="folders.length === 0 && files.length === 0" class="p-20 text-center text-slate-400 text-xs font-medium">
              This directory is empty.
            </div>

            <!-- Folders List -->
            <div
              v-for="folder in folders"
              :key="`folder-${folder.id}`"
              class="grid grid-cols-12 gap-4 px-6 py-4 items-center hover:bg-slate-50 transition-colors duration-150 group"
            >
              <div
                class="col-span-6 flex items-center gap-3 select-none"
                :class="folder.isTemp ? 'cursor-not-allowed opacity-60' : 'cursor-pointer'"
                @click="!folder.isTemp && navigateToFolder(folder.id)"
              >
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                  <Folder class="w-4.5 h-4.5" :class="{ 'animate-pulse': folder.isTemp }" />
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-800" :class="{ 'group-hover:text-teal-700 transition-colors': !folder.isTemp }">{{ folder.name }}</p>
                  <p class="text-[10px] text-slate-400 mt-0.5">
                    {{ folder.isTemp ? 'Saving folder...' : `Created at ${formatDate(folder.created_at)}` }}
                  </p>
                </div>
              </div>
              <div class="col-span-3 text-xs text-slate-500 font-medium">-</div>
              <div class="col-span-2 text-xs text-slate-500 font-medium">-</div>
              <div class="col-span-1 flex items-center justify-end gap-1.5">
                <button
                  v-if="authStore.isAdmin && !folder.isTemp"
                  @click="openDeleteFolderConfirmation(folder)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all shrink-0"
                >
                  <Trash2 class="w-3.5 h-3.5" />
                </button>
              </div>
            </div>

            <!-- Files List -->
            <div
              v-for="file in files"
              :key="`file-${file.id}`"
              class="grid grid-cols-12 gap-4 px-6 py-4 items-center hover:bg-slate-50 transition-colors duration-150 group"
            >
              <div @click="openPreview(file)" class="col-span-6 flex items-center gap-3 cursor-pointer group/title select-none">
                <div class="p-2 rounded-xl bg-slate-50 text-slate-400 group-hover/title:bg-teal-50 group-hover/title:text-teal-600 transition-all shrink-0">
                  <File class="w-4.5 h-4.5" />
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-semibold text-slate-800 group-hover/title:text-teal-600 group-hover/title:underline transition-all truncate" :title="file.name">{{ file.title }}</p>
                  <p class="text-[10px] text-slate-400 mt-0.5 truncate" :title="file.name">{{ file.name }} • {{ formatDate(file.uploaded_at || file.created_at) }}</p>
                </div>
              </div>
              <div class="col-span-3 text-xs text-slate-600 font-semibold">
                {{ file.department?.name || '-' }}
              </div>
              <div class="col-span-2 text-xs text-slate-500 font-medium">
                {{ formatBytes(file.size) }}
              </div>
              <div class="col-span-1 flex items-center justify-end gap-1.5">
                <button
                  @click="downloadFile(file)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition-all shrink-0"
                >
                  <Download class="w-3.5 h-3.5" />
                </button>
                <button
                  v-if="authStore.isAdmin"
                  @click="openDeleteFileConfirmation(file)"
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

    <!-- Modal New Folder -->
    <CustomModal :isOpen="newFolderModalOpen" @close="newFolderModalOpen = false" title="Create New Folder">
      <form @submit.prevent="createFolder" class="space-y-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Folder Name</label>
          <input
            type="text"
            v-model="newFolderName"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
            placeholder="e.g. Finance Report"
          />
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="newFolderModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl">Cancel</button>
          <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl">Create</button>
        </div>
      </form>
    </CustomModal>

    <!-- Modal Upload File -->
    <CustomModal :isOpen="uploadModalOpen" @close="uploadModalOpen = false" title="Upload Document">
      <form @submit.prevent="uploadFile" class="space-y-4">
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Document Title</label>
          <input
            type="text"
            v-model="uploadTitle"
            required
            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all"
            placeholder="e.g. Laporan Januari"
          />
        </div>
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Department</label>
          <CustomSelect
            v-model="uploadDeptId"
            :options="departmentOptions"
            placeholder="Select Department"
            required
          />
          <p v-if="showUploadErrors && !uploadDeptId" class="text-[10px] text-rose-500 font-bold mt-1">Department is required</p>
        </div>
        <div>
          <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">File</label>
          <DragDropUpload v-model="selectedFile" />
          <p v-if="showUploadErrors && !selectedFile" class="text-[10px] text-rose-500 font-bold mt-1">File is required</p>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="uploadModalOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl">Cancel</button>
          <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl">
            Upload
          </button>
        </div>
      </form>
    </CustomModal>

    <!-- Alert Modal / Error warning -->
    <AlertModal :isOpen="alertOpen" @close="alertOpen = false" title="Action Blocked" :message="alertMessage" />

    <!-- Custom Delete Confirmation Modal -->
    <ConfirmModal
      :isOpen="confirmOpen"
      @close="confirmOpen = false"
      @confirm="executeConfirmAction"
      :title="confirmTitle"
      :message="confirmMessage"
    />

    <!-- Full-page File Preview -->
    <FilePreview :file="previewFile" @close="previewFile = null" @download="downloadFile" />

    <!-- Upload Progress Widget (GDrive Style) -->
    <UploadProgress :queue="uploadQueue" @clear="clearUploadQueue" />
  </Layout>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import folderService from '@/services/folderService'
import fileService from '@/services/fileService'
import departmentService from '@/services/departmentService'
import Layout from '@/components/Layout.vue'
import CustomSelect from '@/components/CustomSelect.vue'
import CustomModal from '@/components/CustomModal.vue'
import ConfirmModal from '@/components/ConfirmModal.vue'
import AlertModal from '@/components/AlertModal.vue'
import DragDropUpload from '@/components/DragDropUpload.vue'
import FilePreview from '@/components/FilePreview.vue'
import UploadProgress from '@/components/UploadProgress.vue'
import { Folder, File, Search, Plus, Upload, Trash2, Download, ChevronRight, Home, X } from 'lucide-vue-next'
import { formatDate, formatBytes } from '@/utils/format'
import { triggerBlobDownload } from '@/utils/download'
import { useDirectory } from '@/composables/useDirectory'
import { useUploadQueue } from '@/composables/useUploadQueue'

const authStore = useAuthStore()
const {
  loading,
  folders,
  files,
  breadcrumbs,
  activeFolderId,
  fetchDirectory
} = useDirectory()

const departments = ref([])

const departmentOptions = computed(() => {
  return departments.value.map(dept => ({
    value: dept.id,
    label: dept.name
  }))
})

// Filtering
const searchQuery = ref('')
const selectedDept = ref('')
const newFolderModalOpen = ref(false)
const newFolderName = ref('')

const uploadModalOpen = ref(false)
const uploadTitle = ref('')
const uploadDeptId = ref('')
const selectedFile = ref(null)
const showUploadErrors = ref(false)

// Alert Warnings
const alertOpen = ref(false)
const alertMessage = ref('')

const previewFile = ref(null)

// Custom Confirmation Dialogs
const confirmOpen = ref(false)
const confirmTitle = ref('')
const confirmMessage = ref('')
const executeConfirmAction = ref(() => {})

const navigateToRoot = () => {
  activeFolderId.value = null
  loadDirectory()
}

const navigateToFolder = (folderId) => {
  activeFolderId.value = folderId
  loadDirectory()
}

const loadDirectory = (silent = false) => {
  fetchDirectory(searchQuery.value, selectedDept.value, silent)
}

// Watch filters to trigger API-based search
let searchTimeout = null
watch(searchQuery, () => {
  if (searchTimeout) clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    loadDirectory()
  }, 300)
})

watch(selectedDept, () => {
  loadDirectory()
})

const openPreview = (file) => {
  previewFile.value = file
}

watch(selectedFile, (newFile) => {
  if (newFile && !uploadTitle.value) {
    const name = newFile.name
    uploadTitle.value = name.substring(0, name.lastIndexOf('.')) || name
  }
})

const openNewFolderModal = () => {
  newFolderName.value = ''
  newFolderModalOpen.value = true
}

const createFolder = async () => {
  const tempId = 'temp-' + Date.now()
  const folderName = newFolderName.value
  
  folders.value.push({
    id: tempId,
    name: folderName,
    isTemp: true
  })
  
  newFolderModalOpen.value = false

  folderService.create({
    name: folderName,
    parent_id: activeFolderId.value,
  }).then(() => {
    loadDirectory(true)
  }).catch((err) => {
    folders.value = folders.value.filter(f => f.id !== tempId)
    alertMessage.value = err.response?.data?.message || 'Failed to create folder.'
    alertOpen.value = true
  })
}

const openDeleteFolderConfirmation = (folder) => {
  confirmTitle.value = 'Delete Folder'
  confirmMessage.value = `Are you sure you want to delete folder "${folder.name}" and all its contents?`
  executeConfirmAction.value = async () => {
    try {
      await folderService.delete(folder.id)
      confirmOpen.value = false
      loadDirectory()
    } catch (err) {
      confirmOpen.value = false
      alertMessage.value = err.response?.data?.message || 'Failed to delete folder.'
      alertOpen.value = true
    }
  }
  confirmOpen.value = true
}

const openUploadModal = () => {
  uploadTitle.value = ''
  uploadDeptId.value = ''
  selectedFile.value = null
  showUploadErrors.value = false
  uploadModalOpen.value = true
}

const { uploadQueue, performUpload, clearUploadQueue } = useUploadQueue(() => {
  loadDirectory(true)
})

const uploadFile = () => {
  if (!uploadDeptId.value || !selectedFile.value) {
    showUploadErrors.value = true
    return
  }

  performUpload(selectedFile.value, uploadTitle.value, uploadDeptId.value, activeFolderId.value)
  
  uploadModalOpen.value = false
  selectedFile.value = null
  uploadTitle.value = ''
  uploadDeptId.value = ''
}

const downloadFile = async (file) => {
  try {
    const response = await fileService.download(file.id)
    triggerBlobDownload(response.data, file.name)
  } catch (err) {
    alertMessage.value = 'Failed to download file. Document might not exist on disk.'
    alertOpen.value = true
  }
}

const openDeleteFileConfirmation = (file) => {
  confirmTitle.value = 'Delete File'
  confirmMessage.value = `Are you sure you want to delete file "${file.title}"? This action is permanent.`
  executeConfirmAction.value = async () => {
    try {
      await fileService.delete(file.id)
      confirmOpen.value = false
      loadDirectory()
    } catch (err) {
      confirmOpen.value = false
      alertMessage.value = err.response?.data?.message || 'Failed to delete file.'
      alertOpen.value = true
    }
  }
  confirmOpen.value = true
}

onMounted(async () => {
  loadDirectory()
  try {
    const deptRes = await departmentService.getAll()
    departments.value = deptRes.data.data || []
  } catch (e) {
    console.error('Failed to load departments list', e)
  }
})
</script>
