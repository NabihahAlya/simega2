import { ref, readonly } from 'vue';

const isLoading = ref(false);
const loadingMessage = ref('');
let timeoutId = null;

/**
 * Composable untuk mengontrol loading overlay
 * @returns {Object} Methods dan state untuk loading
 */
export function useLoading() {
  /**
   * Tampilkan loading overlay
   * @param {string} loadingType - Pesan opsional yang ditampilkan
   */
  const show = (loadingType) => {
    // Hapus timeout yang ada jika masih berjalan
    if (timeoutId) {
      clearTimeout(timeoutId);
      timeoutId = null;
    }

    loadingMessage.value = "Loading...";
    isLoading.value = true;
  };

  /**
   * Sembunyikan loading overlay
   */
  const hide = () => {
    // Hapus timeout yang ada jika masih berjalan
    if (timeoutId) {
      clearTimeout(timeoutId);
      timeoutId = null;
    }

    isLoading.value = false;
    loadingMessage.value = '';
  };

  /**
   * Toggle state loading (show/hide)
   * @param {string} message - Pesan opsional saat menampilkan
   */
  const toggle = (message = '') => {
    if (isLoading.value) {
      hide();
    } else {
      show(message);
    }
  };

  /**
   * Tampilkan loading dengan durasi tertentu (auto-hide)
   * @param {number} duration - Durasi dalam milliseconds
   * @param {string} message - Pesan opsional yang ditampilkan
   * @returns {Promise<void>} Promise yang resolve setelah duration
   */
  const showWithTimeout = (duration, message = '') => {
    return new Promise((resolve) => {
      show(message);
      timeoutId = setTimeout(() => {
        hide();
        resolve();
      }, duration);
    });
  };

  /**
   * Wrapper untuk async function dengan loading otomatis
   * Loading akan tampil saat function dijalankan dan hilang setelah selesai
   * @param {Function} asyncFn - Async function yang akan di-wrap
   * @param {string} message - Pesan loading opsional
   * @returns {Function} Function yang sudah di-wrap dengan loading
   */
  const withLoading = (asyncFn, message = '') => {
    return async (...args) => {
      try {
        show(message);
        const result = await asyncFn(...args);
        return result;
      } finally {
        hide();
      }
    };
  };

  return {
    isLoading: readonly(isLoading),
    message: readonly(loadingMessage),
    show,
    hide,
    toggle,
    showWithTimeout,
    withLoading
  };
}
