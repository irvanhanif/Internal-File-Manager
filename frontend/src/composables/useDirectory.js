import { ref } from 'vue'
import folderService from '@/services/folderService'
import fileService from '@/services/fileService'

export function useDirectory() {
  const loading = ref(false)
  const folders = ref([])
  const files = ref([])
  const breadcrumbs = ref([])
  const activeFolderId = ref(null)

  const fetchDirectory = async (searchQuery = '', selectedDept = '', silent = false) => {
    if (!silent) loading.value = true
    try {
      const isSearchActive = searchQuery.trim() !== '' || selectedDept !== ''

      if (isSearchActive) {
        const [foldersRes, filesRes] = await Promise.all([
          folderService.getRootFolders({ all: true, search: searchQuery }),
          fileService.getAll({ all: true, search: searchQuery, department_id: selectedDept })
        ])
        folders.value = foldersRes.data.data || []
        files.value = filesRes.data.data || []
        breadcrumbs.value = []
      } else {
        if (activeFolderId.value === null) {
          const [foldersRes, filesRes] = await Promise.all([
            folderService.getRootFolders(),
            fileService.getAll({ folder_id: 'null' })
          ])
          folders.value = foldersRes.data.data || []
          files.value = filesRes.data.data || []
          breadcrumbs.value = []
        } else {
          const response = await folderService.getById(activeFolderId.value)
          const folderData = response.data.data
          folders.value = folderData.children || []
          files.value = folderData.files || []

          const path = []
          let curr = folderData
          while (curr) {
            path.unshift({ id: curr.id, name: curr.name })
            curr = curr.parent
          }
          breadcrumbs.value = path
        }
      }
    } catch (error) {
      console.error('Failed to fetch directory content', error)
    } finally {
      loading.value = false
    }
  }

  return {
    loading,
    folders,
    files,
    breadcrumbs,
    activeFolderId,
    fetchDirectory,
  }
}
