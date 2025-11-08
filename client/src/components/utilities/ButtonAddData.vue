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
  background-color: orange;
  margin-bottom: 38px;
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
  position: absolute;
  right: 3%;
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
