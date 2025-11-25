<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { BASE_API_URL } from '@/config'
import AddEmployeeForm from '@/components/AddEmployee.vue'
import Toast from '@/components/utilities/Toast.vue'
import { useAuthStore } from '@/stores/auth'
import { useLoading } from '@/services/useLoading';

const loading = useLoading()
loading.hide()

const authStore = useAuthStore()
const route = useRoute()
const pegawai = ref(null)
const isLoading = ref(true)
const isModalOpen = ref(false)
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')
const triggerToast = (msg, type = 'success') => {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
}

const canEdit = () => {
  if (!pegawai.value || !pegawai.value.user) return false
  const currentUser = authStore.user
  if (!currentUser || !currentUser.roles) return false
  const hasRole = (roles, roleName) => {
    return roles.some((r) => {
      if (typeof r === 'string') {
        return r.toLowerCase() === roleName.toLowerCase()
      }
      if (r.name) {
        return r.name.toLowerCase() === roleName.toLowerCase()
      }
      return false
    })
  }
  const iAmSuperAdmin = hasRole(currentUser.roles, 'superadmin')
  const iAmAdmin = hasRole(currentUser.roles, 'admin')
  const targetUser = pegawai.value.user
  const targetRoles = targetUser.roles || []
  const targetIsAdmin = hasRole(targetRoles, 'admin')
  if (iAmSuperAdmin) return true
  if (iAmAdmin) {
    if (targetIsAdmin) return false
    return true
  }
  return false
}

async function fetchPegawaiDetail() {
  const token = localStorage.getItem('token')
  if (!token) {
    console.error('Token tidak ditemukan.')
    isLoading.value = false
    return
  }

  const pegawaiId = route.params.id
  if (!pegawaiId) {
    console.error('ID Pegawai tidak ada di URL.')
    isLoading.value = false
    return
  }
  try {
    const response = await fetch(`${BASE_API_URL}/api/pegawai/${pegawaiId}`, {
      method: 'GET',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    })

    if (!response.ok) {
      const errorData = await response.json()
      console.error('Gagal mengambil data, server merespon:', errorData)
      throw new Error(`HTTP error! status: ${response.status}`)
    }

    const data = await response.json()
    pegawai.value = data.data
  } catch (error) {
    console.error('Gagal mengambil data pegawai:', error)
  } finally {
    isLoading.value = false
  }
}

async function handleSimpan(formData) {
  const token = localStorage.getItem('token')
  const id = route.params.id
  try {
    const response = await fetch(`${BASE_API_URL}/api/pegawai/${id}`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
      body: formData,
    })

    if (!response.ok) {
      const errorText = await response.text()
      console.error('Server Error:', errorText)
      throw new Error('Gagal update')
    }

    triggerToast('Data berhasil diperbarui!', 'success')
    closeModal()
    fetchPegawaiDetail()
  } catch (error) {
    triggerToast('Gagal update data.', 'error')
  }
}

function openModal() {
  isModalOpen.value = true
}

function closeModal() {
  isModalOpen.value = false
}

onMounted(() => {
  fetchPegawaiDetail()
})
</script>

<template>
  <div class="scrollable-content page-background">
    <div v-if="isLoading" class="loading-container">
      <span>Memuat data pegawai...</span>
    </div>

    <div v-if="!isLoading && pegawai" class="container">
      <header class="header">
        <RouterLink to="/pegawai">
          <button class="icon-button back-button">
            <svg
              width="15"
              height="25"
              viewBox="0 0 15 25"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M1.37109 13.498C0.876286 12.8771 0.876363 11.9843 1.37109 11.3633L1.48438 11.2344L10.9795 1.50684L11.1084 1.3877C11.7732 0.833711 12.7638 0.873468 13.3818 1.50684C14.0278 2.16892 14.0277 3.23633 13.3818 3.89844L5.05762 12.4307L13.5156 21.0996C14.1613 21.7617 14.1615 22.8292 13.5156 23.4912C13.232 23.7819 12.8616 23.9539 12.4785 23.9922L12.3145 24L12.1504 23.9922C11.7704 23.9554 11.4009 23.7899 11.1094 23.4912L1.48438 13.627L1.37109 13.498Z"
                fill="#EBE0FF"
                stroke="#EBE0FF"
                stroke-width="2"
              />
            </svg>
          </button>
        </RouterLink>

        <button class="edit-button" @click="openModal" v-if="canEdit()">
          <svg
            width="18"
            height="18"
            viewBox="0 0 18 18"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M0 18V13.75L13.2 0.575C13.4 0.391667 13.621 0.25 13.863 0.15C14.105 0.0500001 14.359 0 14.625 0C14.891 0 15.1493 0.0500001 15.4 0.15C15.6507 0.25 15.8673 0.4 16.05 0.6L17.425 2.025C17.625 2.225 17.7707 2.454 17.863 2.713C17.955 2.972 18.0007 3.24167 18 3.525C18 3.80833 17.9543 4.079 17.863 4.337C17.7717 4.595 17.6257 4.82467 17.425 5.025L4.25 18H0ZM14.6 4.8L16 3.4L14.6 2L13.2 3.4L14.6 4.8Z"
              fill="#7152AD"
            />
          </svg>
          <span>Edit Data</span>
        </button>
      </header>

      <div class="main-content">
        <section class="profile-section">
          <div class="profile-image-wrapper">
            <img :src="pegawai.image_url" :alt="pegawai.name" class="profile-image" />
            <img :src="pegawai.image_url" alt="Foto Pegawai" class="avatar" />
          </div>
          <h1 class="profile-name">{{ pegawai.user.name }}</h1>
        </section>

        <section class="info-section">
          <div class="info-card">
            <div class="info-icon">
              <svg
                width="36"
                height="36"
                viewBox="0 0 36 36"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  fill-rule="evenodd"
                  clip-rule="evenodd"
                  d="M0 8.40005C0 7.44527 0.379285 6.5296 1.05442 5.85446C1.72955 5.17933 2.64522 4.80005 3.6 4.80005H32.4C33.3548 4.80005 34.2705 5.17933 34.9456 5.85446C35.6207 6.5296 36 7.44527 36 8.40005V27.6C36 28.5548 35.6207 29.4705 34.9456 30.1456C34.2705 30.8208 33.3548 31.2 32.4 31.2H3.6C2.64522 31.2 1.72955 30.8208 1.05442 30.1456C0.379285 29.4705 0 28.5548 0 27.6L0 8.40005ZM7.2 14.4C7.2 13.127 7.70571 11.9061 8.60589 11.0059C9.50606 10.1058 10.727 9.60005 12 9.60005C13.273 9.60005 14.4939 10.1058 15.3941 11.0059C16.2943 11.9061 16.8 13.127 16.8 14.4C16.8 15.6731 16.2943 16.894 15.3941 17.7942C14.4939 18.6943 13.273 19.2 12 19.2C10.727 19.2 9.50606 18.6943 8.60589 17.7942C7.70571 16.894 7.2 15.6731 7.2 14.4ZM28.8 14.4H21.6V12H28.8V14.4ZM28.8 21.6H21.6V19.2H28.8V21.6ZM12 21.6C10.6956 21.6009 9.4171 21.9645 8.3075 22.6503C7.19789 23.336 6.30089 24.3169 5.7168 25.4832L4.9248 27.0624C4.83303 27.2456 4.78967 27.4492 4.79884 27.6538C4.80802 27.8584 4.86942 28.0573 4.9772 28.2315C5.08499 28.4057 5.23556 28.5494 5.4146 28.6489C5.59363 28.7484 5.79516 28.8005 6 28.8H18C18.2046 28.8 18.4059 28.7477 18.5846 28.648C18.7633 28.5483 18.9135 28.4046 19.021 28.2305C19.1285 28.0563 19.1897 27.8576 19.1988 27.6532C19.2078 27.4488 19.1645 27.2454 19.0728 27.0624L18.2832 25.4832C17.6991 24.3169 16.8021 23.336 15.6925 22.6503C14.5829 21.9645 13.3044 21.6009 12 21.6Z"
                  fill="black"
                />
              </svg>
            </div>
            <div class="info-text">
              <span class="info-label">ID Pegawai</span>
              <span class="info-value">{{ pegawai.user_id }}</span>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon">
              <svg
                width="36"
                height="36"
                viewBox="0 0 36 36"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M36 2.25V33.75H0V2.25H6.75V0H9V2.25H27V0H29.25V2.25H36ZM2.25 4.5V9H33.75V4.5H29.25V6.75H27V4.5H9V6.75H6.75V4.5H2.25ZM33.75 31.5V11.25H2.25V31.5H33.75ZM24.75 15.75V27H22.5V18.457C22.1836 18.6211 21.8203 18.7734 21.4102 18.9141C21 19.0547 20.6133 19.125 20.25 19.125V16.875C20.3906 16.875 20.5723 16.8398 20.7949 16.7695C21.0176 16.6992 21.2461 16.6113 21.4805 16.5059C21.7148 16.4004 21.9258 16.2773 22.1133 16.1367C22.3008 15.9961 22.4297 15.873 22.5 15.7676V15.75H24.75ZM18 19.125C18 19.582 17.9355 19.9922 17.8066 20.3555C17.6777 20.7188 17.4961 21.0586 17.2617 21.375C17.0273 21.6914 16.7695 21.9902 16.4883 22.2715C16.207 22.5527 15.9082 22.8223 15.5918 23.0801C15.2754 23.3379 14.9766 23.6074 14.6953 23.8887C14.4141 24.1699 14.1387 24.457 13.8691 24.75H18V27H11.25V26.3672C11.25 26.1445 11.2441 25.9219 11.2324 25.6992C11.2207 25.4766 11.2441 25.2539 11.3027 25.0312C11.3613 24.8086 11.4199 24.5977 11.4785 24.3984C11.6074 24.082 11.8008 23.7715 12.0586 23.4668C12.3164 23.1621 12.6094 22.8516 12.9375 22.5352C13.2656 22.2188 13.5879 21.9199 13.9043 21.6387C14.2207 21.3574 14.5195 21.0703 14.8008 20.7773C15.082 20.4844 15.3105 20.209 15.4863 19.9512C15.6621 19.6934 15.75 19.418 15.75 19.125C15.75 18.8086 15.6387 18.5449 15.416 18.334C15.1934 18.123 14.9297 18.0117 14.625 18C14.3555 18 14.1211 18.082 13.9219 18.2461C13.7227 18.4102 13.5879 18.627 13.5176 18.8965L11.3203 18.4395C11.3906 18.0527 11.5254 17.6953 11.7246 17.3672C11.9238 17.0391 12.1816 16.7578 12.498 16.5234C12.8145 16.2891 13.1484 16.1016 13.5 15.9609C13.8516 15.8203 14.2266 15.75 14.625 15.75C15.0938 15.75 15.5332 15.8379 15.9434 16.0137C16.3535 16.1895 16.7109 16.4297 17.0156 16.7344C17.3203 17.0391 17.5605 17.3965 17.7363 17.8066C17.9121 18.2168 18 18.6562 18 19.125Z"
                  fill="black"
                />
              </svg>
            </div>
            <div class="info-text">
              <span class="info-label">Tanggal Lahir</span>
              <span class="info-value">{{ pegawai.date_of_birth }}</span>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon">
              <svg
                width="36"
                height="36"
                viewBox="0 0 36 36"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M6 6.5H30C31.3739 6.5 32.5 7.62614 32.5 9V27C32.5 28.3739 31.3739 29.5 30 29.5H6C4.62614 29.5 3.5 28.3739 3.5 27L3.51465 9C3.51465 7.62287 4.6294 6.5 6 6.5ZM29.7354 8.57617L18 15.9102L6.26465 8.57617L5.5 8.09766V12.2773L5.73535 12.4238L17.7354 19.9238L18 20.0898L18.2646 19.9238L30.2646 12.4238L30.5 12.2773V8.09766L29.7354 8.57617Z"
                  fill="black"
                  stroke="black"
                />
              </svg>
            </div>
            <div class="info-text">
              <span class="info-label">Email</span>
              <a :href="'mailto:' + pegawai.user?.email" class="info-value email-link">{{
                pegawai.user?.email
              }}</a>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon">
              <svg
                width="36"
                height="36"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M20 15.5C18.75 15.5 17.55 15.3 16.45 14.9C16.1 14.75 15.7 14.85 15.4 15.15L13.1 17.4C10.25 15.95 7.85 13.55 6.4 10.7L8.65 8.4C8.95 8.1 9.05 7.7 8.9 7.35C8.5 6.25 8.3 5.05 8.3 3.8C8.3 3.3 7.9 2.9 7.4 2.9H3.5C3 2.9 2.5 3.4 2.5 3.9C2.5 13.75 10.25 21.5 20.1 21.5C20.6 21.5 21.1 21 21.1 20.5V16.6C21.1 16.1 20.7 15.7 20.2 15.7H20Z"
                  fill="black"
                />
              </svg>
            </div>
            <div class="info-text">
              <span class="info-label">Nomor Telepon</span>
              <span class="info-value">{{ pegawai.phone_number }}</span>
            </div>
          </div>
          <div class="info-card">
            <div class="info-icon">
              <svg
                width="36"
                height="36"
                viewBox="0 0 36 36"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M32.2965 3.70578C31.3389 2.75019 30.0414 2.2135 28.6886 2.2135C27.3358 2.2135 26.0383 2.75019 25.0807 3.70578L15.5182 13.2683C15.3947 13.3914 15.3015 13.5417 15.246 13.707L12.4335 22.1445C12.3672 22.3427 12.3574 22.5554 12.4053 22.7588C12.4531 22.9622 12.5566 23.1483 12.7043 23.2962C12.8519 23.444 13.0378 23.5479 13.2411 23.596C13.4445 23.6442 13.6572 23.6347 13.8555 23.5688L22.293 20.7563C22.4592 20.7011 22.6102 20.6079 22.734 20.484L32.2965 10.9215C33.2521 9.96399 33.7888 8.66645 33.7888 7.31366C33.7888 5.96087 33.2521 4.66333 32.2965 3.70578ZM29.2207 17.1788C29.2402 17.4488 29.25 17.7225 29.25 18C29.2498 20.2601 28.569 22.4676 27.2962 24.3352C26.0233 26.2027 24.2175 27.6435 22.1141 28.47C20.0106 29.2965 17.7069 29.4703 15.5033 28.9687C13.2996 28.4672 11.2981 27.3135 9.75952 25.6581C8.22093 24.0027 7.21661 21.9222 6.8774 19.6878C6.5382 17.4533 6.87984 15.1686 7.85781 13.1311C8.83578 11.0936 10.4047 9.39795 12.3603 8.26498C14.3158 7.13202 16.5672 6.6143 18.8212 6.77928L20.8102 4.79253C17.9625 4.18705 14.9953 4.51841 12.3513 5.73718C9.70725 6.95595 7.52807 8.99682 6.1388 11.5554C4.74952 14.1139 4.2246 17.053 4.64232 19.9343C5.06004 22.8156 6.39803 25.4846 8.4567 27.5433C10.5154 29.602 13.1844 30.94 16.0657 31.3577C18.947 31.7754 21.8861 31.2505 24.4446 29.8612C27.0032 28.4719 29.0441 26.2928 30.2628 23.6487C31.4816 21.0047 31.813 18.0375 31.2075 15.1898L29.2207 17.1788Z"
                  fill="black"
                />
              </svg>
            </div>
            <div class="info-text">
              <span class="info-label">Status Pegawai</span>
              <span class="info-value status-active">{{ pegawai.status }}</span>
            </div>
          </div>
        </section>
      </div>
    </div>

    <div v-if="isLoading" class="loading-container">
      <span>Memuat data...</span>
    </div>

    <div v-if="!isLoading && !pegawai" class="loading-container">
      <span>Gagal memuat data pegawai.</span>
    </div>
    <AddEmployeeForm
      v-if="isModalOpen"
      :dataToEdit="pegawai"
      @close="closeModal"
      @submit-data="handleSimpan"
    />
  </div>
  <Toast v-if="showToast" :message="toastMessage" :type="toastType" @close="showToast = false" />
</template>

<style scoped>
.page-background {
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  box-sizing: border-box;
  width: 100%;
  overflow-y: auto;
}

.loading-container {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 200px;
  color: #ebe0ff;
  font-size: 1.1rem;
}

.container {
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  box-sizing: border-box;
}

.icon-button {
  background: transparent;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.back-button svg {
  width: 15px;
  height: 25px;
}

.edit-button {
  background-color: #ebe0ff;
  border-radius: 20px;
  padding: 4px 12px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  font-weight: 400;
  color: #000;
  border: none;
  cursor: pointer;
}

.edit-button svg {
  fill: #7152ad;
}

.main-content {
  flex-direction: column;
}

.profile-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 1em;
}

.profile-image-wrapper {
  width: 257px;
  height: 257px;
  border-radius: 50%;
  border: 5px solid #ebe0ff;
  display: flex;
  overflow: hidden;
  background-color: #5a4b8c;
  flex-shrink: 0;
}

.profile-image {
  width: 100%;
  height: 100%;
  flex-shrink: 0;
  object-fit: cover;
  background-color: #d2c2f1;
}

.profile-name {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: 14px;
  color: #ebe0ff;
  text-align: center;
  margin-top: 20px;
}

.info-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
  width: 100%;
}

.info-card {
  display: flex;
  align-items: center;
  width: 100%;
  height: 55px;
  border-radius: 15px;
  background: #ebe0ff;
  padding: 0 16px;
  box-sizing: border-box;
}

.info-icon {
  margin-right: 12px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.info-icon svg {
  width: 36px;
  height: 36px;
}

.info-text {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.info-label {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 11px;
  color: #000;
  line-height: 1.4;
}

.info-value {
  font-family: 'Poppins', sans-serif;
  font-weight: 400;
  font-size: 11px;
  color: #000;
  line-height: 1.4;
  word-break: break-all;
}

.email-link {
  text-decoration: underline;
  color: #000;
}

.status-active {
  font-style: italic;
}

@media (min-width: 768px) {
  .container {
    height: 100svh;
  }

  .scrollable-content {
    margin-left: 0;
  }

  .info-section {
    gap: 16px;
  }

  .page-background {
    overflow-y: hidden;
    padding: 4rem 0;
    height: 100svh;
  }

  .profile-name {
    font-size: 16px;
  }
  .info-label {
    font-size: 14px;
  }

  .info-value {
    font-size: 13px;
  }
}

@media (min-width: 1024px) {
  .container {
    max-width: 80%;
  }

  .profile-name {
    font-size: 18px;
  }
  .info-label {
    font-size: 16px;
  }

  .info-value {
    font-size: 14px;
  }

  .page-background {
    padding: 2rem 0;
    height: 100svh;
  }

  .main-content {
    flex-direction: row;
    align-items: flex-start;
    gap: 40px;
  }

  .profile-section {
    flex: 1;
    margin-bottom: 0;
  }

  .info-section {
    flex: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 70%;
    margin: 0 auto;
    padding-top: 1em;
  }
}
</style>

<style>
body {
  overflow: auto;
}
</style>
