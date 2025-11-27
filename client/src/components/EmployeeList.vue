<script setup>
import { RouterLink } from 'vue-router'
import { ref } from 'vue'

defineProps({
  pegawaiList: {
    type: Array,
    required: true,
  },
  isSelectionMode: {
    type: Boolean,
    default: false,
  },
})

const isLoading = ref(false)
const emit = defineEmits(['employee-selected'])
</script>

<template>
  <div class="page-container">
    <div class="pegawai-list">
      <div id="text" v-if="isLoading">Loading data...</div>

      <template
        v-else
        v-for="pegawai in pegawaiList"
        :key="pegawai.id"
        @click="$emit('employee-selected', pegawai)"
      >
        <RouterLink v-if="!isSelectionMode" :to="'/pegawai/' + pegawai.user_id">
          <div class="pegawai-card">
            <img :src="pegawai.image_url" alt="Foto Pegawai" class="avatar" />
            <div class="info">
              <div class="nama">{{ pegawai.user.name }}</div>

              <div class="id">Id: {{ pegawai.user_id }}</div>
            </div>

            <div class="status">{{ pegawai.status }}</div>
          </div>
        </RouterLink>

        <div v-else class="pegawai-card clickable-selection" @click="$emit('employee-selected', pegawai)">
          <img :src="pegawai.image_url" alt="Foto Pegawai" class="avatar" />
          <div class="info">
            <div class="nama">{{ pegawai.user.name }}</div>

            <div class="id">Id: {{ pegawai.user_id }}</div>
          </div>

          <div class="status">{{ pegawai.status }}</div>
        </div>
      </template>
    </div>
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,800;1,400&display=swap');
#text {
  color: #ebe0ff;
}

.page-container {
  width: 100%;
  padding: 0 20px;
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
  margin: 0 auto;
}

.pegawai-card:hover {
  background: #d2c2f1;
  transform: scale(0.99);
}

@media (min-width: 768px) {
  .pegawai-list {
    max-width: 90%;
    gap: 16px;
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

  .profile-name {
    font-size: 18px;
  }
}

@media (min-width: 1024px) {
  .pegawai-list {
    max-width: 85%;
    margin: 0 auto;
    overflow: hidden;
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
}
</style>
