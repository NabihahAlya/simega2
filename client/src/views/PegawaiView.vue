<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import Search from '@/components/Search.vue'
import List from '@/components/EmployeeList.vue'
import AddEmployeeForm from '@/components/AddEmployee.vue'
import apiFetch from '@/services/api.js'
import { ref, onMounted, computed } from 'vue'
import Toast from '@/components/utilities/Toast.vue'
import { BASE_URL } from '@/config'
import { useLoading } from '@/services/useLoading';

const loading = useLoading()
loading.hide()
const pegawaiList = ref([])
const isLoading = ref(true)
const isLoadingAdd = ref(false)
const isModalOpen = ref(false)
const keyword = ref('')
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

const triggerToast = (msg, type = 'success') => {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
}

const filteredPegawai = computed(() => {
  if (!keyword.value) {
    return pegawaiList.value
  }

  return pegawaiList.value.filter((item) => {
    const namaPegawai = item.user?.name || item.name || ''
    return namaPegawai.toLowerCase().includes(keyword.value.toLowerCase())
  })
})

async function fetchPegawai() {
  const token = localStorage.getItem('token')
  if (!token) {
    console.error('Token tidak ditemukan. Silakan login ulang.')
    return
  }
  try {
    const data = await apiFetch('/api/pegawai', {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
    })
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

const handleSimpan = async (formData) => {
  const token = localStorage.getItem('token')
  let response
  try {
    console.log(formData.get('role'))
    if (formData.get('role') == 'employee'){
      response = await fetch(`${BASE_URL}/api/add`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        },
        body: formData,
      })
    } else {
      response = await fetch(`${BASE_URL}/api/add-user`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json',
        },
        body: formData,
      })
    }

    const result = await response.json()
    if (!response.ok) {
      console.log("Error dari backend:", result)
      throw result
    }
    console.log('Sukses Simpan:', result)
    triggerToast('Berhasil menyimpan data pegawai!', 'success')
    isModalOpen.value = false
    if (typeof fetchPegawai === 'function') {
        fetchPegawai()
    }
  } catch (error) {
    console.error('Gagal Simpan:', error)
    let pesanError = 'Gagal menyimpan data.'
    if (error.errors) {
        const firstKey = Object.keys(error.errors)[0]
        pesanError = error.errors[firstKey][0]
    } else if (error.message) {
        pesanError = error.message
    }
    triggerToast(pesanError, 'error')
  }
}

</script>

<template>
  <main class="layout">
    <TitlePage>Pegawai</TitlePage>
    <ButtonAddData @click="openModal(null)" />
    <Search v-model="keyword" />
    <div class="scrollable-content">
      <List :pegawaiList="filteredPegawai" :isLoading="isLoading" />

      <div v-if="!isLoading && filteredPegawai.length === 0" class="empty-state">
        <div class="empty-content">
          <span style="font-size: 40px">🤔</span>
          <p>
            Yah, data "<strong>{{ keyword }}</strong
            >" tidak ditemukan.
          </p>
        </div>
      </div>
    </div>
    <AddEmployeeForm :loading="isLoadingAdd" v-if="isModalOpen" @close="closeModal" @submit-data="handleSimpan" />
  </main>
  <Toast v-if="showToast" :message="toastMessage" :type="toastType" @close="showToast = false" />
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

.empty-state {
  display: flex;
  justify-content: center;
  align-items: center;
  padding-top: 50px;
  width: 100%;
}

.empty-content {
  text-align: center;
  font-family: 'Poppins', sans-serif;
  color: #000;
  opacity: 0.6;
}

.empty-content p {
  margin-top: 10px;
  font-size: 14px;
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
