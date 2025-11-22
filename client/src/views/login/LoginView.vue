<script setup>
import { reactive, ref } from 'vue'
import apiFetch from '@/services/api.js'
import { useRouter } from 'vue-router'
import IconSpinner from '@/components/utilities/IconSpinner.vue'
import { useLoading } from '@/services/useLoading'
const loading = useLoading()
const router = useRouter()
const passwordInput = ref(null)
const loginButton = ref(null)
const errorMessage = ref(null)
const isLoading = ref(null)
const form = reactive({
  email: '',
  password: '',
})

async function handleLogin() {
  try {
    errorMessage.value = null
    isLoading.value = true
    const data = await apiFetch('/api/login', {
      method: 'POST',
      body: JSON.stringify(form),
    })
    isLoading.value = null
    localStorage.setItem('token', data.token)
    router.push('/home').then(() => {
        window.location.reload();
        loading.show()
      });
  } catch (error) {
    console.log(error.status)
    console.error('Login gagal:', error.message)
    errorMessage.value = error.message
    isLoading.value = null
    if (loginButton.value) {
      setTimeout(() => {
        loginButton.value.blur()
      }, 50)
    }
  }
}
import Simega from '@/components/icons/Iconsimega.vue'
import Input from '@/components/Input.vue'
import Button from '@/components/Buttonlogin.vue'
import Text from '@/components/Textlogin.vue'
</script>

<template>
  <header>
    <Simega />
  </header>

  <form class="login-form" @submit.prevent="handleLogin">
    <p v-show="errorMessage" class="error-message">{{ errorMessage }}</p>
    <IconSpinner v-show="!errorMessage && isLoading"  class="icon-spinner"/>
    <Input v-model="form.email" label="Email" @keypress.enter.prevent="passwordInput.focus()" :required="true" />
    <Input v-model="form.password" label="Password" type="password" ref="passwordInput" :required="true">
      <template #icon>
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="38"
          height="38"
          viewBox="0 0 38 38"
          fill="none"
        >
          <path
            d="M9.49998 34.8333C8.62915 34.8333 7.88392 34.5235 7.26431 33.9039C6.6447 33.2843 6.33437 32.5385 6.33331 31.6666V15.8333C6.33331 14.9625 6.64365 14.2173 7.26431 13.5976C7.88498 12.978 8.6302 12.6677 9.49998 12.6666H11.0833V9.49998C11.0833 7.3097 11.8555 5.44295 13.3997 3.89973C14.944 2.35651 16.8108 1.58437 19 1.58331C21.1892 1.58226 23.0565 2.3544 24.6018 3.89973C26.1471 5.44506 26.9188 7.31181 26.9166 9.49998V12.6666H28.5C29.3708 12.6666 30.1166 12.977 30.7372 13.5976C31.3579 14.2183 31.6677 14.9635 31.6666 15.8333V31.6666C31.6666 32.5375 31.3568 33.2832 30.7372 33.9039C30.1176 34.5246 29.3719 34.8344 28.5 34.8333H9.49998ZM9.49998 31.6666H28.5V15.8333H9.49998V31.6666ZM19 26.9166C19.8708 26.9166 20.6166 26.6068 21.2372 25.9872C21.8579 25.3676 22.1677 24.6219 22.1666 23.75C22.1656 22.8781 21.8558 22.1329 21.2372 21.5143C20.6187 20.8958 19.8729 20.5854 19 20.5833C18.127 20.5812 17.3818 20.8915 16.7643 21.5143C16.1468 22.1371 15.8365 22.8823 15.8333 23.75C15.8301 24.6176 16.1405 25.3634 16.7643 25.9872C17.3881 26.6111 18.1334 26.9209 19 26.9166ZM14.25 12.6666H23.75V9.49998C23.75 8.18054 23.2882 7.05901 22.3646 6.1354C21.441 5.21179 20.3194 4.74998 19 4.74998C17.6805 4.74998 16.559 5.21179 15.6354 6.1354C14.7118 7.05901 14.25 8.18054 14.25 9.49998V12.6666Z"
            fill="#2B264E"
          />
        </svg>
      </template>
    </Input>
    <Button type="submit" ref="loginButton">Masuk</Button>

    <Text to="/resetpassword">Lupa Password?</Text>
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


