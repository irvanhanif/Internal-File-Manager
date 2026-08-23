<template>
  <div
    @dragover="onDragOver"
    @dragleave="onDragLeave"
    @drop="onDrop"
    @click="triggerFileSelect"
    class="border-2 border-dashed rounded-2xl p-6 flex flex-col items-center justify-center gap-2 cursor-pointer transition-all duration-200 min-h-[120px]"
    :class="isDragActive ? 'border-teal-500 bg-teal-50/30' : modelValue ? 'border-teal-600/40 bg-teal-50/10' : 'border-slate-200 hover:border-teal-500/60 hover:bg-slate-50/50'"
  >
    <input
      type="file"
      ref="fileInputRef"
      @change="handleFileChange"
      class="hidden"
    />
    
    <Upload class="w-6 h-6 text-slate-400" :class="{ 'text-teal-600 animate-pulse': isDragActive }" />
    
    <div class="text-center">
      <p v-if="modelValue" class="text-xs font-semibold text-teal-700 truncate max-w-[280px]">
        {{ modelValue.name }}
      </p>
      <p v-else class="text-xs font-medium text-slate-500">
        Drag and drop your file here, or <span class="text-teal-600 font-semibold underline">browse</span>
      </p>
      <p class="text-[10px] text-slate-400 mt-1">
        {{ modelValue ? formatBytes(modelValue.size) : 'Maximum file size: 20MB' }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Upload } from 'lucide-vue-next'
import { formatBytes } from '@/utils/format'

const props = defineProps({
  modelValue: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['update:modelValue'])

const fileInputRef = ref(null)
const isDragActive = ref(false)

const onDragOver = (e) => {
  e.preventDefault()
  isDragActive.value = true
}

const onDragLeave = () => {
  isDragActive.value = false
}

const onDrop = (e) => {
  e.preventDefault()
  isDragActive.value = false
  if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
    emit('update:modelValue', e.dataTransfer.files[0])
  }
}

const triggerFileSelect = () => {
  if (fileInputRef.value) {
    fileInputRef.value.click()
  }
}

const handleFileChange = (e) => {
  if (e.target.files && e.target.files.length > 0) {
    emit('update:modelValue', e.target.files[0])
  }
}
</script>
