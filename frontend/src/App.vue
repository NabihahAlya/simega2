<script setup>
import { RouterView, useRoute } from 'vue-router'
import { watch, shallowRef, defineAsyncComponent, ref } from 'vue'
import Navbar from '@/components/Navbar.vue'
import Sidebar from '@/components/Sidebar.vue'

const route = useRoute()
const LoginBackground = defineAsyncComponent(() => import('@/components/Background.vue'))
const currentBackgroundComponent = shallowRef(null)
const backgroundComponentMap = {
  loginbg: LoginBackground,
}

const showNavbar = ref(false)
const isSidebarOpen = ref(false)

function toggleSidebar() {
  isSidebarOpen.value = !isSidebarOpen.value
}

function closeSidebar() {
  isSidebarOpen.value = false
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
  <Sidebar :isOpen="isSidebarOpen" />

  <main class="app-content" :class="{ 'content-pushed': isSidebarOpen }">
    <Navbar v-if="showNavbar" @toggle-sidebar="toggleSidebar" />

    <transition name="fade">
      <component :is="currentBackgroundComponent" />
    </transition>

    <router-view />
  </main>
</template>

<style scoped>
.app-content {
  position: relative;
  z-index: 1;
  width: 100%;
  min-height: 100vh;
  transition: transform 0.3s ease;
}

.app-content.content-pushed {
  transform: translateX(300px);
}
</style>

<style>
body {
  margin: 0;
  padding: 0;
  transition: background-color 0.3s ease;
}

body.bg-default {
  background-color: #f0f2f5;
}

body.bg-dashboard {
  background-color: #6a4abc;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.sidebar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4);
  z-index: 99;
}
</style>
