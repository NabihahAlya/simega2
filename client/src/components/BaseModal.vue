<script setup>
import { defineProps, defineEmits } from 'vue';
import IconClose from './utilities/IconClose.vue';

const props = defineProps({
  modelValue: { type: Boolean, required: true },
  width: { type: String, default: '500px' },
});

const emit = defineEmits(['update:modelValue', 'save']);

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
  <div v-if="props.modelValue" class="modal-overlay" @click.self="close">
    <div class="add-data-card" :style="{ '--max-width': props.width }">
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
        <button type="reset" class="reset-btn" @click="resetData">Reset</button>
        <button type="button" class="save-btn" @click="saveData">Simpan</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5); /* Overlay gelap */
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.add-data-card {
  width: 90%;
  max-width: var(--max-width, 305px);
  height: auto;
  max-height: 900px;
  background-color: #ebe0ff;
  border-radius: 20px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  padding: 15px;
  font-family: 'Poppins', sans-serif;
  overflow-y: auto;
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
}

/* --- Action Buttons --- */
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

/* Penyesuaian lebar tombol Save & Reset dari desain */
.form-actions .reset-btn {
  flex: 0.35; /* Lebih kecil */
}
.form-actions .save-btn {
  flex: 0.5; /* Lebih besar */
}

/* Optional: Scrollbar for long content on desktop */
@media (min-width: 600px) {
  .form-content {
    max-height: calc(500px - 70px); /* 500px card height - header/padding */
    overflow-y: auto;
  }
  .add-data-card {
    /* Pada layar besar, gunakan lebar yang lebih nyaman */
    width: 400px;
    height: 500px; /* Atur tinggi sesuai kebutuhan jika scroll tidak diinginkan */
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
</style>
