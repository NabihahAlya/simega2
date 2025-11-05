<script setup>
defineProps({
  title: {
    type: String,
    required: true,
  },
  subtitle: {
    type: String,
    required: true,
  },
})
</script>

<template>
  <div class="form-header">
    <h2 class="title">{{ title }}</h2>
    <p class="subtitle">{{ subtitle }}</p>
  </div>
</template>

<style scoped>
.form-header {
  width: 290px;
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.title {
  color: #ebe0ff;
  font-family: 'Poppins', sans-serif;
  font-size: 15px;
  font-weight: 700;
  line-height: normal;
  margin: 0;
}

.subtitle {
  color: #ebe0ff;
  font-family: 'Poppins', sans-serif;
  font-size: 12px;
  font-weight: 400;
  line-height: normal;
  margin: 0;
  opacity: 0.9;
}

@media (min-width: 768px) {
  .form-header {
    width: 100%;
    max-width: 400px;
  }

  .title {
    font-size: 18px;
  }

  .subtitle {
    font-size: 14px;
  }
}
</style>
