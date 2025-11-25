<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useLoading } from '@/services/useLoading';
const loading = useLoading();
loading.hide();
console.log(faceapi)

const videoElement = ref(null);
const photo = ref(null);
let stream = null;

// 3. Methods
const startCamera = async () => {
  try {
    // Menambahkan { facingMode: 'user' } untuk memprioritaskan kamera depan
    stream = await navigator.mediaDevices.getUserMedia({
      video: { facingMode: 'user' }
    });

    if (videoElement.value) {
      videoElement.value.srcObject = stream;
    }
  } catch (error) {
    console.error('Error accessing camera:', error);
    alert('Gagal membuka kamera. Pastikan izin diberikan.');
  }
};

const capturePhoto = () => {
  const video = videoElement.value;

  if (video) {
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const context = canvas.getContext('2d');

    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    photo.value = canvas.toDataURL('image/png');

  }
};

// Fungsi internal untuk mematikan stream (digunakan saat unmount)
const stopTracks = () => {
  if (stream) {
    const tracks = stream.getTracks();
    tracks.forEach(track => track.stop());
    stream = null;
    if (videoElement.value) {
      videoElement.value.srcObject = null;
    }
  }
};

const stopCamera = () => {
  const tracks = stream.getTracks();
  tracks.forEach(track => track.stop());
  videoElement.value.srcObject = null;
};

// Reset untuk ambil foto ulang
const reset = () => {
  photo.value = null;
  startCamera();
};

// 4. Lifecycle Hooks
onMounted(() => {
  startCamera();
});

onBeforeUnmount(() => {
  stopCamera();
});
</script>


<template>
  <div class="camera-container">
    <div class="camera-box">
      <video ref="videoElement" class="video" autoplay muted playsinline></video>
    </div>

    <div class="controls">
      <button @click="capturePhoto" class="capture-btn">
        <svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 14 14">
          <g fill="none">
            <path fill="#ebe0ff" d="M7 13.5a6.5 6.5 0 1 0 0-13a6.5 6.5 0 0 0 0 13" />
            <path stroke="#7152ad" stroke-linecap="round" stroke-linejoin="round" d="M7 13.5a6.5 6.5 0 1 0 0-13a6.5 6.5 0 0 0 0 13" stroke-width="1" />
          </g>
        </svg>
      </button>
       <button @click="stopCamera" class="stop-btn">
                    <svg
            width="22"
            height="20"
            viewBox="0 0 22 20"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M9.47363 11.0498C8.84242 10.4473 8.84242 9.44718 9.47363 8.84473L17.2422 1.43262L17.3594 1.33106C17.9659 0.857673 18.8499 0.891761 19.417 1.43262C20.0482 2.03508 20.0482 3.03524 19.417 3.6377L12.8066 9.94727L19.5264 16.3604C20.1182 16.9252 20.1555 17.8398 19.6377 18.4482L19.5264 18.5654C19.2216 18.8562 18.8244 19 18.4385 19C18.0567 18.9999 17.6607 18.8642 17.3477 18.5654L9.47363 11.0498Z"
              fill="#ebe0ff"
              stroke="#ebe0ff"
              strokeWidth="2"
            />
            <path
              d="M11.5264 11.0498C12.1576 10.4473 12.1576 9.44718 11.5264 8.84473L3.75781 1.43262L3.64063 1.33106C3.03407 0.857673 2.15006 0.891761 1.58301 1.43262C0.951795 2.03508 0.951795 3.03524 1.58301 3.6377L8.19336 9.94727L1.47363 16.3604C0.881849 16.9252 0.844455 17.8398 1.36231 18.4482L1.47363 18.5654C1.7784 18.8562 2.17557 19 2.56152 19C2.94327 18.9999 3.33932 18.8642 3.65234 18.5654L11.5264 11.0498Z"
              fill="#ebe0ff"
              stroke="#ebe0ff"
              strokeWidth="2"
            />
          </svg>
        </button>
    </div>
  </div>

  <div v-if="photo" class="photo-preview">
    <h3>Captured Photo:</h3>
    <img :src="photo" alt="Captured Image" class="captured-photo" />
    <button @click="reset" class="reset-btn">
      <i class="fas fa-redo"></i> Take Another Photo
    </button>
  </div>
</template>


<style scoped>
.camera-container {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #7152ad;
}

.camera-box {
  position: relative;
  width: 100%;
  height: 100%;
  max-width: 100%;
  max-height: 100%;
  overflow: hidden;
  border-radius: 0;
  display: flex;
  justify-content: center;
  align-items: center;
}

.video {
  width: 100%;
  height: 100%;
  object-fit: contain; /* Menampilkan video dengan proporsi yang benar tanpa terpotong */
  border-radius: 0;
  transform: scaleX(-1); /* Membalikkan video untuk menghilangkan efek mirror */
}

.controls {
  position: absolute;
  width: 100%;
  height: 100svh;
  z-index: 10;
}

.capture-btn {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  border: none;
  background-color: transparent;
  cursor: pointer;
  display: flex;
  align-items: center;
  transition: background-color 0.3s ease;
}

.capture-btn:hover {
  background-color: transparent;
}

.stop-btn {
  position: absolute;
  top: 20px; /* Menempatkan tombol Stop di atas kanan */
  right: 20px;
  background-color:transparent;
  color: #fff;
  border: none;
  padding: 15px 20px;
  border-radius: 5px;
  font-size: 18px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: background-color 0.3s ease;
}

.stop-btn:hover {
  background-color: #732d91;
}

.photo-preview {
  position: fixed;
  bottom: 50px;
  left: 50%;
  transform: translateX(-50%);
  text-align: center;
  z-index: 10;
}

.captured-photo {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
}

.reset-btn {
  margin-top: 10px;
  padding: 15px 30px;
  background-color: #8e44ad;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 18px;
}

.reset-btn:hover {
  background-color: #732d91;
}

i {
  font-size: 20px;
}

</style>
