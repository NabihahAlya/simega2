<template v-if="!isLoading">
  <svg
    :width="size"
    :height="size"
    viewBox="0 0 24 24"
    xmlns="http://www.w3.org/2000/svg"
    :style="{ color: color }"
    class="spinner-icon"
  >
    <g :stroke="color || 'currentColor'" stroke-width="1">
      <circle
        cx="12"
        cy="12"
        r="9.5"
        fill="none"
        stroke-linecap="round"
        stroke-width="3"
      >
        <!-- Animasi untuk stroke-dasharray -->
        <animate
          attributeName="stroke-dasharray"
          calcMode="spline"
          dur="1.5s"
          keySplines="0.42,0,0.58,1;0.42,0,0.58,1;0.42,0,0.58,1"
          keyTimes="0;0.475;0.95;1"
          repeatCount="indefinite"
          values="0 150;42 150;42 150;42 150"
        />
        <!-- Animasi untuk stroke-dashoffset -->
        <animate
          attributeName="stroke-dashoffset"
          calcMode="spline"
          dur="1.5s"
          keySplines="0.42,0,0.58,1;0.42,0,0.58,1;0.42,0,0.58,1"
          keyTimes="0;0.475;0.95;1"
          repeatCount="indefinite"
          values="0;-16;-59;-59"
        />
      </circle>
      <!-- Animasi rotasi -->
      <animateTransform
        attributeName="transform"
        dur="2s"
        repeatCount="indefinite"
        type="rotate"
        values="0 12 12;360 12 12"
      />
    </g>
  </svg>
</template>

<script setup>
// Props untuk kustomisasi spinner
const props = defineProps({
  // Ukuran spinner dalam pixel
  size: {
    type: [Number, String],
    default: 80
  },
  // Warna spinner (gunakan 'currentColor' untuk inherit dari parent)
  color: {
    type: String,
    default: 'currentColor'
  }
});
</script>

<style scoped>
.spinner-icon {
  display: block;
}
</style>
