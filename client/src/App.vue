<script setup>
import { computed, onMounted, watch, shallowRef, defineAsyncComponent, ref } from 'vue'
import { RouterView, useRoute, useRouter } from 'vue-router'
import Navbar from '@/components/Navbar.vue'
import Sidebar from '@/components/Sidebar.vue'
import Logout from '@/components/Logout.vue'
import { useAuthStore } from '@/stores/auth'
import LoadingFullPage from '@/components/LoadingFullPage.vue';
import apiFetch from '@/services/api.js'
import { useLoading } from './services/useLoading'

const authStore = useAuthStore()
const loading = useLoading()
loading.show()
const route = useRoute()
const router = useRouter()
const user = ref(null)
const showNavbar = ref(false)
const isSidebarOpen = ref(false)
const Logoutvalue = ref(false)
const LoginBackground = defineAsyncComponent(() => import('@/components/Background.vue'))
const currentBackgroundComponent = shallowRef(null)
const backgroundComponentMap = {
  loginbg: LoginBackground,
}
const tampilkanSidebar = computed(() => {
  return route.meta?.showNavbar
})
function toggleSidebar() {
  isSidebarOpen.value = !isSidebarOpen.value
}
function closeSidebar() {
  isSidebarOpen.value = false
}
function closeLogout() {
  Logoutvalue.value = false
}
function toggleLogout() {
  Logoutvalue.value = !Logoutvalue.value
}

watch(
  () => route.meta,
  (newMeta) => {
    const meta = newMeta || {}
    document.body.className = document.body.className.replace(/bg-[a-z-]+/g, '')

    if (meta.backgroundComponent) {
      currentBackgroundComponent.value = backgroundComponentMap[meta.backgroundComponent]
      document.body.classList.add('bg-default')
    } else if (meta.bodyClass) {
      document.body.classList.add(meta.bodyClass)
      currentBackgroundComponent.value = null
    } else {
      document.body.classList.add('bg-default')
      currentBackgroundComponent.value = null
    }

    showNavbar.value = meta.showNavbar === true
  },
  { immediate: true, deep: true },
)

const logout = async () => {
  const token = localStorage.getItem('token')
  loading.show()
  try {
    await apiFetch('/api/logout', {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })
  } catch (error) {
    console.error('API logout gagal:', error)
  } finally {
    localStorage.removeItem('token')
    router.replace('/')
    Logoutvalue.value = false
  }
}

// onMounted(() => {
//   authStore.fetchUser()
// })

// async function fetchUser() {
//   const token = localStorage.getItem('token')

//   if (!token) {
//     return
//   }

//   try {
//     const data = await apiFetch('/api/user', {
//       method: 'GET',
//       headers: {
//         Authorization: `Bearer ${token}`,
//         Accept: 'application/json'
//       },
//     })

//     user.value = data.data
//     console.log(data.data)
//     // isLoading.value = false
//   } catch (error) {
//     console.error('Gagal mengambil data user:', error)
//   }
// }

// onMounted(() => {
//   fetchUser()
// })
</script>

<template>
  <div v-if="isSidebarOpen" class="sidebar-overlay" @click="closeSidebar"></div>
  <Sidebar
    :dataUser="user || {}"
    :isOpen="isSidebarOpen"
    v-if="tampilkanSidebar"
    @close="closeSidebar"
  />
  <Logout :show="Logoutvalue" @close="closeLogout" @confirm-logout="logout" />
  <LoadingFullPage
        :is-visible="loading.isLoading.value"
        :message="loading.message.value"
      />

  <div class="main-container" :class="{ 'content-pushed': isSidebarOpen }">
    <Navbar v-if="showNavbar" @toggle-sidebar="toggleSidebar" @toggle-logout="toggleLogout" />
    <main class="app-content">
      <transition name="fade">
        <component :is="currentBackgroundComponent" />
      </transition>

      <router-view />
    </main>
  </div>
</template>

<style scoped>
.main-container {
  transition: transform 0.3s ease;
}

.main-container.content-pushed {
  transform: translateX(300px);
}

.app-content {
  position: relative;
  width: 100%;
}

@media (min-width: 768px) {
  .main-container.content-pushed {
    transform: translateX(210px);
  }
}
</style>
