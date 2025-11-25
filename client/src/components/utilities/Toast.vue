<script setup>
import { onMounted, onUnmounted } from 'vue'

const props = defineProps({
  message: String,
  type: {
    type: String,
    default: 'success'
  }
})

const emit = defineEmits(['close'])
onMounted(() => {
  const timer = setTimeout(() => {
    emit('close')
  }, 3000)
  
  onUnmounted(() => clearTimeout(timer))
})
</script>

<template>
  <div class="toast-container" :class="type">
    <div class="icon">
      <svg v-if="type === 'success'" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#2ECC71"/>
      </svg>
      <svg v-else width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 0C4.47 0 0 4.47 0 10C0 15.53 4.47 20 10 20C15.53 20 20 15.53 20 10C20 4.47 15.53 0 10 0ZM15 13.59L13.59 15L10 11.41L6.41 15L5 13.59L8.59 10L5 6.41L6.41 5L10 8.59L13.59 5L15 6.41L11.41 10L15 13.59Z" fill="#E74C3C"/>
      </svg>
    </div>
    <span class="message">{{ message }}</span>
  </div>
</template>

<style scoped>
.toast-container {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999; /* Paling depan */
  background: #ffffff;
  padding: 12px 20px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.15);
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 250px;
  font-family: 'Poppins', sans-serif;
  animation: slideIn 0.3s ease-out;
  border-left: 5px solid;
}

.toast-container.success {
  border-left-color: #2ECC71;
}

.toast-container.error {
  border-left-color: #E74C3C;
}

.message {
  font-size: 14px;
  color: #333;
  font-weight: 500;
}

@keyframes slideIn {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}
</style>