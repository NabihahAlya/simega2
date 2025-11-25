<script setup>
import Simega from '@/components/icons/Iconsimega.vue'
import Button from '@/components/Buttonlogin.vue'
import Text from '@/components/Textlogin.vue'
import Header from '@/components/FormHeader.vue'
import IconSpinner from '@/components/utilities/IconSpinner.vue'
import { ref, computed, onMounted, nextTick } from 'vue'
import { useRouter } from 'vue-router'
import apiFetch from '@/services/api.js'

const errorMessage = ref(null)
const isLoading = ref(false)
const isResending = ref(false)
const router = useRouter()
const otp = ref(['', '', '', ''])
const inputRefs = ref([])
const countdown = ref(60)
const timerActive = ref(true)
let timerInterval = null
const isLoadingRequest = ref(null)
let fromForgotPassword = sessionStorage.getItem('from_forgot_password')
let timer = sessionStorage.getItem('timer')

const handleInput = (event, index) => {
  const value = event.target.value
  if (value.length === 1 && index < 3) {
    inputRefs.value[index + 1].focus()
  }
}

const handleKeyDown = (event, index) => {
  const key = event.key
  if (key === 'Backspace' && otp.value[index] === '' && index > 0) {
    event.preventDefault()
    inputRefs.value[index - 1].focus()
  }
  if (key === 'ArrowLeft' && index > 0) {
    inputRefs.value[index - 1].focus()
  }
  if (key === 'ArrowRight' && index < 3) {
    inputRefs.value[index + 1].focus()
  }
  if (
    !/^\d$/.test(key) &&
    key !== 'Backspace' &&
    key !== 'ArrowLeft' &&
    key !== 'ArrowRight' &&
    key !== 'Tab' &&
    !event.metaKey &&
    !event.ctrlKey
  ) {
    event.preventDefault()
  }
}

const handlePaste = (event) => {
  event.preventDefault()
  const pasteData = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '')
  if (pasteData.length > 0) {
    for (let i = 0; i < 4; i++) {
      if (pasteData[i]) {
        otp.value[i] = pasteData[i]
      }
    }
    const lastFilledIndex = Math.min(pasteData.length - 1, 3)
    inputRefs.value[lastFilledIndex].focus()
  }
}

const kodeOTP = computed(() => otp.value.join(''))

const startTimer = () => {
  if (timerInterval) {
    clearInterval(timerInterval)
  }
  if (fromForgotPassword != 'null'){
    timerActive.value = true
    countdown.value = 60
    fromForgotPassword = null
    sessionStorage.setItem('from_forgot_password', null)
    timerInterval = setInterval(() => {
      if (countdown.value > 0) {
        sessionStorage.setItem('timer', countdown.value--)
      } else {
        timerActive.value = false
        clearInterval(timerInterval)
        timerInterval = null
        sessionStorage.setItem('timer', null)
      }
    }, 1000)
  } else if(timer != 'null'){
    countdown.value = sessionStorage.getItem('timer') - 2
    timerInterval = setInterval(() => {
      if (countdown.value > 0) {
        sessionStorage.setItem('timer', countdown.value--)
      } else {
        timerActive.value = false
        clearInterval(timerInterval)
        timerInterval = null
        sessionStorage.setItem('timer', null)
      }
    }, 1000)
  }
   else{
    timerActive.value = false
    clearInterval(timerInterval)
    timerInterval = null
    sessionStorage.setItem('timer', null)
  }

}

async function resendOTP() {
  sessionStorage.setItem('from_forgot_password', true)
  fromForgotPassword = sessionStorage.getItem('from_forgot_password', true)
  if (timerActive.value || isResending.value) return
  isResending.value = true
  errorMessage.value = null
  try {
    const email = sessionStorage.getItem('email_for_reset')
    isLoadingRequest.value = true
    await apiFetch('/api/forgot-pw', {
      method: 'POST',
      body: JSON.stringify({ email: email }),
    })
    isLoadingRequest.value = null
    startTimer()
  } catch (error) {
    errorMessage.value = 'Gagal mengirim ulang OTP. Coba periksa koneksi atau email.'
  } finally {
    isResending.value = false
  }
}

onMounted(() => {
  startTimer()
})

async function verifyCode() {
  if (isLoading.value) return
  isLoading.value = true
  errorMessage.value = null

  // PERBAIKAN: Menunggu satu siklus update untuk memastikan kodeOTP.value terbaru
  await nextTick()

  try {
    const email = sessionStorage.getItem('email_for_reset')

    if (kodeOTP.value.length !== 4) {
      throw new Error('Kode OTP harus 4 digit.')
    }
    if (!email) {
      router.push('/login')
      return
    }
    isLoadingRequest.value = true

    await apiFetch('/api/verify-otp', {
      method: 'POST',
      body: JSON.stringify({
        email: email,
        otp: kodeOTP.value,
      }),
    })
    isLoadingRequest.value = null

    sessionStorage.setItem('verified_otp', kodeOTP.value)
    router.push('/pass')
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <header>
    <Simega />
  </header>
  <div class="login-form">
    <Header
      title="Verifikasi Kode OTP"
      subtitle="Masukkan kode yang kamu terima melalui email"
    ></Header>
    <p v-show="errorMessage" class="error-message">{{ errorMessage }}</p>
    <IconSpinner v-show="!errorMessage && isLoadingRequest" class="icon-spinner"></IconSpinner>

    <div class="otp-container">
      <input
        v-for="index in 4"
        :key="index"
        :ref="(el) => (inputRefs[index - 1] = el)"
        v-model="otp[index - 1]"
        :id="'otp-' + (index - 1)"
        type="text"
        inputmode="numeric"
        maxlength="1"
        class="otp-input"
        @input="handleInput($event, index - 1)"
        @keydown="handleKeyDown($event, index - 1)"
        @paste="index === 1 ? handlePaste($event) : null"
      />
    </div>
    <Text>
      <p v-if="timerActive" class="timer-text">Kirim ulang kode dalam {{ countdown }} detik</p>
      <p v-else class="timer-text">
        Tidak menerima kode?
        <span @click="resendOTP" :disabled="isResending" class="resend-link">
          {{ isResending ? 'Mengirim...' : 'Kirim ulang' }}
        </span>
      </p>
    </Text>
    <Button @click="verifyCode">Kirim</Button>
    <Text to="/">Kembali ke Halaman Login</Text>
  </div>
</template>

<style scoped>
.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  align-items: center;
  margin-top: 15vh;

  padding: 0 1rem;
  box-sizing: border-box;
}

.otp-container {
  display: flex;
  justify-content: center;
  gap: 7px;
  width: 100%;
}

.otp-input {
  width: 47px;
  height: 47px;
  flex-shrink: 0;
  border-radius: 20px;
  background: #ebe0ff;
  border: none;

  text-align: center;
  font-size: 20px;
  font-weight: 600;
  color: #2b264e;

  -moz-appearance: textfield;
  appearance: textfield;

  transition: all 0.2s ease-in-out;
}

.otp-input::-webkit-outer-spin-button,
.otp-input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

.otp-input:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(171, 106, 255, 0.5);
  border: 1px solid #ab6aff;
}

.timer-container {
  margin-top: 1rem;
  margin-bottom: 1rem;
  height: 20px;
  text-align: center;
  width: 100%;
}

.timer-text {
  font-size: 14px;
  color: #ebe0ff;
}

.resend-link {
  font-weight: bold;
  color: #2b264e;
  text-decoration: underline;
  cursor: pointer;
}

.full-width-link {
  width: 100%;
  display: contents;
}

.form-header {
  max-width: 220px;
}

.icon-spinner {
  width: 40px;
  margin-top: 0px;
  margin-bottom: 0px;
  padding: 0px;
}

@media (min-width: 768px) {
  .login-form {
    width: 100%;
    padding: 0;
  }

  .otp-container {
    gap: 12px;
  }

  .otp-input {
    width: 60px;
    height: 60px;
    font-size: 24px;
  }

  .timer-text {
    font-size: 16px;
  }

  .form-header {
    width: 100%;
    max-width: 300px;
  }
}
</style>
