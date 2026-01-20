<!-- resources/js/Layouts/DashboardLayout.vue -->
<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import Sidebar from '@/Components/Sidebar.vue'
import { toast } from 'vue-sonner'

const props = defineProps({
  title: { type: String, default: '' },
  user: { type: Object, required: true }
})

const isOpen = ref(false)
const isLoading = ref(false)
const theme = ref('light')
let loadingTimeout = null

// Toggle Sidebar
const toggleSidebar = () => {
  isOpen.value = !isOpen.value
}

// Toggle Dark Mode
const toggleTheme = () => {
  if (theme.value === 'light') {
    document.documentElement.classList.add('dark')
    theme.value = 'dark'
  } else {
    document.documentElement.classList.remove('dark')
    theme.value = 'light'
  }
}

// Logout
const logout = () => {
  router.post('/logout')
}

// Listen inertia navigation
onMounted(() => {
  router.on('start', () => {
    clearTimeout(loadingTimeout)
    isLoading.value = true
  })

  router.on('finish', () => {
    loadingTimeout = setTimeout(() => {
      isLoading.value = false
    }, 500)
  })
})

onUnmounted(() => {
  router.on('start', null)
  router.on('finish', null)
  clearTimeout(loadingTimeout)
})
</script>

<template>
  <div
    class="flex h-screen transition-colors duration-300 
           bg-gradient-to-br from-blue-100 via-white to-blue-50 
           dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 
           dark:text-white overflow-hidden relative"
  >
    <Toaster position="top-right" richColors />

    <!-- Loader Overlay -->
    <transition name="fade">
      <div
        v-if="isLoading"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999]"
      >
        <img src="/logo_unikom.png" alt="Loading..." class="w-28 h-auto animate-pulse" />
      </div>
    </transition>

    <!-- Sidebar -->
    <Sidebar :user="user" :isOpen="isOpen" :toggleSidebar="toggleSidebar" />

    <!-- Main Content -->
    <div class="flex-1 flex flex-col transition-colors duration-300">
      <!-- Topbar -->
      <header class="navbar bg-gradient-to-r from-cyan-500 to-blue-600 shadow-md text-white">
        <!-- Kiri: Judul -->
        <div class="flex-1 px-4">
          <span class="text-xl font-semibold tracking-wide">{{ title }}</span>
        </div>

        <!-- Kanan: Slot + tombol default -->
        <div class="flex-none flex items-center gap-3 pr-6">
          <!-- Slot header biar page bisa inject tombol/aktivasi -->
          <slot name="header"></slot>
          <button @click="logout" class="btn btn-ghost btn-circle hover:bg-red-600 transition">
            <i class="fas fa-power-off"></i>
          </button>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 p-8 overflow-y-auto">
        <slot />
      </main>
    </div>
  </div>
</template>
