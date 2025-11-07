<script setup>
defineProps({
  fullWidth: {
    type: Boolean,
    default: false,
  },
})
</script>

<template>
  <button class="primary-button" :class="{ 'full-width': fullWidth }">
    <slot />
  </button>
</template>

<style scoped>
.primary-button {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 51px; /* sama seperti .input-wrapper */
  border-radius: 20px;
  background: #ebe0ff; /* Warna dasar tombol */
  color: #2b264e;
  font-family: 'Poppins', sans-serif;
  font-size: 15px;
  font-weight: 400;
  border: none;
  cursor: pointer;
  transition: background 0.3s ease; /* Ubah transisi agar hanya background yang dianimasikan */
  padding: 0 1.5rem; /* biar seimbang kiri-kanan seperti input */
  box-sizing: border-box;
}

.primary-button:hover {
  background: #d4c5f0; /* <-- Warna background yang sedikit lebih gelap saat di-hover */
  /* #ebe0ff (asli) -> #d4c5f0 (lebih gelap sedikit) */
}

.primary-button.full-width {
  width: 100%;
  max-width: 400px;
}
</style>
