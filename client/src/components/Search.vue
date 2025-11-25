<script setup>
import { ref } from 'vue';

defineProps(['modelValue']);
defineEmits(['update:modelValue']);

const isFocused = ref(false);
const searchInputRef = ref(null);
const blurInput = () => {
  if (searchInputRef.value) {
    searchInputRef.value.blur();
  }
};
</script>

<template>
  <div class="search-component-wrapper">
    
    <div 
      v-if="isFocused" 
      class="search-backdrop" 
      @click="blurInput"
    ></div>

    <div class="search-bar-wrapper">
      
      <svg class="search-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M9.53898 15.23C7.94032 15.23 6.58532 14.6747 5.47398 13.564C4.36332 12.454 3.80798 11.0994 3.80798 9.50002C3.80798 7.90069 4.36332 6.54569 5.47398 5.43502C6.58465 4.32435 7.93965 3.76935 9.53898 3.77002C11.1383 3.77069 12.493 4.32602 13.603 5.43602C14.713 6.54602 15.2683 7.90069 15.269 9.50002C15.269 10.1947 15.146 10.867 14.9 11.517C14.654 12.167 14.3306 12.723 13.93 13.185L19.839 19.092C19.9323 19.1854 19.9823 19.3004 19.989 19.437C19.995 19.5724 19.945 19.6934 19.839 19.8C19.7323 19.9067 19.6143 19.96 19.485 19.96C19.3556 19.96 19.2376 19.9067 19.131 19.8L13.223 13.892C12.723 14.318 12.148 14.6477 11.498 14.881C10.848 15.1144 10.1947 15.231 9.53798 15.231M9.53798 14.231C10.8647 14.231 11.985 13.7744 12.899 12.861C13.8123 11.9477 14.269 10.8274 14.269 9.50002C14.269 8.17269 13.8126 7.05269 12.9 6.14002C11.9873 5.22735 10.8673 4.77069 9.53998 4.77002C8.21265 4.77002 7.09232 5.22669 6.17898 6.14002C5.26565 7.05335 4.80865 8.17335 4.80798 9.50002C4.80732 10.8267 5.26398 11.9467 6.17798 12.86C7.09198 13.7734 8.21198 14.23 9.53798 14.23" fill="#EBE0FF"/>
      </svg>
      
      <input 
        ref="searchInputRef"
        type="text" 
        name="search"
        class="search-input"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        @keyup.enter="blurInput" 
        placeholder="Cari Pegawai..."
        @focus="isFocused = true"
        @blur="isFocused = false"
      />
    </div>

  </div>
</template>

<style scoped>
.search-component-wrapper {
  position: relative;
  width: 100%;
  padding: 0 16px;
  box-sizing: border-box;
}

.search-backdrop {
  position: fixed; 
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.6); 
  z-index: 99; 
  animation: fadeIn 0.3s ease;
}

.search-bar-wrapper {
  position: relative;
  z-index: 100;
  display: flex;
  align-items: center;
  border-bottom: 3px solid #EBE0FF;
  padding-bottom: 8px; 
}

.search-icon {
  flex-shrink: 0; 
}

.search-input {
  width: 100%;
  background: transparent; 
  border: none;
  color: #EBE0FF; 
  font-size: 16px;
  line-height: 1.5;
  padding: 4px 0;
  outline: none;
  margin-left: 12px; 
}

.search-input::placeholder {
  color: #EBE0FF;
  opacity: 0.7; 
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@media (min-width: 768px) {
  .search-component-wrapper {
    max-width: 70%;
    margin: 0 auto;
  }

  .search-backdrop {
    background: rgba(0, 0, 0, 0.7);
  }
}
</style>