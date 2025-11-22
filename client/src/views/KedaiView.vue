<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import FrameStall from './Kedai/FrameStall.vue'
import BaseModal from "@/components/BaseModal.vue"
import { useLoading } from '@/services/useLoading'
import apiFetch from '@/services/api.js'
import { ref, onMounted } from 'vue'

const loading = useLoading()
loading.hide()
const stallList = ref([])
const isLoading = ref(true)
const showModalAdd = ref(false)

const closeModalAdd = () => showModalAdd.value = false
const openModalAdd = () => showModalAdd.value = true

const formData = ref({
  name: '',
  location: '',
  address: '',
  shiftItems: [],
  employeePhoto: null,
});

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    formData.value.employeePhoto = file;
    console.log('File selected:', file);
  }
};

const addShift = () => {
  formData.value.shiftItems.push({ shiftStart: '', shiftFinish: '', shiftJmlhPegawai: '' });
};

const removeShift = (index) => {
  formData.value.shiftItems.splice(index, 1);
};

const resetForm = () => {
  formData.value.name = '';
  formData.value.location = '';
  formData.value.address = '';
  formData.value.shiftItems = [];
};

const saveFormData = () => {
  console.log('Form Data:', formData.value);
};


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
    <ButtonAddData class="btn-add"  @click="openModalAdd"/>
    <div class="scrollable-content" v-if="!isLoading">
      <FrameStall
      v-for="(stall) in stallList"
      :dataStall="stall" />
    </div>

    <div v-else>Mengambil Data Kedai...</div>

    <BaseModal :modelValue="showModalAdd" @update:modelValue="showModalAdd = $event" @reset="resetForm" @save="saveFormData" :width="'500px'">
      <template #title>
        Tambah Kedai
      </template>

      <template #form>
        <div class="form-group">
          <label for="name">Nama Kedai</label>
          <input v-model="formData.name" type="text" class="text-input" id="name" />
        </div>

        <div class="form-group">
          <label for="location">Lokasi Kedai</label>
          <input v-model="formData.location" type="text" class="text-input" id="location" />
        </div>

        <div class="form-group">
          <label for="address">Alamat Kedai</label>
          <textarea v-model="formData.address" type="text" class="text-input" id="address" />
        </div>

        <div class="form-group">
          <label for="shift">Shift</label>
            <div v-for="(shift, index) in formData.shiftItems" :key="index" class="shift">
              <div>
                <label v-if="index == 0" for="shiftStart">Start</label>
                <input v-model="shift.shiftStart" type="time" class="text-input" id="'start_time-' + index'" />
              </div>
              <div>
                <label v-if="index == 0" for="shiftFinish">Finish</label>
                <input v-model="shift.shiftFinish" type="time" class="text-input" id="'finish_time-' + index" />
              </div>
              <div class="pegawai">
                <label v-if="index == 0" for="shiftJmlhPegawai">Pegawai</label>
                <div class="input-pegawai">
                  <input v-model="shift.shiftJmlhPegawai" type="number" class="text-input" id="'number_of_workers-' + index" />
                </div>
              </div>
              <button v-if="index == 0" class="btn-rmv-shift-top" type="button" @click="removeShift(index)">x</button>
              <button v-if="index > 0" class="btn-rmv-shift" type="button" @click="removeShift(index)">x</button>
          </div>
        </div>

        <button class="btn-shift" type="button" @click="addShift">+ Add Shift</button>
        <div class="file-input-area">
            <input
              type="file"
              id="employee-photo"
              name="employeePhoto"
              style="display: none"
              accept="image/*"
            />

            <button
              type="button"
              class="file-btn"
              onclick="document.getElementById('employee-photo').click()"
            >
              + Tambahkan File
            </button>

            <span class="file-size-limit">Maksimal file 1 MB</span>
          </div>


      </template>
  </BaseModal>

  </main>
</template>

<style scoped>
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

  .text-input::placeholder,
  .small-input::placeholder,
  .medium-input::placeholder {
    color: #b1b9c8;
  }

  .shift {
    display: flex;
    justify-content: space-between;
    width: 100%;
  }

  .shift .text-input {
    background-color: #fff;
    width: 90%;
    border: none;
    border-radius: 5px;
    padding: 10px;
    font-size: 14px;
    color: #000;
    box-sizing: border-box;
  }

  .input-pegawai input{
    width: 100%;
  }

  .pegawai {
    width: 90%;
  }

  .input-pegawai {
    gap: 5px;
  }

  input[type="time"]::-webkit-calendar-picker-indicator {
    display: none;
  }

  input[type="time"] {
    -webkit-appearance: none;
    appearance: none;
  }

  .btn-shift {
    width: 30%;
    border: none;
    background: white;
    border-radius: 5px;
    padding: 5px;
    font-size: 12px;
  }

  .btn-rmv-shift-top {
    width: 7%;
    height: 37px;
    margin-top: 23px;
    border: none;
    background: white;
    font-size: larger;
    border-radius: 100px;
    font-weight: bolder;
    cursor: pointer;
    padding: 5px;
  }

  .btn-rmv-shift {
    width: 7%;
    height: 37px;
    border: none;
    background: white;
    font-size: larger;
    border-radius: 100px;
    font-weight: bolder;
    cursor: pointer;
    padding: 5px;
  }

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
</style>
