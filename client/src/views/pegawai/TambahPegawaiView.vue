<!-- <script>
export default {
  name: 'AddEmployeeForm',
  computed: {
    cardStyle() {
      return {
        '--max-width': '500px',
      }
    },
  },
}
</script> -->

<!-- <script setup>
import { computed } from 'vue'
const props = defineProps({
  isVisible: {
    type: Boolean,
    required: true,
  },
})
const emit = defineEmits(['close'])
const cardStyle = computed(() => {
  return {
    '--max-width': '500px',
  }
})
</script> -->

<script setup>
import { computed } from 'vue'

const props = defineProps({
  isVisible: {
    type: Boolean,
    required: true,
  },
})

const emit = defineEmits(['close'])

const cardStyle = computed(() => {
  return {
    '--max-width': '500px',
  }
})
</script>

<template>
  <div class="modal-overlay" v-if="isVisible" @click.self="$emit('close')">
    <div class="add-data-card" :style="cardStyle">
      <div class="header">
        <span class="title">Tambah Data</span>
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
              stroke-width="2"
            />
            <path
              d="M11.5264 11.0498C12.1576 10.4473 12.1576 9.44718 11.5264 8.84473L3.75781 1.43262L3.64063 1.33106C3.03407 0.857673 2.15006 0.891761 1.58301 1.43262C0.951795 2.03508 0.951795 3.03524 1.58301 3.6377L8.19336 9.94727L1.47363 16.360400.881849 16.9252 0.844455 17.8398 1.36231 18.4482L1.47363 18.5654C1.7784 18.8562 2.17557 19 2.56152 1902.94327 18.9999 3.33932 18.8642 3.65234 18.5654L11.5264 11.0498Z"
              fill="#393266"
              stroke="#382F64"
              stroke-width="2"
            />
          </svg>
        </button>
      </div>

      <form class="form-content">
        <div class="form-group">
          <label>Nama</label>
          <input type="text" placeholder="Nama Pegawai" class="text-input" />
        </div>

        <div class="form-group">
          <label>Tanggal Lahir</label>
          <div class="date-inputs">
            <div class="date-part">
              <label>Tanggal</label>
              <input type="text" placeholder="09" class="small-input" />
            </div>
            <div class="date-part">
              <label>Bulan</label>
              <input type="text" placeholder="Agustus" class="medium-input" />
            </div>
            <div class="date-part">
              <label>Tahun</label>
              <input type="text" placeholder="2006" class="small-input" />
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" placeholder="username@gmail.com" class="text-input" />
        </div>

        <div class="form-group">
          <label>Status</label>
          <div class="status-options">
            <div class="status-box active-status">Aktif</div>
            <div class="status-box">Resign</div>
            <div class="status-box">Cuti</div>
          </div>
        </div>

        <div class="form-group file-upload-group">
          <label>Foto Pegawai</label>
          <div class="file-input-area">
            <button type="button" class="file-btn">+ Tambahkan File</button>
            <span class="file-size-limit">Maksimal file 1 MB</span>
          </div>
        </div>

        <div class="form-actions">
          <button type="reset" class="reset-btn">Reset</button>
          <button type="submit" class="save-btn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
/* Modal Overlay untuk Pop-up */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5); /* Overlay gelap */
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000; /* Pastikan modal di atas elemen lain */
}

/* Main Card Styling */
.add-data-card {
  /* Menggunakan CSS Variable untuk lebar responsif */
  width: 90%;
  max-width: var(--max-width, 305px);
  height: auto;
  /* Desain Card */
  background-color: #ebe0ff; /* Warna latar belakang dari desain */
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 15px; /* Padding dalam card */
  font-family: 'Poppins', sans-serif;
}

/* Responsivitas untuk Layar Lebih Besar */
@media (min-width: 600px) {
  .add-data-card {
    /* Pada layar besar, gunakan lebar yang lebih nyaman */
    width: 400px;
    height: 500px; /* Atur tinggi sesuai kebutuhan jika scroll tidak diinginkan */
  }
}

/* --- Header & Close Button --- */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 10px;
  margin-bottom: 10px;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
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

/* --- Form Content --- */
.form-content {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.form-group label {
  font-size: 14px;
  font-weight: 400;
  color: #000;
}

/* Input Fields */
.text-input,
.small-input,
.medium-input {
  background-color: #fff;
  border: none;
  border-radius: 5px;
  padding: 10px;
  font-size: 14px;
  color: #000;
  box-sizing: border-box;
}

.text-input::placeholder,
.small-input::placeholder,
.medium-input::placeholder {
  color: #b1b9c8; /* Warna placeholder dari desain */
}

/* --- Date Inputs (Tanggal Lahir) --- */
.date-inputs {
  display: flex;
  gap: 10px;
}

.date-part {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.date-part input {
  text-align: center;
}

.date-part label {
  text-align: center; /* Sesuaikan label tanggal/bulan/tahun */
  font-size: 14px;
}

.date-part:nth-child(1) {
  flex: 0.3;
} /* Tanggal */
.date-part:nth-child(2) {
  flex: 0.4;
} /* Bulan */
.date-part:nth-child(3) {
  flex: 0.3;
} /* Tahun */

/* --- Status Options --- */
.status-options {
  display: flex;
  gap: 8px;
}

.status-box {
  background-color: #fff;
  border-radius: 5px;
  padding: 5px 15px;
  font-size: 14px;
  cursor: pointer;
  text-align: center;
  flex: 1; /* Agar membagi lebar secara merata */
  min-width: 60px;
}

.active-status {
  /* Contoh styling untuk status aktif jika ada */
  font-weight: 600;
  border: 2px solid #393266;
}

/* --- File Upload --- */
.file-input-area {
  display: flex;
  align-items: center;
  gap: 10px;
}

.file-btn {
  background-color: #fff;
  color: #000;
  border: none;
  border-radius: 5px;
  padding: 5px 10px;
  font-size: 12px;
  cursor: pointer;
}

.file-size-limit {
  font-size: 9px;
  color: #000;
  white-space: nowrap; /* Mencegah teks batas file pindah baris */
}

/* --- Action Buttons --- */
.form-actions {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  gap: 20px;
}

.reset-btn,
.save-btn {
  border: none;
  border-radius: 20px;
  color: #fff;
  padding: 8px 15px;
  font-size: 14px;
  font-weight: 400;
  cursor: pointer;
  flex: 1;
}

.reset-btn {
  background-color: #b39bdf;
}

.save-btn {
  background-color: #b39bdf;
}

/* Penyesuaian lebar tombol Save & Reset dari desain */
.form-actions .reset-btn {
  flex: 0.35; /* Lebih kecil */
}
.form-actions .save-btn {
  flex: 0.5; /* Lebih besar */
}

/* Optional: Scrollbar for long content on desktop */
@media (min-width: 600px) {
  .form-content {
    max-height: calc(500px - 70px); /* 500px card height - header/padding */
    overflow-y: auto;
  }
}
</style>
