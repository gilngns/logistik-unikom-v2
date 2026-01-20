<script setup>
import { ref, onMounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const closing = ref(false)
const page = usePage()

onMounted(() => {
  setTimeout(() => {
    closing.value = true

    // kasih waktu transisi baru redirect
    setTimeout(() => {
      if (page.props.auth?.user) {
        router.visit('/dashboard')
      } else {
        router.visit('/login')
      }
    }, 1000) // sama dengan durasi animasi
  }, 2000) // splash tampil 2 detik
})
</script>

<template>
  <div class="relative w-screen h-screen bg-blue-800">
    <!-- Splash screen -->
    <div 
      :class="[
        'fixed inset-0 flex items-center justify-center bg-blue-800 text-white z-50 transition-opacity duration-1000',
        closing ? 'opacity-0' : 'opacity-100'
      ]"
    >
      <div class="text-center">
        <!-- Logo -->
        <div class="bg-white p-6 rounded-2xl shadow-lg inline-block animate-fadeIn">
          <img src="/logo_unikom.png" alt="Logo UNIKOM" class="mx-auto w-56 h-auto" />
        </div>

        <!-- Loader titik 3 -->
        <div class="flex justify-center mt-10 space-x-4">
          <span class="dot"></span>
          <span class="dot delay-200"></span>
          <span class="dot delay-400"></span>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* bg default jangan hitam */
html, body {
  background-color: #1e40af; /* biru tua (blue-800) */
  margin: 0;
  height: 100%;
}

/* animasi fade in logo */
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn { animation: fadeIn 1s ease forwards; }

/* Titik loading */
.dot {
  width: 14px;
  height: 14px;
  background-color: white;
  border-radius: 50%;
  display: inline-block;
  animation: bounce 1s infinite;
}
.delay-200 { animation-delay: 0.2s; }
.delay-400 { animation-delay: 0.4s; }

@keyframes bounce {
  0%, 80%, 100% { transform: scale(0.8); opacity: 0.6; }
  40% { transform: scale(1.2); opacity: 1; }
}
</style>
