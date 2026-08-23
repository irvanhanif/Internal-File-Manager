<template>
  <CustomModal :isOpen="isOpen" @close="$emit('close')" :title="title" size="sm">
    <div class="text-center space-y-4">
      <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
        <AlertCircle class="w-6 h-6" />
      </div>
      <p class="text-xs text-slate-500">{{ message }}</p>
      <button
        type="button"
        @click="$emit('close')"
        class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer"
      >
        Dismiss
      </button>
    </div>
  </CustomModal>
</template>

<script setup>
import CustomModal from './CustomModal.vue'
import { AlertCircle } from 'lucide-vue-next'

defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  title: {
    type: String,
    default: 'Action Failed',
  },
  message: {
    type: String,
    required: true,
  },
})

defineEmits(['close'])
</script>
