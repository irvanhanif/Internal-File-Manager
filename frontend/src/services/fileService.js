import api from './api'

export default {
  getAll(params) {
    return api.get('/files', { params })
  },
  getById(id) {
    return api.get(`/files/${id}`)
  },
  upload(formData, config = {}) {
    return api.post('/files', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
      ...config
    })
  },
  update(id, formData) {
    return api.post(`/files/${id}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
  },
  delete(id) {
    return api.delete(`/files/${id}`)
  },
  download(id) {
    return api.get(`/files/${id}/download`, {
      responseType: 'blob',
    })
  },
}
