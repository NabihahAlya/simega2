<template>
  <div class="error-container" ref="errorContainer">
    <!-- Background Animated Gears (Behind everything) -->
    <div class="background-gears">
      <div class="gear gear-bg-1">
        <div class="gear-tooth" v-for="n in 8" :key="n"></div>
        <div class="gear-center"></div>
      </div>
      <div class="gear gear-bg-2">
        <div class="gear-tooth" v-for="n in 6" :key="n"></div>
        <div class="gear-center"></div>
      </div>
      <div class="gear gear-bg-3">
        <div class="gear-tooth" v-for="n in 8" :key="n"></div>
        <div class="gear-center"></div>
      </div>

      <!-- Broken pieces -->
      <div class="broken-piece piece-1"></div>
      <div class="broken-piece piece-2"></div>

      <!-- Sparks -->
      <div class="spark spark-1"></div>
      <div class="spark spark-2"></div>
      <div class="spark spark-3"></div>
    </div>

    <!-- Background floating decorations -->
    <div class="bg-decoration decoration-1"></div>
    <div class="bg-decoration decoration-2"></div>
    <div class="bg-decoration decoration-3"></div>

    <!-- Main Error Content -->
    <div class="error-content">
      <div class="error-card">
        <h1 class="error-code">500</h1>
        <h2 class="error-title">Internal Server Error</h2>
        <p class="error-message">
          Oops! Something went wrong on our end. Our servers are experiencing technical difficulties.
        </p>
        <p class="error-description">
          We're working hard to fix the issue. Please try again in a few moments.
        </p>

        <!-- Support Section -->
        <div class="support-section">
          <p class="support-text">If the problem persists, contact support:</p>
          <a href="mailto:support@example.com" class="support-link">support@example.com</a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useLoading } from '@/services/useLoading';

const loading = useLoading()
loading.hide()
const errorContainer = ref(null);

const setViewportHeight = () => {
  const vh = window.innerHeight * 0.01;
  document.documentElement.style.setProperty('--vh', `${vh}px`);

  if (errorContainer.value) {
    errorContainer.value.style.setProperty('--vh', `${vh}px`);
  }
};

const debounce = (func, wait) => {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
};

const debouncedSetViewportHeight = debounce(setViewportHeight, 150);

const handleOrientationChange = () => {
  setTimeout(setViewportHeight, 100);
};

const handleVisibilityChange = () => {
  if (!document.hidden) {
    setViewportHeight();
  }
};

onMounted(() => {
  setViewportHeight();

  window.addEventListener('resize', debouncedSetViewportHeight);
  window.addEventListener('orientationchange', handleOrientationChange);
  window.addEventListener('visibilitychange', handleVisibilityChange);
  window.addEventListener('focus', setViewportHeight);
  window.addEventListener('blur', setViewportHeight);

  setTimeout(setViewportHeight, 300);
});

onUnmounted(() => {
  window.removeEventListener('resize', debouncedSetViewportHeight);
  window.removeEventListener('orientationchange', handleOrientationChange);
  window.removeEventListener('visibilitychange', handleVisibilityChange);
  window.removeEventListener('focus', setViewportHeight);
  window.removeEventListener('blur', setViewportHeight);
});
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Container with proper viewport height */
.error-container {
  min-height: 100dvh;
  min-height: calc(var(--vh, 1vh) * 100);
  min-height: 100vh;

  height: 100dvh;
  height: calc(var(--vh, 1vh) * 100);
  height: 100vh;

  display: flex;
  align-items: center;
  justify-content: center;
  background: #7152AD;
  position: relative;
  overflow: hidden;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 20px;
  width: 100%;
}

/* iOS Safari specific */
@supports (-webkit-touch-callout: none) {
  .error-container {
    min-height: -webkit-fill-available;
    height: -webkit-fill-available;
  }
}

/* Background Gears - Behind everything with low opacity */
.background-gears {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  opacity: 0.15;
  pointer-events: none;
}

.gear {
  position: absolute;
  border-radius: 50%;
  background: #fff;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

/* Gear positioned in corners/edges */
.gear-bg-1 {
  width: 180px;
  height: 180px;
  top: 5%;
  left: 5%;
  animation: rotateBroken 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.gear-bg-2 {
  width: 140px;
  height: 140px;
  bottom: 10%;
  right: 8%;
  animation: rotateReverse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.gear-bg-3 {
  width: 100px;
  height: 100px;
  top: 60%;
  right: 5%;
  animation: rotateJittery 2.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.gear-tooth {
  position: absolute;
  width: 20%;
  height: 38%;
  background: #fff;
  left: 50%;
  top: 0;
  transform-origin: 50% 100%;
  border-radius: 3px 3px 0 0;
}

.gear-bg-1 .gear-tooth:nth-child(1) { transform: translateX(-50%) rotate(0deg); }
.gear-bg-1 .gear-tooth:nth-child(2) { transform: translateX(-50%) rotate(45deg); }
.gear-bg-1 .gear-tooth:nth-child(3) { transform: translateX(-50%) rotate(90deg); }
.gear-bg-1 .gear-tooth:nth-child(4) { transform: translateX(-50%) rotate(135deg); }
.gear-bg-1 .gear-tooth:nth-child(5) { transform: translateX(-50%) rotate(180deg); }
.gear-bg-1 .gear-tooth:nth-child(6) { transform: translateX(-50%) rotate(225deg); }
.gear-bg-1 .gear-tooth:nth-child(7) { transform: translateX(-50%) rotate(270deg); }
.gear-bg-1 .gear-tooth:nth-child(8) { transform: translateX(-50%) rotate(315deg); }

.gear-bg-2 .gear-tooth:nth-child(1) { transform: translateX(-50%) rotate(0deg); }
.gear-bg-2 .gear-tooth:nth-child(2) { transform: translateX(-50%) rotate(60deg); }
.gear-bg-2 .gear-tooth:nth-child(3) { transform: translateX(-50%) rotate(120deg); }
.gear-bg-2 .gear-tooth:nth-child(4) { transform: translateX(-50%) rotate(180deg); }
.gear-bg-2 .gear-tooth:nth-child(5) { transform: translateX(-50%) rotate(240deg); }
.gear-bg-2 .gear-tooth:nth-child(6) { transform: translateX(-50%) rotate(300deg); }

.gear-bg-3 .gear-tooth:nth-child(1) { transform: translateX(-50%) rotate(0deg); }
.gear-bg-3 .gear-tooth:nth-child(2) { transform: translateX(-50%) rotate(45deg); }
.gear-bg-3 .gear-tooth:nth-child(3) { transform: translateX(-50%) rotate(90deg); }
.gear-bg-3 .gear-tooth:nth-child(4) { transform: translateX(-50%) rotate(135deg); }
.gear-bg-3 .gear-tooth:nth-child(5) { transform: translateX(-50%) rotate(180deg); }
.gear-bg-3 .gear-tooth:nth-child(6) { transform: translateX(-50%) rotate(225deg); }
.gear-bg-3 .gear-tooth:nth-child(7) { transform: translateX(-50%) rotate(270deg); }
.gear-bg-3 .gear-tooth:nth-child(8) { transform: translateX(-50%) rotate(315deg); }

.gear-center {
  position: absolute;
  width: 40%;
  height: 40%;
  background: rgba(102, 126, 234, 0.5);
  border-radius: 50%;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.2);
}

/* Broken pieces */
.broken-piece {
  position: absolute;
  width: 25px;
  height: 25px;
  background: #fff;
  border-radius: 3px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
}

.piece-1 {
  top: 15%;
  left: 25%;
  animation: fallPiece1 2s ease-in-out infinite;
}

.piece-2 {
  bottom: 20%;
  right: 20%;
  animation: fallPiece2 2.5s ease-in-out infinite;
}

/* Sparks */
.spark {
  position: absolute;
  width: 4px;
  height: 4px;
  background: #ffd700;
  border-radius: 50%;
  box-shadow: 0 0 8px #ffd700;
}

.spark-1 {
  top: 20%;
  left: 18%;
  animation: sparkle 1.5s ease-in-out infinite;
}

.spark-2 {
  bottom: 25%;
  right: 15%;
  animation: sparkle 1.8s ease-in-out infinite 0.3s;
}

.spark-3 {
  top: 65%;
  right: 12%;
  animation: sparkle 1.3s ease-in-out infinite 0.6s;
}

/* Animations */
@keyframes rotateBroken {
  0%, 100% { transform: rotate(0deg); }
  25% { transform: rotate(90deg); }
  30% { transform: rotate(85deg); }
  35% { transform: rotate(92deg); }
  50% { transform: rotate(180deg); }
  75% { transform: rotate(270deg); }
}

@keyframes rotateReverse {
  0%, 100% { transform: rotate(0deg); }
  50% { transform: rotate(-180deg); }
}

@keyframes rotateJittery {
  0%, 100% { transform: rotate(0deg); }
  20% { transform: rotate(72deg) scale(1.05); }
  40% { transform: rotate(144deg); }
  60% { transform: rotate(216deg) scale(0.95); }
  80% { transform: rotate(288deg); }
}

@keyframes fallPiece1 {
  0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 1; }
  50% { transform: translate(15px, 60px) rotate(180deg); opacity: 0.4; }
}

@keyframes fallPiece2 {
  0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 1; }
  50% { transform: translate(-12px, 55px) rotate(-140deg); opacity: 0.4; }
}

@keyframes sparkle {
  0%, 100% { opacity: 0; transform: scale(0); }
  50% { opacity: 1; transform: scale(1.5); }
}

/* Background Decorations */
.bg-decoration {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.08);
  animation: float 20s ease-in-out infinite;
  pointer-events: none;
  z-index: 1;
}

.decoration-1 {
  width: 250px;
  height: 250px;
  top: 8%;
  right: 10%;
  animation-delay: 0s;
}

.decoration-2 {
  width: 180px;
  height: 180px;
  bottom: 12%;
  left: 8%;
  animation-delay: 3s;
}

.decoration-3 {
  width: 120px;
  height: 120px;
  top: 50%;
  left: 5%;
  animation-delay: 6s;
}

@keyframes float {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  33% { transform: translate(25px, -25px) rotate(120deg); }
  66% { transform: translate(-18px, 18px) rotate(240deg); }
}

/* Main Error Content */
.error-content {
  position: relative;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  max-width: 650px;
  max-height: 100%;
}

/* Error Card - Main Focus */
.error-card {
  background: rgba(255, 255, 255, 0.98);
  padding: 45px 40px;
  border-radius: 24px;
  box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
  backdrop-filter: blur(10px);
  text-align: center;
  animation: fadeInUp 0.8s ease-out;
  width: 100%;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.error-code {
  font-size: 90px;
  font-weight: 800;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 12px;
  line-height: 1;
  letter-spacing: -2px;
}

.error-title {
  font-size: 28px;
  color: #2d3748;
  margin-bottom: 18px;
  font-weight: 700;
  letter-spacing: -0.5px;
}

.error-message {
  font-size: 17px;
  color: #4a5568;
  margin-bottom: 12px;
  line-height: 1.6;
}

.error-description {
  font-size: 15px;
  color: #718096;
  margin-bottom: 28px;
  line-height: 1.6;
}

/* Support Section */
.support-section {
  padding-top: 22px;
  border-top: 1px solid #e2e8f0;
}

.support-text {
  font-size: 14px;
  color: #718096;
  margin-bottom: 8px;
}

.support-link {
  color: #667eea;
  text-decoration: none;
  font-weight: 600;
  font-size: 16px;
  transition: all 0.3s ease;
  display: inline-block;
  -webkit-tap-highlight-color: transparent;
}

.support-link:hover {
  color: #764ba2;
  text-decoration: underline;
  transform: translateY(-1px);
}

/* Responsive Design */

/* Tablet */
@media (max-width: 768px) {
  .error-container {
    padding: 15px;
  }

  .error-content {
    overflow-y: auto;
    max-height: 100%;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.5) transparent;
  }

  .error-content::-webkit-scrollbar {
    width: 5px;
  }

  .error-content::-webkit-scrollbar-track {
    background: transparent;
  }

  .error-content::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 3px;
  }

  .error-card {
    padding: 40px 30px;
  }

  .error-code {
    font-size: 75px;
  }

  .error-title {
    font-size: 24px;
  }

  .error-message {
    font-size: 16px;
  }

  .error-description {
    font-size: 14px;
  }

  .gear-bg-1 {
    width: 140px;
    height: 140px;
  }

  .gear-bg-2 {
    width: 110px;
    height: 110px;
  }

  .gear-bg-3 {
    width: 80px;
    height: 80px;
  }
}

/* Mobile */
@media (max-width: 480px) {
  .error-container {
    padding: 10px;
  }

  .error-card {
    padding: 35px 25px;
    border-radius: 20px;
  }

  .error-code {
    font-size: 65px;
    margin-bottom: 10px;
  }

  .error-title {
    font-size: 22px;
    margin-bottom: 15px;
  }

  .error-message {
    font-size: 15px;
    margin-bottom: 10px;
  }

  .error-description {
    font-size: 14px;
    margin-bottom: 24px;
  }

  .support-section {
    padding-top: 18px;
  }

  .support-text {
    font-size: 13px;
  }

  .support-link {
    font-size: 15px;
  }

  .gear-bg-1 {
    width: 100px;
    height: 100px;
  }

  .gear-bg-2 {
    width: 80px;
    height: 80px;
  }

  .gear-bg-3 {
    width: 60px;
    height: 60px;
  }

  .bg-decoration {
    opacity: 0.5;
  }
}

/* Landscape mode for mobile */
@media (max-height: 500px) and (orientation: landscape) {
  .error-card {
    padding: 25px 30px;
  }

  .error-code {
    font-size: 55px;
    margin-bottom: 8px;
  }

  .error-title {
    font-size: 20px;
    margin-bottom: 12px;
  }

  .error-message,
  .error-description {
    font-size: 13px;
    margin-bottom: 10px;
  }

  .support-section {
    padding-top: 15px;
  }

  .gear-bg-1,
  .gear-bg-2,
  .gear-bg-3 {
    display: none;
  }
}

/* Very small screens */
@media (max-width: 360px) {
  .error-card {
    padding: 30px 20px;
  }

  .error-code {
    font-size: 55px;
  }

  .error-title {
    font-size: 20px;
  }
}
</style>
