<template>
  <div
    v-if="isOpen"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-6 z-50 animate-in fade-in duration-200"
  >
    <div
      class="w-full bg-white border border-slate-200/50 rounded-2xl shadow-xl p-6 space-y-4"
      :class="sizeClass"
    >
      <!-- Header -->
      <div class="flex justify-between items-center">
        <h5 class="font-bold text-slate-800 text-sm sm:text-base flex items-center gap-2">
          <slot name="icon"></slot>
          <span>{{ title }}</span>
        </h5>
        <button
          type="button"
          @click="closeModal"
          class="p-1 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer"
        >
          <X class="w-4 h-4 text-slate-400" />
        </button>
      </div>

      <!-- Body / Content -->
      <div>
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { X } from 'lucide-vue-next'

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  title: {
    type: String,
    default: '',
  },
  size: {
    type: String,
    default: 'md', // sm, md, lg
  },
})

const emit = defineEmits(['close', 'update:isOpen'])

const sizeClass = computed(() => {
  if (props.size === 'sm') return 'max-w-sm'
  if (props.size === 'lg') return 'max-w-lg'
  return 'max-w-md'
})

const closeModal = () => {
  emit('close')
  emit('update:isOpen', false)
}
</script>
