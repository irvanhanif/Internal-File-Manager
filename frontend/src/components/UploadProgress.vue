<template>
  <div
    v-if="queue.length > 0"
    class="fixed bottom-6 right-6 w-80 bg-white border border-slate-200/80 shadow-2xl rounded-2xl overflow-hidden z-50 animate-in slide-in-from-bottom duration-300"
  >
    <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b border-slate-100 text-slate-800">
      <span class="text-xs font-bold text-slate-700">Uploading {{ queue.length }} file(s)</span>
      <button @click="$emit('clear')" class="text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
        <XIcon class="w-4 h-4" />
      </button>
    </div>
    <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 p-2 space-y-2">
      <div v-for="up in queue" :key="up.id" class="p-2 space-y-1.5">
        <div class="flex items-center justify-between text-xs">
          <span class="font-semibold text-slate-700 truncate max-w-[180px]">{{ up.title }}</span>
          <span class="text-[10px] font-bold" :class="up.status === 'failed' ? 'text-rose-600' : 'text-slate-500'">
            {{ up.status === 'uploading' ? `${up.progress}%` : up.status === 'success' ? 'Finished' : 'Failed' }}
          </span>
        </div>
        <!-- Progress bar -->
        <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
          <div
            class="h-full rounded-full transition-all duration-350"
            :class="up.status === 'failed' ? 'bg-rose-500' : up.status === 'success' ? 'bg-teal-500' : 'bg-teal-600'"
            :style="{ width: `${up.progress}%` }"
          ></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { X as XIcon } from 'lucide-vue-next'

defineProps({
  queue: {
    type: Array,
    required: true,
  },
})

defineEmits(['clear'])
</script>
