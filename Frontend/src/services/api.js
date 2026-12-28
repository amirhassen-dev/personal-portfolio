import axios from 'axios'

const apiClient = axios.create({
  baseURL: '/api/v1',
  withCredentials: true,
  withXSRFToken: true,
  xsrfCookieName: 'XSRF-TOKEN',
  xsrfHeaderName: 'X-XSRF-TOKEN',
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
  timeout: 15000,
})

// Session expiration / unauthorized handler (no auth secrets stored in localStorage)
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status
    const url = error.config?.url || ''

    // Skip firing global expired event during initial passive session check or login attempt
    const isAuthProbe = url.includes('/auth/user') || url.includes('/auth/login')
    if (status === 401 && !isAuthProbe) {
      window.dispatchEvent(new CustomEvent('auth:unauthorized'))
    }

    return Promise.reject(error)
  }
)

export const ensureCsrfCookie = async () => {
  await axios.get('/sanctum/csrf-cookie', {
    withCredentials: true,
    headers: {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
    },
  })
}

export const api = {
  // Public Endpoints
  getProfile() {
    return apiClient.get('/profile')
  },
  getProjects(params = {}) {
    return apiClient.get('/projects', { params })
  },
  getProject(slug) {
    return apiClient.get(`/projects/${slug}`)
  },
  getSkills() {
    return apiClient.get('/skills')
  },
  getArticles() {
    return apiClient.get('/articles')
  },
  getTestimonials() {
    return apiClient.get('/testimonials')
  },
  sendContact(payload) {
    return apiClient.post('/contact', payload)
  },
  sendContactOtp(payload) {
    return apiClient.post('/contact/send-otp', payload)
  },
  verifyContactOtp(payload) {
    return apiClient.post('/contact/verify-otp', payload)
  },
  getDownloadCvUrl() {
    return '/api/v1/download-cv'
  },

  // Unified Role-Aware Authentication Endpoints
  async login(credentials) {
    await ensureCsrfCookie()
    return apiClient.post('/auth/login', credentials)
  },
  async logout() {
    await ensureCsrfCookie()
    return apiClient.post('/auth/logout')
  },
  getCurrentUser() {
    return apiClient.get('/auth/user')
  },
  async forgotPassword(email) {
    await ensureCsrfCookie()
    return apiClient.post('/auth/forgot-password', { email })
  },
  async resetPassword(payload) {
    await ensureCsrfCookie()
    return apiClient.post('/auth/reset-password', payload)
  },
  changePassword(data) {
    return apiClient.post('/auth/change-password', data)
  },

  // Authenticated Client Portal Endpoints (strictly scoped server-side)
  getClientDashboard() {
    return apiClient.get('/client/dashboard')
  },
  getClientProjects() {
    return apiClient.get('/client/projects')
  },
  getClientProject(projectId) {
    return apiClient.get(`/client/projects/${projectId}`)
  },
  postClientProjectUpdate(projectId, body) {
    return apiClient.post(`/client/projects/${projectId}/updates`, { body })
  },
  downloadClientDocument(documentId) {
    return apiClient.get(`/client/documents/${documentId}/download`, {
      responseType: 'blob',
    })
  },
  getClientInquiries() {
    return apiClient.get('/client/inquiries')
  },
  getClientInquiry(id) {
    return apiClient.get(`/client/inquiries/${id}`)
  },
  updateClientInquiry(id, data) {
    return apiClient.put(`/client/inquiries/${id}`, data)
  },
  replyClientInquiry(id, data) {
    return apiClient.post(`/client/inquiries/${id}/reply`, data)
  },

  // Admin: Projects & Delivery Management
  createProject(data) {
    return apiClient.post('/admin/projects', data)
  },
  updateProject(id, data) {
    return apiClient.put(`/admin/projects/${id}`, data)
  },
  deleteProject(id) {
    return apiClient.delete(`/admin/projects/${id}`)
  },
  getAdminProjectDetails(projectId) {
    return apiClient.get(`/admin/projects/${projectId}/details`)
  },
  createMilestone(projectId, data) {
    return apiClient.post(`/admin/projects/${projectId}/milestones`, data)
  },
  updateMilestone(id, data) {
    return apiClient.put(`/admin/milestones/${id}`, data)
  },
  deleteMilestone(id) {
    return apiClient.delete(`/admin/milestones/${id}`)
  },
  uploadProjectDocument(projectId, formData) {
    return apiClient.post(`/admin/projects/${projectId}/documents`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
  },
  downloadAdminDocument(id) {
    return apiClient.get(`/admin/documents/${id}/download`, {
      responseType: 'blob',
    })
  },
  deleteProjectDocument(id) {
    return apiClient.delete(`/admin/documents/${id}`)
  },
  postAdminProjectUpdate(projectId, data) {
    return apiClient.post(`/admin/projects/${projectId}/updates`, data)
  },

  // Admin: Skills
  createSkill(data) {
    return apiClient.post('/admin/skills', data)
  },
  updateSkill(id, data) {
    return apiClient.put(`/admin/skills/${id}`, data)
  },
  deleteSkill(id) {
    return apiClient.delete(`/admin/skills/${id}`)
  },

  // Admin: Experiences & Education
  createExperience(data) {
    return apiClient.post('/admin/experiences', data)
  },
  updateExperience(id, data) {
    return apiClient.put(`/admin/experiences/${id}`, data)
  },
  deleteExperience(id) {
    return apiClient.delete(`/admin/experiences/${id}`)
  },

  // Admin: Articles
  getAdminArticles() {
    return apiClient.get('/admin/articles')
  },
  createArticle(data) {
    return apiClient.post('/admin/articles', data)
  },
  updateArticle(id, data) {
    return apiClient.put(`/admin/articles/${id}`, data)
  },
  deleteArticle(id) {
    return apiClient.delete(`/admin/articles/${id}`)
  },

  // Admin: Testimonials
  getAdminTestimonials() {
    return apiClient.get('/admin/testimonials')
  },
  createTestimonial(data) {
    return apiClient.post('/admin/testimonials', data)
  },
  updateTestimonial(id, data) {
    return apiClient.put(`/admin/testimonials/${id}`, data)
  },
  deleteTestimonial(id) {
    return apiClient.delete(`/admin/testimonials/${id}`)
  },

  // Admin: Clients, Project Assignments & Permissions
  getClients() {
    return apiClient.get('/admin/clients')
  },
  createClient(data) {
    return apiClient.post('/admin/clients', data)
  },
  updateClient(id, data) {
    return apiClient.put(`/admin/clients/${id}`, data)
  },
  deleteClient(id) {
    return apiClient.delete(`/admin/clients/${id}`)
  },
  assignProjectToClient(clientId, data) {
    return apiClient.post(`/admin/clients/${clientId}/projects`, data)
  },
  updateClientProjectAssignment(clientId, projectId, data) {
    return apiClient.put(`/admin/clients/${clientId}/projects/${projectId}`, data)
  },
  unassignProjectFromClient(clientId, projectId) {
    return apiClient.delete(`/admin/clients/${clientId}/projects/${projectId}`)
  },
  getRolesAndPermissions() {
    return apiClient.get('/admin/roles')
  },
  updateRolePermissions(roleId, permissionIds) {
    return apiClient.put(`/admin/roles/${roleId}/permissions`, { permission_ids: permissionIds })
  },

  // Admin: Messages & Communication
  getMessages() {
    return apiClient.get('/admin/messages')
  },
  getAdminMessage(id) {
    return apiClient.get(`/admin/messages/${id}`)
  },
  replyAdminMessage(id, data) {
    return apiClient.post(`/admin/messages/${id}/reply`, data)
  },
  updateAdminMessageStatus(id, data) {
    return apiClient.put(`/admin/messages/${id}/status`, data)
  },
  markMessageRead(id) {
    return apiClient.put(`/admin/messages/${id}/read`)
  },
  linkMessageToClient(id, userId) {
    return apiClient.post(`/admin/messages/${id}/link-client`, { user_id: userId })
  },
  deleteMessage(id) {
    return apiClient.delete(`/admin/messages/${id}`)
  },

  // Admin: Profile Settings & Uploads
  updateProfile(data) {
    return apiClient.put('/admin/profile', data)
  },
  uploadFile(file, folder = 'general') {
    const formData = new FormData()
    formData.append('file', file)
    formData.append('folder', folder)
    return apiClient.post('/admin/upload', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
  },

  // Visitor Analytics & Admin Overview
  recordVisit(pageUrl = '/') {
    return apiClient.post('/analytics/visit', { page_url: pageUrl })
  },
  getAnalytics() {
    return apiClient.get('/admin/analytics')
  },
}

export default apiClient
