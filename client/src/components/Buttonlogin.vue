<script setup>
import { ref, defineExpose } from 'vue'

const buttonRef = ref(null)
defineProps({
  fullWidth: {
    type: Boolean,
    default: false,
  },
})
defineExpose({
  blur: () => buttonRef.value?.blur(),
})
</script>

<template>
  <button class="primary-button" :class="{ 'full-width': fullWidth }" ref="buttonRef">
    <slot />
  </button>
</template>

<style scoped>
.primary-button {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 51px; 
  border-radius: 20px;
  background: #ebe0ff; 
  color: #2b264e;
  font-family: 'Poppins', sans-serif;
  font-size: 15px;
  font-weight: 400;
  border: none;
  cursor: pointer;
  transition: background 0.3s ease; 
  padding: 0 1.5rem; 
  box-sizing: border-box;
}

.primary-button:hover {
  background: #d2c2f1; 
  transform: scale(0.93);
}

.primary-button.full-width {
  width: 100%;
  max-width: 400px;
}

.primary-button:active {
  background: #ebe0ff !important; 
  transform: none !important; 
  box-shadow: none !important;
  outline: none !important;
}

.primary-button:focus,
.primary-button:focus-visible {
  background: #ebe0ff !important;
  transform: none !important;
  outline: none !important;
  box-shadow: none !important;
}
</style>
