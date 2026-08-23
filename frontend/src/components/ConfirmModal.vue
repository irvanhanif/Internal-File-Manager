<template>
  <CustomModal :isOpen="isOpen" @close="$emit('close')" :title="title" size="sm">
    <template #icon>
      <Trash2 class="w-4 h-4 text-rose-600 shrink-0" />
    </template>
    <div class="space-y-4 pt-1">
      <p class="text-xs text-slate-500">{{ message }}</p>
      <div class="flex gap-2">
        <button
          type="button"
          @click="$emit('close')"
          class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          @click="$emit('confirm')"
          class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-xl transition-all cursor-pointer"
        >
          {{ confirmText }}
        </button>
      </div>
    </div>
  </CustomModal>
</template>

<script setup>
import CustomModal from './CustomModal.vue'
import { Trash2 } from 'lucide-vue-next'

defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  title: {
    type: String,
    default: 'Confirm Action',
  },
  message: {
    type: String,
    required: true,
  },
  confirmText: {
    type: String,
    default: 'Delete',
  },
})

defineEmits(['close', 'confirm'])
</script>
