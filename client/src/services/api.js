import { BASE_API_URL } from '@/config.js'

async function apiFetch(endpoint, options = {}) {
  const url = `${BASE_API_URL}${endpoint}`

  const defaultHeaders = {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  }

  const token = localStorage.getItem('token')
  if (token) {
    defaultHeaders['Authorization'] = `Bearer ${token}`
  }

  const finalOptions = {
    ...options,
    headers: {
      ...defaultHeaders,
      ...options.headers,
    },
  }
  const response = await fetch(url, finalOptions)

  if (!response.ok) {
    const errorData = await response.json().catch(() => ({}))
    throw new Error(errorData.message || `HTTP error! status: ${response.status}`)
  }

  return response.json()
}

export default apiFetch
