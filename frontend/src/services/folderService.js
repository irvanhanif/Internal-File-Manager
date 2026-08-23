import api from './api'

export default {
  getRootFolders(params) {
    return api.get('/folders', { params })
  },
  getById(id) {
    return api.get(`/folders/${id}`)
  },
  create(data) {
    return api.post('/folders', data)
  },
  delete(id) {
    return api.delete(`/folders/${id}`)
  },
}
