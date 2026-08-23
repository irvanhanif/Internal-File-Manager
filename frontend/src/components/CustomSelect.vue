<template>
  <div class="relative w-full" ref="selectRef">
    <!-- Hidden input for HTML5 form validation -->
    <input
      type="text"
      class="absolute inset-x-0 bottom-0 w-full h-0 opacity-0 pointer-events-none"
      :value="modelValue"
      :required="required"
      tabindex="-1"
    />

    <!-- Trigger Button -->
    <button
      type="button"
      @click="toggleDropdown"
      class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all text-left cursor-pointer"
    >
      <span :class="{ 'text-slate-400': !selectedOption }">
        {{ selectedOption ? selectedOption.label : placeholder }}
      </span>
      <ChevronDown class="w-4 h-4 text-slate-400 shrink-0 ml-2" />
    </button>

    <!-- Options List Panel -->
    <div
      v-if="isOpen"
      class="absolute left-0 right-0 mt-1.5 max-h-60 overflow-y-auto bg-white border border-slate-200/80 rounded-xl shadow-lg z-50 py-1"
    >
      <button
        v-if="allowEmpty"
        type="button"
        @click="selectOption(null)"
        class="w-full text-left px-4 py-2 text-xs font-semibold text-slate-400 hover:bg-slate-50 hover:text-slate-800 transition-colors"
      >
        {{ emptyLabel }}
      </button>
      <button
        type="button"
        v-for="opt in options"
        :key="opt.value"
        @click="selectOption(opt)"
        class="w-full text-left px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-teal-700 transition-colors"
        :class="{ 'bg-teal-50/50 text-teal-700 font-bold': modelValue === opt.value }"
      >
        {{ opt.label }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { ChevronDown } from 'lucide-vue-next'

const props = defineProps({
  modelValue: {
    type: [String, Number],
    default: '',
  },
  options: {
    type: Array,
    required: true,
  },
  placeholder: {
    type: String,
    default: 'Select Option',
  },
  allowEmpty: {
    type: Boolean,
    default: false,
  },
  emptyLabel: {
    type: String,
    default: 'Clear Selection',
  },
  required: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['update:modelValue'])

const isOpen = ref(false)
const selectRef = ref(null)

const selectedOption = computed(() => {
  return props.options.find(opt => String(opt.value) === String(props.modelValue))
})

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

const selectOption = (opt) => {
  emit('update:modelValue', opt ? opt.value : '')
  isOpen.value = false
}

const handleClickOutside = (e) => {
  if (selectRef.value && !selectRef.value.contains(e.target)) {
    isOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
