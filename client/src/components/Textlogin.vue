<script setup>
import { RouterLink } from 'vue-router'

defineProps({
  to: {
    type: String,
    default: '#',
  },
})
</script>

<template>
  <RouterLink :to="to" class="text-link"> <slot /> </RouterLink>
</template>

<style scoped>
.text-link {
  font-family: 'Poppins', sans-serif;
  font-weight: 300;
  font-size: 14px;
  color: #ebe0ff;

  text-decoration: none;
  opacity: 0.8;
  transition: all 0.2s ease;
}

.text-link:hover {
  opacity: 1;
  text-decoration: underline;
}
</style>
