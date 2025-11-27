<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import { useLoading } from '@/services/useLoading'
const loading = useLoading()
loading.hide()
import { ref } from 'vue'
import Modall from '@/components/Berandamodal.vue'

const kedai = ref({
  nama: 'Kedai Sebastien',
  jamKerja: '07.00 - 12.00',
  jumlahPegawai: '2 Pegawai',
  pegawai: [
    {
      nama: 'Myrza Pandu Pamungkas',
      foto: 'https://api.builder.io/api/v1/image/assets/TEMP/3a22b6b98d6bd88a6cb0b33550c5d9ae6378f658?width=68',
    },
    {
      nama: 'Myrza Pandu Pamungkas',
      foto: 'https://api.builder.io/api/v1/image/assets/TEMP/adf4245b1ea91c6a7e92c9855bf913f60c63eb29?width=68',
    },
  ],
})

const showModal = ref(false)
const handleClose = () => {
  showModal.value = false
}
const handleOpen = () => {
  showModal.value = true
}
</script>

<template>
  <main class="layout">
    <Modall v-if="showModal" @close="handleClose"></Modall>
    <TitlePage>Beranda</TitlePage>
    <div class="scrollable-content">
      <div class="main-content">
        <div class="info-card" @click="handleOpen">
          <div class="card-header">
            <span class="kedai-title">{{ kedai.nama }}</span>
          </div>

          <div class="info-row-top">
            <span class="info-time">{{ kedai.jamKerja }}</span>
            <span class="info-workers">{{ kedai.jumlahPegawai }}</span>
          </div>

          <div class="employee-list">
            <div v-for="(pegawai, index) in kedai.pegawai" :key="index" class="employee-item">
              <div class="employee-photo-wrapper">
                <img :src="pegawai.foto" alt="Foto Pegawai" class="employee-photo" />
              </div>
              <span class="employee-name">{{ pegawai.nama }}</span>
              <div class="square-indicator"></div>
            </div>
          </div>
        </div>

        <div class="info-card" @click="handleOpen">
          <div class="card-header">
            <span class="kedai-title">{{ kedai.nama }}</span>
          </div>

          <div class="info-row-top">
            <span class="info-time">{{ kedai.jamKerja }}</span>
            <span class="info-workers">{{ kedai.jumlahPegawai }}</span>
          </div>

          <div class="employee-list">
            <div v-for="(pegawai, index) in kedai.pegawai" :key="index" class="employee-item">
              <div class="employee-photo-wrapper">
                <img :src="pegawai.foto" alt="Foto Pegawai" class="employee-photo" />
              </div>
              <span class="employee-name">{{ pegawai.nama }}</span>
              <div class="square-indicator"></div>
            </div>
          </div>
        </div>

        <div class="info-card" @click="handleOpen">
          <div class="card-header">
            <span class="kedai-title">{{ kedai.nama }}</span>
          </div>

          <div class="info-row-top">
            <span class="info-time">{{ kedai.jamKerja }}</span>
            <span class="info-workers">{{ kedai.jumlahPegawai }}</span>
          </div>

          <div class="employee-list">
            <div v-for="(pegawai, index) in kedai.pegawai" :key="index" class="employee-item">
              <div class="employee-photo-wrapper">
                <img :src="pegawai.foto" alt="Foto Pegawai" class="employee-photo" />
              </div>
              <span class="employee-name">{{ pegawai.nama }}</span>
              <div class="square-indicator"></div>
            </div>
          </div>
        </div>

        <div class="info-card" @click="handleOpen">
          <div class="card-header">
            <span class="kedai-title">{{ kedai.nama }}</span>
          </div>

          <div class="info-row-top">
            <span class="info-time">{{ kedai.jamKerja }}</span>
            <span class="info-workers">{{ kedai.jumlahPegawai }}</span>
          </div>

          <div class="employee-list">
            <div v-for="(pegawai, index) in kedai.pegawai" :key="index" class="employee-item">
              <div class="employee-photo-wrapper">
                <img :src="pegawai.foto" alt="Foto Pegawai" class="employee-photo" />
              </div>
              <span class="employee-name">{{ pegawai.nama }}</span>
              <div class="square-indicator"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<style scoped>
.scrollable-content {
  padding: 20px 0;
  width: 100%;
}

.main-content {
  width: 100%;
  padding: 0 20px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 2em;
  max-width: 400px;
}

.info-card {
  background-color: #ebe0ff;
  border-radius: 20px;
  padding: 20px 25px 25px;
  display: flex;
  flex-direction: column;
  gap: 18px;
  width: 100%;
  box-sizing: border-box;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  margin: 0;
}

.info-card:hover {
  background-color: #e9dffc;
}

.card-header {
  text-align: center;
}

.kedai-title {
  color: #000;
  font-family: Poppins, sans-serif;
  font-size: 18px;
  font-weight: 800;
  line-height: normal;
}

.info-row-top {
  display: flex;
  justify-content: space-between;
  font-family: Poppins, sans-serif;
  font-size: 15px;
  font-weight: 400;
  color: #000;
  padding-bottom: 7px;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.employee-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.employee-item {
  display: flex;
  align-items: center;
  padding: 8px 10px;
  border: 1px solid #000;
  border-radius: 5px;
  background-color: rgba(217, 217, 217, 0);
  position: relative;
}

.employee-photo-wrapper {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  overflow: hidden;
  margin-right: 15px;
}

.employee-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.employee-name {
  flex-grow: 1;
  color: #000;
  font-family: Poppins, sans-serif;
  font-size: 13px;
  font-weight: 400;
  line-height: normal;
}

.square-indicator {
  width: 12px;
  height: 12px;
  background-color: #000;
  border-radius: 2px;
  margin-left: 10px;
}

@media (min-width: 768px) {
  .scrollable-content {
    padding: 40px 0;
  }

  .main-content {
    max-width: 90%;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    gap: 3em;
    transform: translateX(-45px) !important;
  }

  .info-card {
    flex: 0 1 calc(50% - 3em);
    max-width: 800px;
    min-width: 350px;
  }
}
</style>
