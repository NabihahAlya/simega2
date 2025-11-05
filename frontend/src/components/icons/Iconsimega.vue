<template>
  <header>
    <img class="logo" src="@/assets/logosimega.png" alt="Simega Logo" />
    <span class="logo-text">SIMEGA</span>
  </header>
</template>

<script setup></script>

<style scoped>
header {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-top: 10vh;
}

.logo {
  width: 70px;
  height: auto;
}

.logo-text {
  font-size: 2rem;
  font-weight: 800;
  color: #2b264e;
  font-family: 'Poppins', sans-serif;
}

@media (min-width: 350px) {
  .logo {
    width: 100px;
  }
  .logo-text {
    font-size: 2.2rem;
  }
}

@media (min-width: 768px) {
  .logo {
    width: 200px;
  }
  .logo-text {
    font-size: 2.8rem;
  }
}

@media (min-width: 1024px) {
  header {
    margin-top: 0;
  }

  .logo {
    width: 220px;
  }
  .logo-text {
    font-size: 4rem;
  }
}
</style>
