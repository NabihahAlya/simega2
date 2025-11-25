import { BASE_API_URL } from '@/config.js'
import { useLoading } from '@/services/useLoading.js'
import { useRouter } from 'vue-router'

const loading = useLoading()

async function apiFetch(endpoint, options = {}) {
  const router = useRouter()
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

  try {

    const response = await fetch(url, finalOptions)

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}))
      if (response.status === 500) {
        sessionStorage.setItem('flash_boolean_error', "true")
        console.error('Server error, redirecting to error page...')
        router.push('/error')
        return
      } else{
        throw {
          status: response.status,
          message: errorData.message || `HTTP error! status: ${response.status}`,
          body: errorData,
        }
      }
    }

    return response.json()
  } catch (error) {
    if (error instanceof TypeError) {
      console.error('Network error or server is down:', error.message)
      sessionStorage.setItem('flash_boolean_error', "true")
      window.location.href = '/error'
      router.push('/error')
      return
    }

    // Tangani error lainnya
    console.error('Error occurred:', error.message)
    throw error
  } finally {
    // loading.hide()
  }
}

export default apiFetch
