<script setup>
import { BASE_URL } from '@/config'
import { reactive, ref, watch, computed, onMounted } from 'vue'
import TitlePage from '@/components/utilities/TitlePage.vue'
import { useLoading } from '@/services/useLoading'
import dayjs from 'dayjs'
import isoweek from 'dayjs/plugin/isoWeek'
import Toast from '@/components/utilities/Toast.vue'
import Button from '@/components/Buttonlogin.vue'
import ScheduleCardMobile from '@/components/ScheduleDraft.vue'
import List from '@/components/EmployeeList.vue'
import apiFetch from '@/services/api.js'
import Search from '@/components/Search.vue'
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')
const employeeToReplace = ref(null)
const shiftDetailsToReplace = reactive({ date: null, timeSlotId: null })
const isSwapping = ref(false)
const isPublished = ref(false)
const isDraft = ref(false)
const isPublishing = ref(false)
const pegawaiList = ref([])
const isLoading = ref(true)
const loading = useLoading()
loading.hide()
const keyword = ref('')
const isScheduleChecked = ref(false)
const isScheduleExists = ref(false)
const weeklyScheduleData = ref([])
dayjs.extend(isoweek)
const stallList = ref([])
const selectedStallId = ref(null)
const selectedDate = ref(dayjs().format('YYYY-MM-DD'))
const schedulePeriod = reactive({
  stall_id: null,
  year: dayjs().isoWeekYear(),
  week_number: dayjs().isoWeek(),
})
const isGenerating = ref(false)
const isSidebarOpen = ref(true)
const isModalOpen = ref(false)
const modalUser = ref(null)
const modalTimeSlot = ref(null)
const LARAVEL_BASE_URL = 'http://localhost:8000'
const BASE_STORAGE_PATH = '/storage/pegawai/'
const DEFAULT_AVATAR_FILE = 'default.svg'
const DEFAULT_AVATAR_URL = computed(
  () => LARAVEL_BASE_URL + BASE_STORAGE_PATH + DEFAULT_AVATAR_FILE,
)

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

const fetchStallsForDropdown = async () => {
  try {
    const token = localStorage.getItem('token')
    const response = await fetch(`${BASE_URL}/api/stalls`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    if (!response.ok) throw new Error('Gagal fetch data stalls')
    const result = await response.json()
    stallList.value = result.data
    calculateWeek(selectedDate.value)
  } catch (error) {
    console.error('Error fetching stall data:', error)
  }
}

const fetchScheduleData = async () => {
  if (!schedulePeriod.stall_id) return
  const token = localStorage.getItem('token')
  const params = new URLSearchParams({
    stall_id: schedulePeriod.stall_id,
    year: schedulePeriod.year,
    week_number: schedulePeriod.week_number,
  }).toString()

  const apiUrl = `${BASE_URL}/api/schedule/show?${params}`

  try {
    const response = await fetch(apiUrl, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
    })

    if (!response.ok) {
      const errorText = await response.text()
      console.error('API Error Response:', errorText)
      throw new Error(`Gagal mengambil data jadwal: Status ${response.status}`)
    }

    const result = await response.json()
    let fetchedScheduleData = result.data || []
    const mergedScheduleData = fetchedScheduleData.map((daySchedule) => {
      return {
        ...daySchedule,
        slots: daySchedule.slots.map((slot) => ({
          ...slot,
          users: slot.users.map((user) => {
            const finalAvatarPath = user.avatar_path || DEFAULT_AVATAR_URL.value

            return {
              ...user,
              avatar_path: finalAvatarPath,
            }
          }),
        })),
      }
    })
    weeklyScheduleData.value = mergedScheduleData
    if (weeklyScheduleData.value.length === 0) {
      triggerToast('Jadwal terbit, tetapi detail shift-nya kosong dari server.', 'warning')
    }
  } catch (error) {
    console.error('Error saat fetch detail jadwal:', error.message)
    triggerToast(`Gagal mengambil detail Jadwal. Cek konsol untuk detail error.`, 'error')
    weeklyScheduleData.value = []
  }
}

const handleUserClickFromChild = (payload) => {
  const user = payload.user
  const timeSlot = payload.timeSlot
  employeeToReplace.value = payload.user
  shiftDetailsToReplace.date = payload.shiftDate
  shiftDetailsToReplace.timeSlotId = payload.timeSlotId
  const avatarUrl = user.avatar_path ? user.avatar_path : DEFAULT_AVATAR_URL.value
  modalUser.value = {
    ...user,
    avatar_url: avatarUrl,
  }
  modalTimeSlot.value = timeSlot
  openModal()
}

const calculateWeek = (dateString) => {
  if (!dateString) return
  const date = dayjs(dateString)
  schedulePeriod.year = date.isoWeekYear()
  schedulePeriod.week_number = date.isoWeek()
}

const checkJadwal = async () => {
  weeklyScheduleData.value = []
  isPublished.value = false
  isDraft.value = false
  isScheduleExists.value = false
  schedulePeriod.stall_id = selectedStallId.value
  if (!schedulePeriod.stall_id) {
    triggerToast('Mohon pilih Kedai terlebih dahulu.', 'error')
    return
  }
  const apiUrl = `${BASE_URL}/api/schedule/check`
  const token = localStorage.getItem('token')
  try {
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(schedulePeriod),
    })

    if (!response.ok) {
      const errorResult = await response.json()
      throw new Error(errorResult.message || `Gagal: Status ${response.status}`)
    }

    const result = await response.json()
    isScheduleChecked.value = true
    isScheduleExists.value = result.exists
    isPublished.value = result.is_published || false
    isDraft.value = result.is_draft || false
    if (result.exists) {
      await fetchScheduleData()
    } else {
      triggerToast('Jadwal belum ada.', 'error')
    }
  } catch (error) {
    console.error('Error saat cek jadwal:', error.message)
    triggerToast('Gagal Cek Jadwal.', 'error')
    isScheduleChecked.value = false
  }
}

const triggerToast = (msg, type = 'success') => {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
}

onMounted(() => {
  fetchStallsForDropdown()
})

watch([selectedDate, selectedStallId], () => {
  calculateWeek(selectedDate.value)
})

const confirmationText = computed(() => {
  if (!schedulePeriod.stall_id) return 'Mohon lengkapi filter.'
  return `Mencari Jadwal: Minggu ke-${schedulePeriod.week_number} Tahun ${schedulePeriod.year}.`
})

const handleGenerateSchedule = async () => {
  if (!confirm(`Yakin ingin membuat jadwal untuk periode ${confirmationText.value}?`)) {
    return
  }
  isGenerating.value = true
  const apiUrl = `${BASE_URL}/api/schedule/generate`
  try {
    const token = localStorage.getItem('token')
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(schedulePeriod),
    })
    if (!response.ok) {
      const errorResult = await response.json()
      throw new Error(errorResult.message || `Gagal: Status ${response.status}`)
    }
    const result = await response.json()
    triggerToast(result.message || 'Jadwal berhasil dibuat!', 'success')
    await checkJadwal()
  } catch (error) {
    console.error('Error saat generate jadwal:', error.message)
    triggerToast(`Gagal membuat jadwal: ${error.message}`, 'error')
  } finally {
    isGenerating.value = false
  }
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

const handlePublishSchedule = async () => {
  const confirmationText = `Minggu ke-${schedulePeriod.week_number} Tahun ${schedulePeriod.year}`
  if (
    !confirm(
      `Yakin ingin Menerbitkan jadwal untuk periode ${confirmationText}? Jadwal ini akan menjadi final.`,
    )
  ) {
    return
  }
  const apiUrl = `${BASE_URL}/api/schedule/publish`
  isPublishing.value = true
  try {
    const token = localStorage.getItem('token')
    if (!token) {
      triggerToast('Otentikasi Gagal. Silakan login ulang.', 'error')
      return
    }
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(schedulePeriod),
    })
    const result = await response.json()
    if (!response.ok) {
      const errorMessage = result.message || `Gagal menerbitkan jadwal: Status ${response.status}`
      throw new Error(errorMessage)
    }
    triggerToast(result.message || 'Jadwal berhasil Diterbitkan!', 'success')
    await checkJadwal()
  } catch (error) {
    console.error('Error saat menerbitkan jadwal:', error.message)
    triggerToast(`Gagal menerbitkan jadwal: ${error.message}`, 'error')
  } finally {
    isPublishing.value = false
  }
}

const handleEmployeeSelected = async (newEmployee) => {
  if (
    !employeeToReplace.value ||
    !shiftDetailsToReplace.date ||
    !shiftDetailsToReplace.timeSlotId
  ) {
    triggerToast('Gagal: Detail shift lama tidak lengkap.', 'error')
    closeModal()
    return
  }
  const oldEmployee = employeeToReplace.value
  const { date, timeSlotId } = shiftDetailsToReplace
  if (oldEmployee.id === newEmployee.user_id) {
    triggerToast('Pegawai yang dipilih sama dengan pegawai lama.', 'warning')
    closeModal()
    return
  }
  isSwapping.value = true
  closeModal()
  const apiUrl = `${BASE_URL}/api/schedule/swap`
  try {
    const token = localStorage.getItem('token')
    const swapPayload = {
      stall_id: schedulePeriod.stall_id,
      date: date,
      shift_id: timeSlotId,
      old_employee_id: oldEmployee.id,
      new_employee_id: newEmployee.user_id,
    }
    const response = await fetch(apiUrl, {
      method: 'POST',
      headers: { Authorization: `Bearer ${token}`, 'Content-Type': 'application/json' },
      body: JSON.stringify(swapPayload),
    })
    if (!response.ok) {
      const errorResult = await response.json()
      throw new Error(errorResult.message || `Gagal melakukan swap: Status ${response.status}`)
    }
    triggerToast(
      `Berhasil menukar ${oldEmployee.name} dengan ${newEmployee.user.name || newEmployee.name}.`,
      'success',
    )
    await checkJadwal()
  } catch (error) {
    triggerToast(`Swap gagal: ${error.message}`, 'error')
  } finally {
    isSwapping.value = false
    employeeToReplace.value = null
  }
}
</script>

<template>
  <div class="modal-overlay" v-if="isModalOpen" @click.self="closeModal">
    <div class="card">
      <Search v-model="keyword" />
      <List
        :pegawaiList="filteredPegawai"
        :isLoading="isLoading"
        isSelectionMode
        @employee-selected="handleEmployeeSelected"
      />
    </div>
  </div>
  <main class="layout">
    <TitlePage>Jadwal</TitlePage>
    <div class="scrollable-content">
      <div class="add-data-card" :class="{ 'sidebar-active': isSidebarOpen }">
        <form class="form-content" @submit.prevent="checkJadwal">
          <div class="filter-row">
            <div class="form-group filter-input-col">
              <label for="stall-select">Pilih Kedai</label>
              <div class="select-wrapper">
                <select
                  v-model="selectedStallId"
                  class="text-input select-input"
                  id="stall-select"
                  name="stall_id"
                  required
                >
                  <option :value="null" disabled>Pilih Kedai...</option>
                  <option v-for="stall in stallList" :key="stall.id" :value="stall.id">
                    {{ stall.name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="form-group filter-input-col">
              <label for="date-input">Pilih Tanggal</label>
              <input
                type="date"
                class="text-input"
                required
                id="date-input"
                name="date"
                v-model="selectedDate"
              />
            </div>

            <div class="form-group search-button-col">
              <label>&nbsp;</label>
              <button type="submit" class="save-btn cari-btn-style">Cari</button>
            </div>
          </div>

          <p class="confirmation-text">{{ confirmationText }}</p>
        </form>
      </div>

      <div v-if="isScheduleChecked" class="mt-4">
        <div v-if="isScheduleExists" class="schedule-output-section">
          <div class="card-list-container">
            <ScheduleCardMobile
              v-for="scheduleDay in weeklyScheduleData"
              :key="scheduleDay.date"
              :shiftDate="scheduleDay.date"
              :scheduleData="scheduleDay.slots"
              :isDraft="isDraft"
              @user-clicked="handleUserClickFromChild"
            />
          </div>
          <p v-if="weeklyScheduleData.length === 0" class="no-data-message"></p>
        </div>

        <div v-else class="but">
          <Button @click="handleGenerateSchedule" :disabled="isGenerating">
            {{ isGenerating ? 'Membuat Jadwal...' : 'Buat Jadwal' }}
          </Button>
        </div>
      </div>
      <div class="tombol" v-if="isDraft && !isPublished">
        <Button
          @click="handleGenerateSchedule"
          :disabled="isGenerating || isPublishing"
          class="mr-3"
        >
          {{ isGenerating ? 'Mengubah Draft...' : 'Ubah Jadwal' }}
        </Button>

        <Button
          @click="handlePublishSchedule"
          :disabled="isPublishing || isGenerating"
          class="save-btn publish-btn"
        >
          {{ isPublishing ? 'Menerbitkan...' : 'Simpan Jadwal' }}
        </Button>
      </div>
    </div>
    <Toast v-if="showToast" :message="toastMessage" :type="toastType" @close="showToast = false" />
  </main>
</template>

<style scoped>
.card {
  gap: 1em;
  scrollbar-width: none;
}
.scrollable-content::-webkit-scrollbar {
  display: none;
}
.tombol {
  display: flex;
  flex-direction: grid;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  justify-content: center;
  margin: 0;
  gap: 2em;
}
.modal-overlay {
  backdrop-filter: blur(10px);
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100svh;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  padding: 20px;
  box-sizing: border-box;
}
.card {
  animation: scaleUp 0.2s ease-out;
  width: 90%;
  max-width: var(--maxwidth, 455px);
  height: auto;
  max-height: 90vh;
  background-color: #7152ad;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  display: flex;
  flex-direction: column;
  overflow-y: scroll;
}
.mt-4 {
  width: 100%;
  box-sizing: border-box;
}
.but {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 50vh;
}

.no-data-message {
  text-align: center;
  color: #888;
  font-style: italic;
  margin-top: 20px;
}

/* --- Style Lainnya Dipertahankan --- */
.filter-row {
  display: flex;
  gap: 15px;
  width: 100%;
  align-items: flex-end;
}

.filter-row .filter-input-col {
  flex: 1;
}

.filter-row .search-button-col {
  flex-shrink: 0;
}

.add-data-card {
  width: 87%;
  background-color: #ebe0ff;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 10px;
  padding-left: 15px;
  font-family: 'Poppins', sans-serif;
  margin: auto;
}

@media (min-width: 768px) {
  .add-data-card {
    width: 50%;
  }
  .add-data-card.sidebar-active {
    transform: translateX(-45px);
  }

  .tombol {
    transform: translateX(-65px);
  }

  .but {
    transform: translateX(-45px);
  }
}

.form-content {
  display: flex;
  flex-direction: column;
  gap: 15px;
  overflow-y: auto;
}

.form-group label {
  line-height: 1.2;
}

.text-input,
.select-input {
  width: 100%;
  background-color: #fff;
  border: none;
  border-radius: 5px;
  padding: 10px;
  font-size: 14px;
  box-sizing: border-box;
}

.cari-btn-style {
  height: 44px;
  padding: 10px 20px;
  margin: 0;
  border: none;
  border-radius: 5px;
  color: #fff;
  background-color: #b39bdf;
  cursor: pointer;
  font-size: 14px;
  font-weight: 600;
}

.cari-btn-style:hover {
  background-color: #393266;
}

.confirmation-text {
  font-size: 12px;
  color: #7152ad;
  font-style: italic;
  margin-top: -10px;
}

.card-list-container {
  display: flex;
  flex-direction: column;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  justify-content: center;
  margin: 0;
}

@media (min-width: 767px) {
  .but,
  .schedule-output-section {
    transform: translateX(-45px);
  }
  .scrollable-content {
    overflow-x: hidden;
    box-sizing: border-box;
  }

  .card-list-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin: 0;
    padding: 20px 30px;
    width: 100%;
    flex-direction: row;
    box-sizing: border-box;
  }
}
</style>
