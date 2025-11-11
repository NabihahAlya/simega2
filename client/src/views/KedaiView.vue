<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import ButtonAddData from '../components/utilities/ButtonAddData.vue'
import FrameStall from './Kedai/FrameStall.vue'
</script>

<template>
  <main class="layout">
    <TitlePage>Kedai</TitlePage>
    <ButtonAddData />
    <div class="scrollable-content">
      <FrameStall />
      <FrameStall />
      <FrameStall />
      <FrameStall />
      <FrameStall />
      <FrameStall />
      <FrameStall />
    </div>
  </main>
</template>
