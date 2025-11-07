const BASE_URL = import.meta.env.VITE_API_BASE_URL

async function apiFetch(endpoint, options = {}) {
  const url = `${BASE_URL}${endpoint}`

  const defaultHeaders = {
    'Content-Type': 'application/json',
    Accept: 'application/json',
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
