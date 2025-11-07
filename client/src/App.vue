<script setup>
import { computed } from 'vue'
import { RouterView, useRoute } from 'vue-router'
import { watch, shallowRef, defineAsyncComponent, ref } from 'vue'
import Navbar from '@/components/Navbar.vue'
import Sidebar from '@/components/Sidebar.vue'
import Logout from '@/components/Logout.vue'

const route = useRoute()
const showNavbar = ref(false)
const showLogout = ref(false)
const isSidebarOpen = ref(false)
const Logoutvalue = ref(false)
const LoginBackground = defineAsyncComponent(() => import('@/components/Background.vue'))
const currentBackgroundComponent = shallowRef(null)
const backgroundComponentMap = {
  loginbg: LoginBackground,
}
const tampilkanSidebar = computed(() => {
  return route.meta.showNavbar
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
function tampilkanlogout() {
  Logoutvalue.value = true
}

function handleActualLogout() {
  closeLogout()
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
</script>

<template>
  <div v-if="isSidebarOpen" class="sidebar-overlay" @click="closeSidebar"></div>
  <Sidebar :isOpen="isSidebarOpen" v-if="tampilkanSidebar" />
  <Logout :show="Logoutvalue" @close="closeLogout" @confirm-logout="handleActualLogout" />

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
  z-index: -1;
  width: 100%;
  min-height: 100vh;
}
</style>
