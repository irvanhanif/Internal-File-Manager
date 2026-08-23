<template>
  <div class="min-h-screen bg-slate-50 flex items-center justify-center p-6 antialiased font-sans">
    <div class="w-full max-w-md bg-white border border-slate-200/60 rounded-2xl shadow-xl shadow-slate-100/40 p-8">
      <!-- Title -->
      <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Welcome Back</h2>
        <p class="text-sm text-slate-500 mt-1.5">Sign in to manage your company files securely</p>
      </div>

      <!-- Errors -->
      <div v-if="error" class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 text-xs font-medium">
        {{ error }}
      </div>

      <!-- Form -->
      <form @submit.prevent="handleLogin" class="space-y-4">
        <div>
          <label for="email" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Email Address</label>
          <input
            id="email"
            type="email"
            v-model="email"
            required
            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all duration-200 text-sm"
            placeholder="name@company.com"
          />
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Password</label>
          <input
            id="password"
            type="password"
            v-model="password"
            required
            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all duration-200 text-sm"
            placeholder="••••••••"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full mt-6 py-3.5 bg-teal-600 hover:bg-teal-700 disabled:bg-teal-400 text-white font-semibold rounded-xl text-sm shadow-md shadow-teal-600/10 hover:shadow-lg hover:shadow-teal-700/20 transition-all duration-200 flex items-center justify-center gap-2"
        >
          <span v-if="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
          <span>Sign In</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')
const authStore = useAuthStore()

const handleLogin = async () => {
  loading.value = true
  error.value = ''
  try {
    await authStore.login(email.value, password.value)
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed. Please verify credentials.'
  } finally {
    loading.value = false
  }
}
</script>


