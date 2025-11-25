<script setup>
import { reactive, ref, watch, computed, onMounted } from 'vue'
import { BASE_URL } from '@/config'
import { useAuthStore } from '@/stores/auth'
import IconSpinner from '@/components/utilities/IconSpinner.vue'

const maxwidth = '600px'
const props = defineProps({
  dataToEdit: {
    type: Object,
    default: null,
  },
  loading: { type: Boolean, default: false }
})
const previewFotoUrl = ref('')
const fileName = ref('')
const emit = defineEmits(['close', 'submit-data'])
const authStore = useAuthStore()

const isSuperAdmin = computed(() => {
  const user = authStore.user
  if (!user || !user.roles) return false
  if (Array.isArray(user.roles) && user.roles.includes('superadmin')) {
    return true
  }
  if (Array.isArray(user.roles) && user.roles.some((r) => r.name === 'superadmin')) {
    return true
  }
  return false
})

const form = reactive({
  name: '',
  email: '',
  nomor: '',
  birthdate: '',
  status: '',
  photo: null,
})

const resetForm = () => {
  form.name = ''
  form.email = ''
  form.nomor = ''
  form.birthdate = ''
  form.status = ''
  form.photo = null
  fileName.value = ''
}

const modalTitle = computed(() => {
  return props.dataToEdit ? 'Edit Data Pegawai' : 'Tambah Data Pegawai'
})

watch(
  () => props.dataToEdit,
  (newData) => {
    if (newData) {
      form.name = newData.user?.name || newData.name || ''
      form.email = newData.user?.email || newData.email || ''
      form.nomor = newData.phone_number || newData.nomor || ''
      form.birthdate = newData.date_of_birth || newData.birth_date || ''

      const s = newData.status ? String(newData.status).toLowerCase().trim() : ''
      if (s === 'aktif' || s === 'active' || s === '1') form.status = 'Aktif'
      else if (s === 'resign' || s === 'inactive' || s === '0') form.status = 'Resign'
      else if (s === 'cuti') form.status = 'Cuti'
      else form.status = newData.status

      form.photo = null
      fileName.value = ''

      if (newData.image_url) {
        previewFotoUrl.value = newData.image_url
      } else if (newData.foto_path) {
        if (newData.foto_path.startsWith('storage/')) {
          previewFotoUrl.value = `${BASE_URL}/${newData.foto_path}`
        } else {
          previewFotoUrl.value = `${BASE_URL}/storage/${newData.foto_path}`
        }
      } else {
        previewFotoUrl.value = ''
      }
    } else {
      resetForm()
      previewFotoUrl.value = ''
    }
  },
  { immediate: true },
)

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.photo = file
    fileName.value = file.name
    previewFotoUrl.value = URL.createObjectURL(file)
  } else {
  }
}

const handleSubmit = () => {
  const formData = new FormData()
  formData.append('name', form.name)
  formData.append('email', form.email)
  formData.append('birth_date', form.birthdate)
  formData.append('nomor', form.nomor)
  formData.append('status', form.status)
  if (isSuperAdmin.value) {
      formData.append('role', form.role || 'employee')
  } else {
      formData.append('role', 'employee')
  }
  if (form.photo) {
    formData.append('photo', form.photo)
  }
  if (props.dataToEdit) {
    formData.append('_method', 'PUT')
  }
  emit('submit-data', formData, props.dataToEdit?.id)
}

onMounted(() => {
  if (!authStore.user) {
    authStore.fetchUser()
  }
})

</script>

<template>
  <div v-if="props.loading == false" class="modal-overlay" @click.self="$emit('close')">
    <div class="add-data-card" :style="{ '--maxwidth': maxwidth }">
      <div class="header">
        <span class="title">{{ modalTitle }}</span>
        <button class="close-btn" @click="$emit('close')">
          <svg
            width="22"
            height="20"
            viewBox="0 0 22 20"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M9.47363 11.0498C8.84242 10.4473 8.84242 9.44718 9.47363 8.84473L17.2422 1.43262L17.3594 1.33106C17.9659 0.857673 18.8499 0.891761 19.417 1.43262C20.0482 2.03508 20.0482 3.03524 19.417 3.6377L12.8066 9.94727L19.5264 16.3604C20.1182 16.9252 20.1555 17.8398 19.6377 18.4482L19.5264 18.5654C19.2216 18.8562 18.8244 19 18.4385 19C18.0567 18.9999 17.6607 18.8642 17.3477 18.5654L9.47363 11.0498Z"
              fill="#393266"
              stroke="#382F64"
              strokeWidth="2"
            />
            <path
              d="M11.5264 11.0498C12.1576 10.4473 12.1576 9.44718 11.5264 8.84473L3.75781 1.43262L3.64063 1.33106C3.03407 0.857673 2.15006 0.891761 1.58301 1.43262C0.951795 2.03508 0.951795 3.03524 1.58301 3.6377L8.19336 9.94727L1.47363 16.3604C0.881849 16.9252 0.844455 17.8398 1.36231 18.4482L1.47363 18.5654C1.7784 18.8562 2.17557 19 2.56152 19C2.94327 18.9999 3.33932 18.8642 3.65234 18.5654L11.5264 11.0498Z"
              fill="#393266"
              stroke="#382F64"
              strokeWidth="2"
            />
          </svg>
        </button>
      </div>

      <form class="form-content" @submit.prevent="handleSubmit">
        <div class="form-group" v-if="isSuperAdmin">
          <label>Tipe Akun</label>
          <div class="select-wrapper">
            <select v-model="form.role" class="text-input select-input">
              <option value="employee">Pegawai</option>
              <option value="admin">Admin</option>
            </select>
            <svg
              class="select-arrow"
              width="12"
              height="12"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </div>

          <small
            v-if="form.role === 'admin'"
            style="color: #7352ad; font-size: 10px; margin-top: 4px; font-style: italic"
          >
            *Admin memiliki akses manajemen data pegawai.
          </small>
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input
            v-model="form.name"
            type="text"
            placeholder="Nama Pegawai"
            class="text-input"
            required
          />
        </div>

        <div class="form-group">
          <label>Tanggal Lahir</label>
          <input v-model="form.birthdate" type="date" class="text-input" required />
        </div>

        <div class="form-group">
          <label>Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="username@gmail.com"
            class="text-input"
            required
          />
        </div>

        <div class="form-group">
          <label>Nomor</label>
          <input
            v-model="form.nomor"
            type="tel"
            placeholder="0810000000"
            class="text-input"
            required
          />
        </div>

        <div class="form-group">
          <label>Status</label>
          <div class="status-options">
            <div
              class="status-box"
              :class="{ 'bg-green': form.status === 'Aktif' }"
              @click="form.status = 'Aktif'"
            >
              Aktif
            </div>
            <div
              class="status-box"
              :class="{ 'bg-red': form.status === 'Resign' }"
              @click="form.status = 'Resign'"
            >
              Resign
            </div>
            <div
              class="status-box"
              :class="{ 'bg-yellow': form.status === 'Cuti' }"
              @click="form.status = 'Cuti'"
            >
              Cuti
            </div>
          </div>
        </div>

        <div class="form-group file-upload-group">
          <label>Foto Pegawai</label>
          <div class="upload-wrapper">
            <img v-if="previewFotoUrl" :src="previewFotoUrl" class="preview-avatar" alt="Preview" />
            <div class="file-input-area">
              <input
                type="file"
                id="employee-photo"
                style="display: none"
                accept="image/*"
                @change="handleFileUpload"
              />
              <button
                type="button"
                class="file-btn"
                onclick="document.getElementById('employee-photo').click()"
              >
                + {{ fileName || props.dataToEdit ? 'Ganti File' : 'Tambahkan File' }}
              </button>
              <span class="file-size-limit" :class="{ 'text-bold': fileName }">
                {{ fileName ? fileName : 'Maksimal file 1 MB' }}
              </span>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="button" class="reset-btn" @click="resetForm">Reset</button>
          <button type="submit" class="save-btn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
  <div v-if="props.loading == true" @click.self="close" class="loading-add">
      <IconSpinner :color="'#ebe0ff'" />
  </div>
</template>

<style scoped>
.select-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  width: 100%;
}

.select-input {
  width: 100%;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  cursor: pointer;
  background-color: #fff;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  padding-right: 35px;
}

.select-arrow {
  position: absolute;
  right: 15px;
  pointer-events: none;
  color: rgba(0, 0, 0, 0.5);
}

.select-wrapper:hover .select-arrow {
  color: #393266;
}

.bg-green {
  background-color: #2ecc71 !important;
  color: white !important;
  border: 1px solid #27ae60 !important;
  font-weight: 600;
}
.bg-red {
  background-color: #e74c3c !important;
  color: white !important;
  border: 1px solid #c0392b !important;
  font-weight: 600;
}
.bg-yellow {
  background-color: #ffffff !important;
  color: #000 !important;
  border: 1px solid #e2e2e2 !important;
  font-weight: 600;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  padding: 20px;
  box-sizing: border-box;
}

.add-data-card {
  width: 90%;
  max-width: var(--maxwidth, 305px);
  height: auto;
  max-height: 90vh;
  background-color: #ebe0ff;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  display: flex;
  flex-direction: column;
}

@media (min-width: 600px) {
  .add-data-card {
    width: 400px;
  }
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 15px;
  margin-bottom: 10px;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
  flex-shrink: 0;
}

.title {
  font-size: 16px;
  font-weight: 600;
  color: #000;
}

.close-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.form-content {
  display: flex;
  flex-direction: column;
  gap: 15px;
  overflow-y: auto;
  padding-right: 5px;
  scrollbar-width: none;
  -ms-overflow-style: none;
}

.form-content::-webkit-scrollbar {
  display: none;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
  width: 100%;
}

.form-group label {
  font-size: 14px;
  font-weight: 400;
  color: #000;
}

.text-input,
.small-input,
.medium-input {
  width: 100%;
  background-color: #fff;
  border: none;
  border-radius: 5px;
  padding: 10px;
  font-size: 14px;
  color: rgba(0, 0, 0, 0.5);
  box-sizing: border-box;
}

.text-input::placeholder {
  color: rgba(0, 0, 0, 0.5);
}

.status-options {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.status-box {
  background-color: #fff;
  border-radius: 5px;
  padding: 8px 10px;
  font-size: 14px;
  cursor: pointer;
  text-align: center;
  flex: 1;
  min-width: 60px;
  color: rgba(0, 0, 0, 0.5);
  box-sizing: border-box;
}

.file-upload-group {
  margin-top: 5px;
}

.upload-wrapper {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-top: 5px;
}

.preview-avatar {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #7152ad;
  flex-shrink: 0;
}

.file-input-area {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-grow: 1;
  overflow: hidden;
}

.file-btn {
  background-color: #fff;
  color: rgba(0, 0, 0, 0.5);
  border: none;
  border-radius: 5px;
  padding: 8px 12px;
  font-size: 12px;
  cursor: pointer;
  white-space: nowrap;
}

.file-size-limit {
  font-size: 10px;
  color: #000;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.form-actions {
  display: flex;
  justify-content: space-between;
  gap: 15px;
  margin-top: 10px;
  flex-shrink: 0;
}

.reset-btn,
.save-btn {
  border: none;
  border-radius: 20px;
  color: #fff;
  padding: 10px 15px;
  font-size: 14px;
  font-weight: 400;
  cursor: pointer;
  flex: 1;
}

.reset-btn {
  background-color: #b39bdf;
  flex: 0.4;
}

.save-btn {
  background-color: #b39bdf;
  flex: 0.6;
}

.reset-btn:hover,
.save-btn:hover {
  background-color: #393266;
}

.loading-add {
  display: flex;
  justify-content: center;
  align-items: center;
  animation: scaleUp 0.2s ease-out;
  width: 90%;
  max-width: var(--maxwidth, 305px);
  height: auto;
  max-height: 90vh;
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  flex-direction: column;
}
</style>

