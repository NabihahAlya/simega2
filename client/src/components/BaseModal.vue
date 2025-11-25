<script setup>
import { defineProps, defineEmits } from 'vue';
import IconClose from './utilities/IconClose.vue';
import IconSpinner from '@/components/utilities/IconSpinner.vue'

const props = defineProps({
  modelValue: { type: Boolean, required: true },
  width: { type: String, default: '500px' },
  loading: { type: Boolean, default: false }
});

const emit = defineEmits(['update:modelValue', 'save', 'reset']);

const close = () => {
  emit('update:modelValue', false);
};

const resetData = () => {
  emit('reset');
};

const saveData = () => {
  emit('save');
};
</script>

<template>
  <div class="modal-overlay" v-if="props.modelValue">
    <div v-if="props.loading == false" @click.self="close" class="add-data-card" :style="{ '--max-width': props.width }">
      <div class="header">
        <div class="title">
          <slot name="title">
            <h3>Modal Title</h3>
          </slot>
        </div>
        <button class="close-btn" @click="close">
          <IconClose />
        </button>
      </div>

      <form class="form-content">
        <slot name="form"></slot>
      </form>

      <div class="form-actions">
        <button type="button" class="reset-btn" @click="resetData">Reset</button>
        <button type="button" class="save-btn" @click="saveData">Simpan</button>
      </div>
  </div>
  <div v-if="props.loading == true" @click.self="close" class="loading-add">
      <IconSpinner :color="'#ebe0ff'" />
  </div>
  </div>
</template>

<style scoped>
.modal-overlay {
  backdrop-filter: blur(10px);
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  padding: 20px;
  box-sizing: border-box;
}

.add-data-card {
  animation: scaleUp 0.2s ease-out;
  width: 90%;
  max-width: var(--maxwidth, 455px);
  height: auto;
  max-height: 90vh;
  background-color: #ebe0ff;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  display: flex;
  flex-direction: column;
}

.loading-add {
  display: flex;
  justify-content: center;
  align-items: center;
  animation: scaleUp 0.2s ease-out;
  width: 90%;
  max-width: var(--maxwidth, 305px);
  height: auto;
  max-height: 90vh;
  padding: 20px;
  font-family: 'Poppins', sans-serif;
  flex-direction: column;
}

.header {
  display: flex;
  justify-content: space-between;
  position: relative;
  align-items: center;
  padding-bottom: 10px;
  margin-bottom: 10px;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.title {
  font-size: 16px;
  font-weight: 600;
  color: #000;
}

.close-btn {
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.form-content {
  display: flex;
  flex-direction: column;
  gap: 15px;
  overflow-y: auto;
  max-height: 50vh;
}

.form-actions {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
  gap: 20px;
}

.reset-btn,
.save-btn {
  border: none;
  border-radius: 20px;
  color: #fff;
  padding: 8px 15px;
  font-size: 14px;
  font-weight: 400;
  cursor: pointer;
  flex: 1;
}

.reset-btn {
  background-color: #b39bdf;
}

.save-btn {
  background-color: #b39bdf;
}

.form-actions .reset-btn {
  flex: 0.35;
}
.form-actions .save-btn {
  flex: 0.5;
}

.form-content::-webkit-scrollbar {
  width: 8px;
}

.form-content::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 10px;
}

.form-content::-webkit-scrollbar-thumb:hover {
  background-color: rgba(0, 0, 0, 0.5);
}

@media (min-width: 600px) {
  .form-content {
    max-height: calc(500px - 70px);
    overflow-y: auto;
  }
  .add-data-card {
    width: 400px;
  }
}

.reset-btn,
.save-btn {
  border: none;
  border-radius: 20px;
  color: #fff;
  padding: 8px 15px;
  font-size: 14px;
  font-weight: 400;
  cursor: pointer;
  flex: 1;
}

@keyframes scaleUp {
  0% {
    opacity: 0;
    transform: scale(0.9);
  }
  100% {
    opacity: 1;
    transform: scale(1);
  }
}
</style>
