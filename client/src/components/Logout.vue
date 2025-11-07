<template>
  <Transition name="fade">
    <div v-if="show" class="overlay-backdrop" @click.self="$emit('close')">
      <div class="logout-dialog">
        <p class="dialog-title">Keluar dari Akun Anda?</p>

        <button class="logout-button" @click="$emit('confirm-logout')">Keluar</button>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { onMounted } from 'vue'

defineProps({
  show: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['close', 'confirm-logout'])

const loadPoppinsFont = () => {
  if (
    document.querySelector(
      'link[href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;800&display=swap"]',
    )
  ) {
    return
  }
  const link = document.createElement('link')
  link.href = 'https://fonts.googleapis.com/css2?family=Poppins:wght@500;800&display=swap'
  link.rel = 'stylesheet'
  document.head.appendChild(link)
}

onMounted(() => {
  loadPoppinsFont()
})
</script>

<style scoped>
.overlay-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  z-index: 100;
  font-family: 'Poppins', sans-serif;
  align-items: flex-end;
}

.logout-dialog {
  background: #ebe0ff;
  width: 100%;
  max-width: 420px;
  padding: 24px;
  box-sizing: border-box;
  border-radius: 30px 30px 0 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
  animation: slide-up 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.dialog-title {
  color: #2b264e;
  font-size: 16px;
  font-weight: 800;
  line-height: normal;
  text-align: center;
  margin: 0;
}

.logout-button {
  background: #363062;
  color: #ebe0ff;
  width: 100%;
  max-width: 371px;
  height: 42px;
  border: none;
  border-radius: 21px;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition:
    transform 0.1s ease,
    background-color 0.2s ease;
}

.logout-button:hover {
  background: #4a428a;
}

.logout-button:active {
  transform: scale(0.98);
}

@media (min-width: 768px) {
  .overlay-backdrop {
    align-items: flex-start;
  }

  .logout-dialog {
    max-width: none;
    width: 100%;
    border-radius: 0 0 0 0;
    flex-direction: row;
    justify-content: center;
    align-items: center;
    padding: 10px 30px;
    gap: 30px;
    animation: slide-down 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
  }

  .dialog-title {
    font-size: 16px;
  }

  .logout-button {
    width: auto;
    max-width: none;
    padding: 0 32px;
  }
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@keyframes slide-up {
  from {
    transform: translateY(100%);
  }
  to {
    transform: translateY(0);
  }
}

@keyframes slide-down {
  from {
    transform: translateY(-100%);
  }
  to {
    transform: translateY(0);
  }
}
</style>
