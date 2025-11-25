<script setup>
import IconAdd from './IconAdd.vue'
</script>

<template>
  <div class="container">
    <button class="container-btn-add" type="button" aria-label="Tambah Data">
      <span>Tambah Data</span>
      <IconAdd />
    </button>
  </div>
</template>

<style scoped>
.container{
  margin-bottom: 0.1rem;
  display: flex;
  justify-content: flex-end; /* Mendorong semua anak ke kanan */
  padding-right: 3%; /* Ganti 'right: 3%' jadi padding */
}
.container-btn-add {
  font-size: 12px;
  background-color: #EBE0FF;
  display: flex;
  align-items: center;
  padding: 6px 8px;
  border: none;
  color: #7152AD;
  border-radius: 20px;
}

.container-btn-add:hover {
  cursor: pointer;
  filter: brightness(0.98);
}

.container-btn-add:focus {
  outline: 2px solid #7a5af8;
  outline-offset: 2px;
}
</style>
