<script setup>
import TitlePage from '@/components/utilities/TitlePage.vue'
import { useLoading } from '@/services/useLoading'
const loading = useLoading()
loading.hide()
</script>

<template>
 <main class="layout">
    <TitlePage>Beranda</TitlePage>
    <div class="scrollable-content">
    </div>
  </main>
</template>
