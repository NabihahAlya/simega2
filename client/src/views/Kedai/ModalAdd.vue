<template>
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

      </template>
  </BaseModal>
</template>
