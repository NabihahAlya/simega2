<script setup>
import IconClock from './IconClock.vue'
import IconLocation from './IconLocation.vue'
import IconPen from './IconPen.vue'
import { BASE_API_URL } from '@/config.js'
import { defineProps, defineEmits } from 'vue';


defineProps({
  dataStall: {
    type: Object,
    required: true,
    default: () => {}
  }
})

const emit = defineEmits(['update:modelValue', 'save', 'reset', 'open']);

const openModalEdit = () => {
  emit('open');
};

</script>

<template>
  <div class="container">
    <div class="line"></div>
    <div class="container-kedai">
      <div class="container-image">
        <img :src="BASE_API_URL + '/api/image/' + dataStall.image"  alt="KedaiImage" class="image" />
      </div>
      <div class="data">
        <div class="title-frame">Kedai {{ dataStall.name }}</div>
        <div class="location">
          <div class="location-icon">
            <IconLocation />
          </div>
          <div class="location-text">
            <p>{{ dataStall.location.latitude }}, {{ dataStall.location.longitude }}</p>
            <p>{{ dataStall.address }}</p>
          </div>
        </div>
        <div class="shift">
          <div class="shift-icon">
            <IconClock />
          </div>
          <div class="shift-text">
            <div class="shift-data" v-for="(shift, index) in dataStall.shifts">Shift {{ index+1  }}: {{ shift.start_time.slice(0,5) }} - {{ shift.finish_time.slice(0,5) }}</div>
          </div>
          <div class="edit-icon">
            <IconPen @click="openModalEdit"  />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.container {
  width: 100%;
  max-width: 100vw;
  margin-top: 10px;
  margin-bottom: 10px;
  display: flex;
  justify-content: flex-start;
  padding-left: 3%;
}

.line {
  background-color: #ebe0ff;
  width: 6px;
  margin-right: 10px;
}

.container-kedai {
  background-color: #ebe0ff;
  width: 90%;
  height: 100%;
  position: relative;
  display: flex;
  padding: 10px;
  border-radius: 10px;
}

.container-image {
  width: 151px;
  height: 170px;
  overflow: hidden;
}

.image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 10px;
}

.data {
  text-align: center;
  width: 100%;
}

.title-frame {
  color: #382f65;
  font-weight: bolder;
  font-size: 14px;
}

.location,
.shift {
  display: flex;
  margin-left: 5px;
}

.location-text,
.shift-text {
  margin-left: 13px;
  color: black;
  font-size: 12px;
  text-align: left;
}
.shift-data {
  text-align: left;
  color: white;
  background-color: #7152ad;
  padding: 1px 10px;
  border-radius: 10px;
  margin-bottom: 5px;
}
.edit-icon {
  position: absolute;
  bottom: 10px;
  right: 10px;
  padding: 2px;
  width: auto;
}
@media (max-width:1200px){
  .container {
  max-width: 95vw;
}
}

@media (max-width: 767px) {
  .container {
    width: 100%;
    margin-top: 10px;
    margin-bottom: 10px;
    display: flex;
    justify-content: center;
  }

  .line {
    background-color: #ebe0ff;
    width: 1%;
  }

  .container-kedai {
    background-color: #ebe0ff;
    width: 100%;
    height: 100%;
    position: relative;
    display: flex;
    padding: 10px;
    border-radius: 20px;
  }

  .container-image {
    width: 151px;
    height: 170px;
    overflow: hidden;
  }

  .image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
  }

  .data {
    text-align: center;
    width: 100%;
  }

  .title-frame {
    color: #382f65;
    font-weight: bolder;
    font-size: 14px;
  }

  .location,
  .shift {
    display: flex;
    margin-left: 5px;
  }

  .location-text,
  .shift-text {
    margin-left: 13px;
    color: black;
    font-size:clamp(5px, 3vw, 16px);
    text-align: left;
  }
  .shift-data {
    text-align: left;
    color: white;
    background-color: #7152ad;
    padding: 1px 10px;
    border-radius: 10px;
    margin-bottom: 5px;
  }
  .edit-icon {
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: auto;
  }
}
</style>
