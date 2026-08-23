<template>
  <div class="min-h-screen bg-slate-50 flex font-sans text-slate-800 antialiased">
    <!-- Sidebar -->
    <aside class="w-64 bg-white/80 backdrop-blur-md border-r border-slate-200/50 flex flex-col justify-between p-6">
      <div>
        <!-- Logo -->
        <div class="flex items-center gap-2.5 px-2 py-4">
          <FolderClosed class="w-5 h-5 text-teal-600 shrink-0" />
          <span class="font-bold text-slate-800 tracking-tight text-base">File Explorer</span>
        </div>

        <!-- Navigation Menu -->
        <nav class="mt-8 space-y-1.5">
          <router-link
            to="/"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
            :class="$route.path === '/' ? 'bg-teal-50 text-teal-700 shadow-sm shadow-teal-50/50 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
          >
            <LayoutDashboard class="w-4 h-4" />
            <span>Dashboard</span>
          </router-link>

          <router-link
            to="/files"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
            :class="$route.path === '/files' ? 'bg-teal-50 text-teal-700 shadow-sm shadow-teal-50/50 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
          >
            <FolderClosed class="w-4 h-4" />
            <span>File Manager</span>
          </router-link>

          <router-link
            to="/departments"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
            :class="$route.path === '/departments' ? 'bg-teal-50 text-teal-700 shadow-sm shadow-teal-50/50 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
          >
            <Building2 class="w-4 h-4" />
            <span>Departments</span>
          </router-link>

          <router-link
            v-if="authStore.isAdmin"
            to="/users"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200"
            :class="$route.path === '/users' ? 'bg-teal-50 text-teal-700 shadow-sm shadow-teal-50/50 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
          >
            <Users class="w-4 h-4" />
            <span>User Management</span>
          </router-link>
        </nav>
      </div>

      <!-- Footer Info / Profile -->
      <div class="border-t border-slate-100 pt-4 flex flex-col gap-3">
        <div class="relative">
          <button
            @click="dropdownOpen = !dropdownOpen"
            class="w-full flex items-center justify-between p-2 rounded-xl hover:bg-slate-100 transition-all duration-200 text-left"
          >
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 rounded-full bg-teal-100 text-teal-700 font-bold flex items-center justify-center text-sm">
                {{ authStore.user?.name.charAt(0).toUpperCase() }}
              </div>
              <div class="truncate">
                <p class="text-xs font-semibold text-slate-800 truncate">{{ authStore.user?.name }}</p>
                <span class="inline-block text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-500 font-medium capitalize mt-0.5">{{ authStore.user?.role }}</span>
              </div>
            </div>
            <ChevronDown class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }" />
          </button>

          <!-- Dropdown -->
          <div
            v-if="dropdownOpen"
            class="absolute bottom-full left-0 w-full bg-white border border-slate-200/60 rounded-xl shadow-lg py-1 mb-2 z-50 animate-in fade-in slide-in-from-bottom-2 duration-200"
          >
            <div class="px-3 py-2 border-b border-slate-100">
              <p class="text-xs font-semibold text-slate-800">{{ authStore.user?.name }}</p>
              <p class="text-[10px] text-slate-400 truncate">{{ authStore.user?.email }}</p>
            </div>
            <button
              @click="handleLogout"
              class="w-full flex items-center gap-2 px-3 py-2 text-xs text-rose-600 hover:bg-rose-50 transition-colors duration-150 text-left"
            >
              <LogOut class="w-3.5 h-3.5" />
              <span>Sign out</span>
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
      <!-- Top Bar / Navbar -->
      <header class="h-16 border-b border-slate-200/50 bg-white/40 backdrop-blur-md px-8 flex items-center justify-between shrink-0">
        <div>
          <!-- Slot for breadcrumbs/title -->
          <slot name="header"></slot>
        </div>
        <div class="flex items-center gap-4">
          <slot name="actions"></slot>
        </div>
      </header>

      <!-- Main Scrollable Area -->
      <main class="flex-1 overflow-y-auto p-8">
        <slot></slot>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { LayoutDashboard, FolderClosed, Building2, Users, ChevronDown, LogOut } from 'lucide-vue-next'

const authStore = useAuthStore()
const dropdownOpen = ref(false)

const handleLogout = async () => {
  dropdownOpen.value = false
  await authStore.logout()
}
</script>
