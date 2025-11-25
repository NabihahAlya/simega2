<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import FrameStall from './Kedai/FrameStall.vue'
import BaseModal from "@/components/BaseModal.vue"
import { useLoading } from '@/services/useLoading'
import apiFetch from '@/services/api.js'
import { ref, onMounted } from 'vue'
import Toast from '@/components/utilities/Toast.vue'
import { BASE_URL } from '@/config'

const loading = useLoading()
loading.hide()
const stallList = ref([])
const isLoading = ref(true)
const isLoadingAdd = ref(false)
const showModalAdd = ref(false)
const showModalEdit = ref(false)
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

const formData = ref({
  name: '',
  location: '',
  address: '',
  shifts: [],
  employeePhoto: null,
});

const formDataEdit = ref({
  name: '',
  location: '',
  address: '',
  shifts: [],
  employeePhoto: null,
  id: null
});

const openModalAdd = () => showModalAdd.value = true

const openModalEdit = (stall) => {
  formDataEdit.value.id = stall.id;
  formDataEdit.value.name = stall.name;
  formDataEdit.value.location = stall.location.latitude + ',' + stall.location.longitude;
  formDataEdit.value.address = stall.address;
  formDataEdit.value.shifts = stall.shifts.map((shift) => ({
    start_time: shift.start_time,
    finish_time: shift.finish_time,
    number_of_workers: shift.number_of_workers
  }));
  showModalEdit.value = true;
};

const previewFotoUrl = ref('');
const fileName = ref('');
const fileInput = ref(null);

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    formData.value.employeePhoto = file;
    previewFotoUrl.value = URL.createObjectURL(file);
    fileName.value = file.name;
  }
};


const handleFileChangeEdit = (event) => {
  const file = event.target.files[0];
  if (file) {
    formDataEdit.value.employeePhoto = file;
    formDataEdit.value.previewFotoUrl = URL.createObjectURL(file);
    formDataEdit.value.fileName = file.name;
  }
};

const handleFileUploadClick = () => {
  if (fileInput.value) {
    fileInput.value.click();
  }
};

const triggerToast = (msg, type = 'success') => {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
}

const addShift = () => {
  formData.value.shifts.push({ start_time: '', finish_time: '', number_of_workers: '' });
};

const addShiftEdit = () => {
  formDataEdit.value.shifts.push({ start_time: '', finish_time: '', number_of_workers: '' });
};

const removeShift = (index) => {
  formData.value.shifts.splice(index, 1);
};

const removeShiftEdit = (index) => {
  formDataEdit.value.shifts.splice(index, 1);
};

const resetFormAdd = () => {
  formData.value.name = '';
  formData.value.location = '';
  formData.value.address = '';
  formData.value.shifts = [];
  formData.value.employeePhoto = null;
  fileName.value = '';
  previewFotoUrl.value = '';
};

const resetFormEdit = () => {
  formDataEdit.value.name = '';
  formDataEdit.value.location = '';
  formDataEdit.value.address = '';
  formDataEdit.value.shifts = [];
  formDataEdit.value.employeePhoto = null;
  formDataEdit.value.id = '';
  fileName.value = '';
  previewFotoUrl.value = '';
};

const formatTime = (time) => {
  if (time && time.length === 5) {
    return `${time}:00`;
  }
  return time;
};

async function saveFormData() {
  const data = new FormData();

  data.append('name', formData.value.name);
  data.append('location', formData.value.location);
  data.append('address', formData.value.address);
  data.append('image', formData.value.employeePhoto);

  isLoadingAdd.value = true;

  if (formData.value.shifts && Array.isArray(formData.value.shifts)) {
      formData.value.shifts.forEach((shift, index) => {
      shift.start_time = formatTime(shift.start_time);
      shift.finish_time = formatTime(shift.finish_time);
      data.append(`shifts[${index}][start_time]`, shift.start_time);
      data.append(`shifts[${index}][finish_time]`, shift.finish_time);
      data.append(`shifts[${index}][number_of_workers]`, shift.number_of_workers);
    });
  }

  const token = localStorage.getItem('token');

  try {
    const response = await fetch(`${BASE_URL}/api/stalls`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
      },
      body: data,
    });

    const result = await response.json();
    isLoadingAdd.value = false;

    if (!response.ok) {
      console.log("Error from backend:", result);
      throw result;
    }

    console.log('Sukses Simpan:', result);
    triggerToast('Successfully saved data!', 'success');
    showModalAdd.value = false;
    resetFormAdd();
    fetchStalls();

  } catch (error) {
    isLoadingAdd.value = false;
    console.error('Failed to save:', error);

    let errorMessage = 'Failed to save data.';
    if (error.errors) {
      const firstKey = Object.keys(error.errors)[0];
      errorMessage = error.errors[firstKey][0];
    } else if (error.message) {
      errorMessage = error.message;
    }
    triggerToast(errorMessage, 'error');
  }
}

async function saveFormDataEdit() {
  console.log(formDataEdit.value.employeePhoto)
  let data
  if (formDataEdit.value.employeePhoto == null){
    data = {
      name: formDataEdit.value.name,
      location: formDataEdit.value.location,
      address: formDataEdit.value.address,
      shifts: []
    };
  } else {
    data = {
      name: formDataEdit.value.name,
      location: formDataEdit.value.location,
      address: formDataEdit.value.address,
      image: formDataEdit.value.employeePhoto,
      shifts: []
    };
  }

  isLoadingAdd.value = true;

  if (formDataEdit.value.shifts && Array.isArray(formData.value.shifts)) {
      formDataEdit.value.shifts.forEach((shift, index) => {
      shift.start_time = formatTime(shift.start_time);
      shift.finish_time = formatTime(shift.finish_time);
      data.shifts.push({
        start_time: shift.start_time,
        finish_time: shift.finish_time,
        number_of_workers: shift.number_of_workers
      });
    });
  }
  console.log(data.name)

  const token = localStorage.getItem('token');

  try {
    const response = await fetch(`${BASE_URL}/api/stalls/${formDataEdit.value.id}`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data),
    });

    const result = await response.json();
    isLoadingAdd.value = false;

    if (!response.ok) {
      console.log("Error from backend:", result);
      throw result;
    }

    console.log('Sukses Simpan:', result);
    triggerToast('Successfully saved data!', 'success');
    showModalEdit.value = false;
    resetFormAdd();
    fetchStalls();

  } catch (error) {
    isLoadingAdd.value = false;
    console.error('Failed to save:', error);

    let errorMessage = 'Failed to save data.';
    if (error.errors) {
      const firstKey = Object.keys(error.errors)[0];
      errorMessage = error.errors[firstKey][0];
    } else if (error.message) {
      errorMessage = error.message;
    }
    triggerToast(errorMessage, 'error');
  }
}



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
    <ButtonAddData class="btn-add" @click="openModalAdd" />
    <div class="scrollable-content" v-if="!isLoading">
      <FrameStall v-for="(stall) in stallList" :dataStall="stall" @open="openModalEdit(stall)" />
    </div>
    <div class="load-data" v-else>Mengambil Data Kedai...</div>

    <BaseModal :loading="isLoadingAdd" :modelValue="showModalAdd" @update:modelValue="showModalAdd = $event" @reset="resetFormAdd" @save="saveFormData" :width="'500px'">
      <template #title>
        Tambah Kedai
      </template>

      <template #form>
        <div class="form-group">
          <label for="name">Nama Kedai</label>
          <input v-model="formData.name" type="text" class="text-input" id="name" required/>
        </div>

        <div class="form-group">
          <label for="location">Lokasi Kedai</label>
          <input v-model="formData.location" type="text" class="text-input" id="location" required/>
        </div>

        <div class="form-group">
          <label for="address">Alamat Kedai</label>
          <textarea v-model="formData.address" class="text-input" id="address" required></textarea>
        </div>

        <div class="form-group">
          <label for="shift">Shift</label>
          <div v-for="(shift, index) in formData.shifts" :key="index" class="shift">
            <div>
              <label v-if="index == 0" for="start_time">Start</label>
              <input v-model="shift.start_time" type="time" class="text-input" :id="'start_time-' + index" />
            </div>
            <div>
              <label v-if="index == 0" for="finish_time">Finish</label>
              <input v-model="shift.finish_time" type="time" class="text-input" :id="'finish_time-' + index" />
            </div>
            <div class="pegawai">
              <label v-if="index == 0" for="number_of_workers">Pegawai</label>
              <div class="input-pegawai">
                <input v-model="shift.number_of_workers" type="number" class="text-input" :id="'number_of_workers-' + index" />
              </div>
            </div>
            <button v-if="index == 0" class="btn-rmv-shift-top" type="button" @click="removeShift(index)">x</button>
            <button v-if="index > 0" class="btn-rmv-shift" type="button" @click="removeShift(index)">x</button>
          </div>
        </div>

        <button class="btn-shift" type="button" @click="addShift">+ Add Shift</button>

        <div class="form-group file-upload-group">
          <label>Foto Kedai</label>
          <div class="upload-wrapper">
            <img v-if="previewFotoUrl" :src="previewFotoUrl" class="preview-avatar" alt="Preview" />
            <div class="file-input-area">
              <input
                type="file"
                id="employee-photo"
                style="display: none"
                accept="image/*"
                ref="fileInput"
                @change="handleFileChangeEdit"
              />
              <button
                type="button"
                class="file-btn"
                @click="handleFileUploadClick"
              >
                + {{ formDataEdit.fileName || 'Tambahkan File' }}
              </button>
              <span class="file-size-limit" :class="{ 'text-bold': formDataEdit.fileName }">
                {{ formDataEdit.fileName ? fileName : 'Maksimal file 1 MB' }}
              </span>
            </div>
          </div>
        </div>

      </template>
    </BaseModal>
    <BaseModal
      :loading="isLoadingAdd"
      :modelValue="showModalEdit"
      @update:modelValue="showModalEdit = $event"
      @reset="resetFormEdit"
      @save="saveFormDataEdit"
      :width="'500px'"
    >
      <template #title>
        {{ formDataEdit.id ? 'Edit Kedai' : 'Tambah Kedai' }}
      </template>
      <template #form>
        <div class="form-group">
          <label for="name">Nama Kedai</label>
          <input v-model="formDataEdit.name" type="text" class="text-input" id="name" required />
        </div>

        <div class="form-group">
          <label for="location">Lokasi Kedai</label>
          <input v-model="formDataEdit.location" type="text" class="text-input" id="location" required />
        </div>

        <div class="form-group">
          <label for="address">Alamat Kedai</label>
          <textarea v-model="formDataEdit.address" class="text-input" id="address" required></textarea>
        </div>

        <div class="form-group">
          <label for="shift">Shift</label>
          <div v-for="(shift, index) in formDataEdit.shifts" :key="index" class="shift">
            <div>
              <label v-if="index == 0" for="start_time">Start</label>
              <input v-model="shift.start_time" type="time" class="text-input" :id="'start_time-' + index" />
            </div>
            <div>
              <label v-if="index == 0" for="finish_time">Finish</label>
              <input v-model="shift.finish_time" type="time" class="text-input" :id="'finish_time-' + index" />
            </div>
            <div class="pegawai">
              <label v-if="index == 0" for="number_of_workers">Pegawai</label>
              <div class="input-pegawai">
                <input v-model="shift.number_of_workers" type="number" class="text-input" :id="'number_of_workers-' + index" />
              </div>
            </div>
            <button v-if="index == 0" class="btn-rmv-shift-top" type="button" @click="removeShiftEdit(index)">x</button>
            <button v-if="index > 0" class="btn-rmv-shift" type="button" @click="removeShiftEdit(index)">x</button>
          </div>
        </div>

        <button class="btn-shift" type="button" @click="addShiftEdit">+ Add Shift</button>

        <div class="form-group file-upload-group">
          <label>Foto Kedai</label>
          <div class="upload-wrapper">
            <img v-if="previewFotoUrl" :src="previewFotoUrl" class="preview-avatar" alt="Preview" />
            <div class="file-input-area">
              <input
                type="file"
                id="employee-photo"
                style="display: none"
                accept="image/*"
                ref="fileInput"
                @change="handleFileChange"
              />
              <button
                type="button"
                class="file-btn"
                @click="handleFileUploadClick"
              >
                + {{ fileName || 'Tambahkan File' }}
              </button>
              <span class="file-size-limit" :class="{ 'text-bold': fileName }">
                {{ fileName ? fileName : 'Maksimal file 1 MB' }}
              </span>
            </div>
          </div>
        </div>
      </template>
    </BaseModal>
  </main>
  <Toast v-if="showToast" :message="toastMessage" :type="toastType" @close="showToast = false" />
</template>

<style scoped>
.load-data{
  margin: auto;
  color: #ebe0ff;

}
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

  .input-pegawai input {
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
    cursor: pointer;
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
    white-space: nowrap;
  }
</style>
