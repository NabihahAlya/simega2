<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import Search from '@/components/Search.vue'
import List from '@/components/EmployeeList.vue'
import AddEmployeeForm from '@/components/AddEmployee.vue'
import { ref, onMounted } from 'vue'

const pegawaiList = ref([])
const isLoading = ref(true)
const isModalOpen = ref(false)
async function fetchPegawai() {
  const token = localStorage.getItem('token')

  if (!token) {
    console.error('Token tidak ditemukan. Silakan login ulang.')
    return
  }

  try {
    const response = await fetch('http://localhost:8000/api/pegawai', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
    })

    if (!response.ok) {
      const errorData = await response.json()
      console.error('Gagal mengambil data, server merespon:', errorData)
      throw new Error(`HTTP error! status: ${response.status}`)
    }

    const data = await response.json()
    pegawaiList.value = data.data
    isLoading.value = false
  } catch (error) {
    console.error('Gagal mengambil data pegawai:', error)
  }
}

function openModal() {
  isModalOpen.value = true
}

function closeModal() {
  isModalOpen.value = false
}

onMounted(() => {
  fetchPegawai()
})
</script>

<template>
  <main class="layout">
    <TitlePage>Pegawai</TitlePage>
    <ButtonAddData @click="openModal" />
    <Search />
    <div class="scrollable-content">
      <List :pegawaiList="pegawaiList" :isLoading="isLoading" />
    </div>

    <AddEmployeeForm v-if="isModalOpen" @close="closeModal" />
  </main>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,800;1,400&display=swap');

.page-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
  padding-left: 20px;
  padding-right: 20px;
  box-sizing: border-box;
}

.header {
  margin-bottom: 20px;
}

.header h1 {
  font-family: 'Poppins', sans-serif;
  font-size: 24px;
  font-weight: 800;
  color: #333;
}

.pegawai-card {
  display: flex;
  align-items: center;
  width: 100%;
  padding: 8px 10px;
  border-radius: 15px;
  background: #ebe0ff;
  font-family: 'Poppins', sans-serif;
  box-sizing: border-box;
  transition: all 0.2s ease;
}

.avatar {
  width: 37px;
  height: 37px;
  border-radius: 50%;
  margin-right: 12px;
  flex-shrink: 0;
  object-fit: cover;
  background-color: #fff;
}

.info {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-width: 0;
}

.nama {
  font-weight: 400;
  font-size: 11px;
  color: #000;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: all 0.2s ease;
}

.id {
  font-weight: 800;
  font-size: 12px;
  color: #7352ad;
  transition: all 0.2s ease;
}

.status {
  font-weight: 400;
  font-size: 11px;
  font-style: italic;
  color: #000;
  flex-shrink: 0;
  margin-left: 10px;
  transition: all 0.2s ease;
}

.pegawai-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  width: 100%;
  max-width: 600px;
}

@media (min-width: 768px) {
  .pegawai-list {
    max-width: 90%;
    gap: 16px;
  }

  .scrollable-content {
    max-width: 88vw;
  }

  .pegawai-card {
    padding: 12px 16px;
  }
  .avatar {
    width: 45px;
    height: 45px;
  }
  .nama {
    font-size: 14px;
  }
  .id {
    font-size: 13px;
  }
  .status {
    font-size: 13px;
  }
}

@media (min-width: 1024px) {
  .pegawai-list {
    max-width: 90%;
  }

  .avatar {
    width: 50px;
    height: 50px;
  }
  .nama {
    font-size: 16px;
  }
  .id {
    font-size: 14px;
  }

  .scrollable-content {
    max-width: 98vw;
  }
}
</style>
