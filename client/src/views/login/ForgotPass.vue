<script setup>
import { RouterLink, RouterView } from 'vue-router'
import Simega from '@/components/icons/Iconsimega.vue'
import Input from '@/components/Input.vue'
import Button from '@/components/Buttonlogin.vue'
import Text from '@/components/Textlogin.vue'
import Header from '@/components/FormHeader.vue'
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import apiFetch from '@/services/api.js'
import IconSpinner from '@/components/utilities/IconSpinner.vue'
const form = reactive({
  email: '',
})
const router = useRouter()
const errorMessage = ref(null)
const isLoading = ref(null)

async function handleForgotPw() {
  try {
    errorMessage.value = null
    isLoading.value = true
    const data = await apiFetch('/api/forgot-pw', {
      method: 'POST',
      body: JSON.stringify(form),
    })
    sessionStorage.setItem('email_for_reset', form.email)
    isLoading.value = null
    sessionStorage.setItem('from_forgot_password', 'true')
    router.push('/verifikasi')
  } catch (error) {
    errorMessage.value = error.message
  }
}
</script>

<template>
  <header>
    <Simega />
  </header>

  <form class="login-form" @submit.prevent="handleForgotPw">
    <Header
      title="Lupa Password ?"
      subtitle="Tidak perlu khawatir! Masukkan email terdaftar Anda untuk menerima OTP"
    />
    <p v-show="errorMessage" class="error-message">
      {{ errorMessage }}
    </p>
    <IconSpinner v-show="!errorMessage && isLoading" class="icon-spinner"></IconSpinner>

    <Input v-model="form.email" label="Email" type="email" :required="true">
      <template #icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36" fill="none">
          <path
            d="M24 0H2.66667C1.2 0 0.0133333 1.2 0.0133333 2.66667L0 18.6667C0 20.1333 1.2 21.3333 2.66667 21.3333H24C25.4667 21.3333 26.6667 20.1333 26.6667 18.6667V2.66667C26.6667 1.2 25.4667 0 24 0ZM24 5.33333L13.3333 12L2.66667 5.33333V2.66667L13.3333 9.33333L24 2.66667V5.33333Z"
            fill="#2B264E"
            transform="translate(4.5, 7)"
          />
        </svg>
      </template>
    </Input>
    <Button type="submit">Kirim</Button>
    <Text to="/">Kembali ke Halaman Login</Text>
  </form>
</template>

<style scoped>
.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  align-items: center;
  margin-top: 25vh;
}

.icon-spinner {
  width: 40px;
  margin-top: 0px;
  margin-bottom: 0px;
  padding: 0px;
}
</style>
