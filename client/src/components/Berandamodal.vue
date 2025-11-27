<script setup>
import { ref } from 'vue'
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
const emit = defineEmits(['close'])
const closeModal = () => {
  emit('close')
}
</script>

<template>
  <div class="modal-overlay" @click.self="closeModal">
    <div class="card">
      <div class="card-header">
        <span class="kedai-title">{{ kedai.nama }}</span>
        <button class="close-btn" @click="$emit('close')" aria-label="Close modal">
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
</template>

<style scoped>
.close-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
  position: absolute;
  top: 5px;
  right: 5px;
}

.modal-overlay {
  backdrop-filter: blur(10px);
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100svh;
  background-color: rgba(0, 0, 0, 0);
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
  background-color: #ebe0ff;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  display: flex;
  flex-direction: column;
  overflow-y: scroll;
  gap: 1em;
  scrollbar-width: none;
}

.card-header {
  text-align: center;
  position: relative;
  padding-right: 35px;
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
