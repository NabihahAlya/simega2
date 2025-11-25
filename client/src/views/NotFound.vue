<!-- <template>
    <div class="sticker-wrapper">
      <StickerPeel
          :image-src="logo"
          :width="200"
          :rotate="30"
          :peelBackHoverPct="20"
          :peelBackActivePct="40"
          :shadow-intensity="0.6"
          :lighting-intensity="0.1"
          :initial-position="{ x: -100, y: 100 }"
      />
    </div>
  <!-- <ShinyText
    text="Just some shiny text!"
    :disabled="false"
    :speed="3"
    class-name="your-custom-class"
  />
</template>

<style scoped>
  .sticker-wrapper {
  width: 100vw;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  }

</style>

<script setup lang="ts">
  import ShinyText from "../components/utilities/ShinyText.vue";
  import StickerPeel from '../components/utilities/StickerPeel.vue';
  import logo from '../assets/logosimega.png';
</script> -->



<script setup>
import StickerPeel from '../components/utilities/StickerPeel.vue'
import logoImage from '@/assets/logosimega.png'
</script>

<template>
  <div class="relative h-screen w-full bg-purple-600">
    <StickerPeel
      :image-src="logoImage"
      :width="250"
      :rotate="15"
      :peel-direction="45"
      :shadow-intensity="0.3"
      :lighting-intensity="0.05"
      initial-position="center"
    />
  </div>
</template>
