<script setup>
import { useRouter } from 'vue-router'
const router = useRouter()

const emit = defineEmits(['toggle-sidebar', 'toggle-logout', ])
defineProps({
  isOpen: Boolean,
})

function handleMenuClick() {
  emit('toggle-sidebar')
}

function handleLogoutClick() {
  emit('toggle-logout')
}
</script>

<template>
  <div class="header-wrapper" :class="{ 'sidebar-is-open': isOpen }">
    <header class="app-header">
      <button class="icon-button hamburger" @click="handleMenuClick">
        <svg
          width="28"
          height="27"
          viewBox="0 0 24 24"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M3 18H21V16H3V18ZM3 13H21V11H3V13ZM3 6V8H21V6H3Z" fill="currentColor" />
        </svg>
      </button>

      <div class="logo-container">
        <img src="@/assets/logosimega.png" alt="Simega Logo" class="logo-image" />
        <span class="logo-text">SIMEGA</span>
      </div>

      <button class="icon-button logout" @click="handleLogoutClick">
        <svg
          width="25"
          height="21"
          viewBox="0 0 25 21"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            d="M18.75 4.66667L16.9875 6.31167L20.2125 9.33333H7.5V11.6667H20.2125L16.9875 14.6767L18.75 16.3333L25 10.5M2.5 2.33333H12.5V0H2.5C1.125 0 0 1.05 0 2.33333V18.6667C0 19.95 1.125 21 2.5 21H12.5V18.6667H2.5V2.33333Z"
            fill="#EBE0FF"
          />
        </svg>
      </button>
    </header>

    <div class="header-divider"></div>
  </div>
</template>

<style scoped>
.header-wrapper {
  width: 100%;
  box-sizing: border-box;

  position: sticky;
  top: 0;
  z-index: 90;
}

.app-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  max-width: 500px;
  margin: 0 auto;
  padding: 8px 16px;
  box-sizing: border-box;
  height: 55px;
}

.icon-button {
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.icon-button.hamburger svg {
  width: 28px;
  height: 27px;
}

.icon-button.logout svg {
  width: 25px;
  height: 21px;
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 8px;
}

.logo-image {
  width: 40px;
  height: 35px;
  object-fit: contain;
}

.logo-text {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: 20px;
  color: #2b264e;
  line-height: normal;
}

.header-divider {
  width: 100%;
  max-width: 500px;
  margin: 0 auto;
  height: 2px;
  background: rgba(235, 224, 255, 0.5);
}

.icon-button.hamburger {
  color: #ebe0ff;
}

@media (min-width: 768px) {
  .header-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
  }

  .app-header,
  .header-divider {
    max-width: 100%;
  }

  .app-header {
    height: 60px;
    padding: 12px 24px;
  }

  .logo-text {
    font-size: 22px;
  }

  .icon-button.hamburger {
    color: #2b264e;
    z-index: 10;
  }

  .icon-button.hamburger svg {
    width: 30px;
    height: 30px;
  }

  .icon-button.logout svg {
    width: 28px;
    height: 24px;
  }

  .logo-image {
    width: 45px;
    height: 40px;
  }
}
</style>
