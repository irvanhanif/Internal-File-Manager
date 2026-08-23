import { ref } from 'vue'
import fileService from '@/services/fileService'

export function useUploadQueue(onSuccess) {
  const uploadQueue = ref([])

  const clearUploadQueue = () => {
    uploadQueue.value = uploadQueue.value.filter(up => up.status === 'uploading')
  }

  const performUpload = async (file, title, deptId, folderId) => {
    const uploadId = 'upload-' + Date.now()
    
    uploadQueue.value.push({
      id: uploadId,
      title: title || file.name,
      progress: 0,
      status: 'uploading',
    })

    const formData = new FormData()
    formData.append('title', title)
    formData.append('department_id', deptId)
    formData.append('folder_id', folderId || '')
    formData.append('file', file)

    try {
      await fileService.upload(formData, {
        onUploadProgress: (progressEvent) => {
          const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total)
          const uploadItem = uploadQueue.value.find(up => up.id === uploadId)
          if (uploadItem) {
            uploadItem.progress = percentCompleted
          }
        },
      })
      
      const uploadItem = uploadQueue.value.find(up => up.id === uploadId)
      if (uploadItem) {
        uploadItem.status = 'success'
        uploadItem.progress = 100
      }
      if (onSuccess) {
        onSuccess()
      }
    } catch (err) {
      console.error('Upload failed', err)
      const uploadItem = uploadQueue.value.find(up => up.id === uploadId)
      if (uploadItem) {
        uploadItem.status = 'failed'
      }
    } finally {
      setTimeout(() => {
        uploadQueue.value = uploadQueue.value.filter(up => up.id !== uploadId)
      }, 4000)
    }
  }

  return {
    uploadQueue,
    performUpload,
    clearUploadQueue,
  }
}
