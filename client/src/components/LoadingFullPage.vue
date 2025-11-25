<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="isVisible" class="loading-overlay" :style="overlayStyles">
        <div class="loading-content">
          <!-- Container spinner dengan efek glow -->
          <div class="spinner-wrapper">
            <div class="spinner-glow"></div>
            <SpinnerIcon
              :size="spinnerSize"
              :color="spinnerColor"
              class="spinner"
            />
          </div>

          <!-- Pesan loading (opsional) -->
          <p v-if="message" class="loading-message">
            {{ message }}
          </p>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue';
import SpinnerIcon from '@/components/utilities/IconSpinner.vue';

const props = defineProps({
  isVisible: {
    type: Boolean,
    required: true,
    default: false
  },
  message: {
    type: String,
    default: ''
  },
  spinnerColor: {
    type: String,
    default: '#ffffff'
  },
  spinnerSize: {
    type: Number,
    default: 80
  },
  backdropColor: {
    type: String,
    default: '#7152AD'
  },
  messageColor: {
    type: String,
    default: '#ffffff'
  }
});

const overlayStyles = computed(() => ({
  background: props.backdropColor
}));
</script>

<style scoped>
.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
}

.loading-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
  animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Wrapper spinner dengan efek glow */
.spinner-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Efek glow di belakang spinner */
.spinner-glow {
  position: absolute;
  width: 120px;
  height: 120px;
  background: radial-gradient(circle, rgba(167, 139, 250, 0.4) 0%, transparent 70%);
  border-radius: 50%;
  animation: pulse-glow 2s ease-in-out infinite;
}

/* Animasi pulse untuk glow */
@keyframes pulse-glow {
  0%, 100% {
    transform: scale(1);
    opacity: 0.6;
  }
  50% {
    transform: scale(1.2);
    opacity: 0.8;
  }
}

/* Spinner dengan drop shadow */
.spinner {
  position: relative;
  z-index: 1;
  filter: drop-shadow(0 0 10px rgba(167, 139, 250, 0.6));
}

/* Styling pesan loading */
.loading-message {
  margin: 0;
  font-size: 18px;
  font-weight: 500;
  text-align: center;
  max-width: 350px;
  line-height: 1.6;
  color: white;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  animation: pulse-text 2s ease-in-out infinite;
  letter-spacing: 0.5px;
}

/* Animasi pulse untuk teks */
@keyframes pulse-text {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

/* Transisi fade untuk overlay */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease, backdrop-filter 0.4s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  backdrop-filter: blur(0px);
}

/* Responsive untuk mobile */
@media (max-width: 768px) {
  .loading-message {
    font-size: 16px;
    max-width: 280px;
    padding: 0 20px;
  }

  .spinner-glow {
    width: 100px;
    height: 100px;
  }
}
</style>
