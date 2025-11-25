<script setup>
import { defineModel, defineProps, ref, computed, onMounted, defineExpose } from 'vue'
const isPasswordType = computed(() => props.type === 'password')
const model = defineModel()
const currentType = ref('text')
const inputRef = ref(null)
const props = defineProps({
  label: {
    type: String,
    default: 'text',
  },
  type: {
    type: String,
    default: 'text',
  },
  required: {
    type: Boolean,
    default: false,
  },
})

onMounted(() => {
  currentType.value = props.type
})

function toggleVisibility() {
  if (currentType.value === 'password') {
    currentType.value = 'text'
  } else {
    currentType.value = 'password'
  }
}

const focus = () => {
  if (inputRef.value) {
    inputRef.value.focus()
  }
}

defineExpose({
  focus,
  input: inputRef,
})
</script>

<template>
  <div class="input-wrapper">
    <div class="icon-container">
      <slot name="icon">
        <svg
          style="width: 36px; height: 36px"
          width="36"
          height="36"
          viewBox="0 0 36 36"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <rect width="36" height="36" fill="#EBE0FF" />
          <path
            d="M18 3C16.5166 3 15.0666 3.43987 13.8332 4.26398C12.5999 5.08809 11.6386 6.25943 11.0709 7.62987C10.5032 9.00032 10.3547 10.5083 10.6441 11.9632C10.9335 13.418 11.6478 14.7544 12.6967 15.8033C13.7456 16.8522 15.082 17.5665 16.5368 17.8559C17.9917 18.1453 19.4997 17.9968 20.8701 17.4291C22.2406 16.8614 23.4119 15.9001 24.236 14.6668C25.0601 13.4334 25.5 11.9834 25.5 10.5C25.5 8.51088 24.7098 6.60322 23.3033 5.1967C21.8968 3.79018 19.9891 3 18 3ZM18 15C17.11 15 16.24 14.7361 15.4999 14.2416C14.7599 13.7471 14.1831 13.0443 13.8425 12.2221C13.5019 11.3998 13.4128 10.495 13.5865 9.62209C13.7601 8.74918 14.1887 7.94736 14.818 7.31802C15.4474 6.68868 16.2492 6.2601 17.1221 6.08647C17.995 5.91283 18.8998 6.00195 19.7221 6.34254C20.5443 6.68314 21.2471 7.25991 21.7416 7.99993C22.2361 8.73995 22.5 9.60998 22.5 10.5C22.5 11.6935 22.0259 12.8381 21.182 13.682C20.3381 14.5259 19.1935 15 18 15ZM31.5 31.5V30C31.5 27.2152 30.3938 24.5445 28.4246 22.5754C26.4555 20.6062 23.7848 19.5 21 19.5H15C12.2152 19.5 9.54451 20.6062 7.57538 22.5754C5.60625 24.5445 4.5 27.2152 4.5 30V31.5H7.5V30C7.5 28.0109 8.29018 26.1032 9.6967 24.6967C11.1032 23.2902 13.0109 22.5 15 22.5H21C22.9891 22.5 24.8968 23.2902 26.3033 24.6967C27.7098 26.1032 28.5 28.0109 28.5 30V31.5H31.5Z"
            fill="#2B264E"
          />
        </svg>
      </slot>
    </div>

    <input
      :type="currentType"
      class="styled-input"
      :placeholder="label"
      v-model="model"
      ref="inputRef"
      name="label"
      :required="props.required"
    />

    <button v-if="isPasswordType" @click="toggleVisibility" type="button" class="visibility-toggle">
      <svg
        v-if="currentType === 'text'"
        xmlns="http://www.w3.org/2000/svg"
        width="20"
        height="20"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path
          d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"
        ></path>
        <line x1="1" y1="1" x2="23" y2="23"></line>
      </svg>

      <svg
        v-else
        xmlns="http://www.w3.org/2000/svg"
        width="20"
        height="20"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
      </svg>
    </button>
  </div>
</template>

<style scoped>
.input-wrapper {
  display: flex;
  align-items: center;
  gap: 8px;
  width: 276px;
  height: 51px;
  flex-shrink: 0;
  border-radius: 20px;
  background: #ebe0ff;
  padding-left: 5px;
  padding-right: 15px;
  box-sizing: border-box;
  transition: all 0.3s ease;
  position: relative;
}

.icon-container {
  width: 36px;
  height: 36px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-left: 2px;
}

.icon-container ::v-deep(svg) {
  width: 100%;
  height: 100%;
}

.styled-input {
  flex-grow: 1;
  width: 100%;
  height: 100%;
  border: none;
  outline: none;
  background: transparent;
  font-family:
    Poppins,
    -apple-system,
    Roboto,
    Helvetica,
    sans-serif;
  font-weight: 400;
  font-size: 15px;
  color: #2b264e;
  padding-right: 35px;
}

.styled-input::placeholder {
  color: #2b264e;
}

.visibility-toggle {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  background: transparent;
  border: none;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #2b264e;
  opacity: 0.7;
}

.visibility-toggle:hover {
  opacity: 1;
}

.visibility-toggle svg {
  width: 20px;
  height: 20px;
}

@media (min-width: 768px) {
  .input-wrapper {
    width: 100%;
    max-width: 400px;
  }

  .styled-input {
    font-size: 16px;
  }
}
</style>
