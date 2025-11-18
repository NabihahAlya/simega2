<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import FrameStall from './Kedai/FrameStall.vue'

import apiFetch from '@/services/api.js'
import { ref, onMounted } from 'vue'

const stallList = ref([])
const isLoading = ref(true)

async function fetchStalls() {
  const token = localStorage.getItem('token')

  if (!token) {
    console.error('Token tidak ditemukan. Silakan login ulang.')
    return
  }

  try {
    const data = await apiFetch('/api/stalls', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      },
    })

    stallList.value = data.data
    isLoading.value = false
  } catch (error) {
    console.error('Gagal mengambil data kedai:', error)
  }
}

onMounted(() => {
  fetchStalls()
})
</script>

<template>
  <main class="layout">
    <TitlePage>Kedai</TitlePage>
    <ButtonAddData />
    <div class="scrollable-content" v-if="!isLoading">
      <FrameStall
      v-for="(stall) in stallList"
      :dataStall="stall" />
    </div>

    <div v-else>Mengambil Data Kedai...</div>
  </main>
</template>
