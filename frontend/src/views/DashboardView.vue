<template>
  <Layout>
    <template #header>
      <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
        <span class="text-slate-800 font-semibold text-lg">Dashboard</span>
      </div>
    </template>

    <div v-if="loading" class="flex flex-col items-center justify-center min-h-[300px] gap-3">
      <div class="w-8 h-8 border-4 border-teal-200 border-t-teal-600 rounded-full animate-spin"></div>
      <p class="text-xs text-slate-400 font-medium">Loading statistics...</p>
    </div>

    <div v-else class="space-y-8 animate-in fade-in duration-300">
      <!-- Stats Row -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Folders Stat -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 flex items-center justify-between shadow-sm">
          <div class="space-y-1">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Folders</span>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ totalFolders }}</h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center">
            <Folder class="w-6 h-6" />
          </div>
        </div>

        <!-- Files Stat -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 flex items-center justify-between shadow-sm">
          <div class="space-y-1">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Files</span>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ totalFiles }}</h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center">
            <FileText class="w-6 h-6" />
          </div>
        </div>

        <!-- Departments Stat -->
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 flex items-center justify-between shadow-sm">
          <div class="space-y-1">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Departments</span>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">{{ totalDepartments }}</h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <Building2 class="w-6 h-6" />
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
          <h4 class="font-bold text-slate-800 tracking-tight">Recent Activities</h4>
          <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">10 Latest items</span>
        </div>

        <div class="divide-y divide-slate-100">
          <div v-if="recentItems.length === 0" class="p-8 text-center text-slate-400 text-sm">
            No recent activities found.
          </div>
          <div
            v-for="item in recentItems"
            :key="item.globalId"
            class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors duration-150"
          >
            <div class="flex items-center gap-3">
              <div v-if="item.isFolder" class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                <Folder class="w-4.5 h-4.5" />
              </div>
              <div v-else class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                <FileText class="w-4.5 h-4.5" />
              </div>
              <div>
                <p class="text-sm font-semibold text-slate-800">{{ item.name || item.title }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">
                  Uploaded at {{ formatDate(item.created_at, true) }}
                  <span v-if="!item.isFolder && item.department"> • {{ item.department.name }}</span>
                </p>
              </div>
            </div>
            <div class="text-right">
              <span class="inline-block px-2.5 py-1 text-[10px] font-semibold rounded-full uppercase" :class="item.isFolder ? 'bg-teal-50 text-teal-700' : 'bg-sky-50 text-sky-700'">
                {{ item.isFolder ? 'Folder' : 'File' }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import Layout from '@/components/Layout.vue'
import { Folder, FileText, Building2 } from 'lucide-vue-next'
import { formatDate } from '@/utils/format'

const loading = ref(true)
const totalFolders = ref(0)
const totalFiles = ref(0)
const totalDepartments = ref(0)
const recentItems = ref([])

onMounted(async () => {
  try {
    const [foldersRes, filesRes, deptsRes] = await Promise.all([
      api.get('/folders?all=true'),
      api.get('/files'),
      api.get('/departments'),
    ])

    // stats
    totalFolders.value = foldersRes.data.data ? foldersRes.data.data.length : 0
    totalFiles.value = filesRes.data.meta ? filesRes.data.meta.total : (filesRes.data.data ? filesRes.data.data.length : 0)
    totalDepartments.value = deptsRes.data.meta ? deptsRes.data.meta.total : (deptsRes.data.data ? deptsRes.data.data.length : 0)

    // parse & merge recent
    const listFolders = (foldersRes.data.data || []).map(f => ({
      ...f,
      isFolder: true,
      globalId: `folder-${f.id}`,
    }))

    const listFiles = (filesRes.data.data || []).map(f => ({
      ...f,
      isFolder: false,
      globalId: `file-${f.id}`,
      created_at: f.uploaded_at || f.created_at,
    }))

    const combined = [...listFolders, ...listFiles]
    combined.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))

    recentItems.value = combined.slice(0, 10)
  } catch (error) {
    console.error('Failed to load dashboard statistics', error)
  } finally {
    loading.value = false
  }
})
</script>
