<template>
  <div
    v-if="file"
    class="fixed inset-0 bg-slate-900/80 backdrop-blur-md z-[100] flex flex-col animate-in fade-in duration-200"
  >
    <!-- Top Bar -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200/20 bg-slate-900/60 backdrop-blur">
      <div class="flex items-center gap-3 min-w-0">
        <div class="p-2 rounded-xl bg-slate-800 text-teal-500 shrink-0">
          <FileIcon class="w-5 h-5" />
        </div>
        <div class="min-w-0">
          <h4 class="text-sm font-bold text-white truncate">{{ file.title }}</h4>
          <p class="text-[10px] text-slate-400 truncate mt-0.5">
            {{ file.name }} • {{ formatBytes(file.size) }}
          </p>
        </div>
      </div>
      
      <div class="flex items-center gap-3">
        <button
          type="button"
          @click="onDownload"
          class="px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-xl transition-all cursor-pointer flex items-center gap-1.5"
        >
          <Download class="w-3.5 h-3.5" />
          <span>Download</span>
        </button>
        <button
          type="button"
          @click="onClose"
          class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-all cursor-pointer"
        >
          <X class="w-5 h-5" />
        </button>
      </div>
    </div>

    <!-- Preview Body -->
    <div class="flex-1 flex items-center justify-center p-6 overflow-hidden relative">
      <div v-if="loading" class="flex flex-col items-center gap-3">
        <div class="w-10 h-10 border-4 border-teal-500/20 border-t-teal-500 rounded-full animate-spin"></div>
        <p class="text-xs font-medium text-slate-400">Loading preview...</p>
      </div>
      
      <template v-else>
        <!-- Image Preview -->
        <img
          v-if="isImage"
          :src="blobUrl"
          class="max-w-full max-h-[80vh] object-contain rounded-xl shadow-2xl animate-in zoom-in-95 duration-200"
          alt="Image preview"
        />
        
        <!-- PDF Preview -->
        <iframe
          v-else-if="isPdf"
          :src="blobUrl"
          class="w-full h-full max-w-5xl max-h-[80vh] border-0 rounded-xl bg-slate-900 shadow-2xl animate-in zoom-in-95 duration-200"
        ></iframe>
        
        <!-- Unsupported Fallback -->
        <div v-else class="text-center max-w-sm p-8 bg-slate-900/90 border border-slate-800 rounded-2xl space-y-4 animate-in zoom-in-95 duration-200">
          <div class="w-12 h-12 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center mx-auto">
            <FileIcon class="w-6 h-6" />
          </div>
          <div>
            <h5 class="text-sm font-bold text-white">Preview Not Available</h5>
            <p class="text-xs text-slate-400 mt-1">This file format is not supported for inline preview. Please download to view.</p>
          </div>
          <button
            type="button"
            @click="onDownload"
            class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-all cursor-pointer"
          >
            Download File
          </button>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue'
import { File as FileIcon, Download, X } from 'lucide-vue-next'
import { formatBytes } from '@/utils/format'
import fileService from '@/services/fileService'

const props = defineProps({
  file: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close', 'download'])

const loading = ref(false)
const blobUrl = ref('')

const isImage = computed(() => {
  return props.file?.mime_type && props.file.mime_type.startsWith('image/')
})

const isPdf = computed(() => {
  return props.file?.mime_type === 'application/pdf'
})

const loadPreview = async () => {
  if (!props.file) return
  
  loading.value = true
  // Revoke any existing object URL before fetching next
  if (blobUrl.value) {
    URL.revokeObjectURL(blobUrl.value)
    blobUrl.value = ''
  }

  try {
    const res = await fileService.download(props.file.id)
    blobUrl.value = URL.createObjectURL(new Blob([res.data], { type: props.file.mime_type }))
  } catch (err) {
    console.error('Failed to load preview blob', err)
  } finally {
    loading.value = false
  }
}

const onClose = () => {
  if (blobUrl.value) {
    URL.revokeObjectURL(blobUrl.value)
    blobUrl.value = ''
  }
  emit('close')
}

const onDownload = () => {
  emit('download', props.file)
}

watch(() => props.file, (newFile) => {
  if (newFile) {
    loadPreview()
  } else {
    if (blobUrl.value) {
      URL.revokeObjectURL(blobUrl.value)
      blobUrl.value = ''
    }
  }
}, { immediate: true })

onBeforeUnmount(() => {
  if (blobUrl.value) {
    URL.revokeObjectURL(blobUrl.value)
  }
})
</script>
