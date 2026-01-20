<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
  user: Object
})

const isOpen = ref(false)
const isLoading = ref(false)

const toggleSidebar = () => { isOpen.value = !isOpen.value }

// Loader on navigation
onMounted(() => {
  router.on('start', () => { isLoading.value = true })
  router.on('finish', () => { isLoading.value = false })
})
onUnmounted(() => {
  router.on('start', null)
  router.on('finish', null)
})

// === derive jabatan & bagian ===
const jabatanName = computed(() => (
  props.user?.profile?.jabatan?.nama ??
  props.user?.profile?.bagian?.jabatan?.nama ??
  '-'
))

const bagianName = computed(() => (props.user?.profile?.bagian?.nama ?? '-'))

// gabungan "Jabatan Bagian", misal: "Direktur Logistik"
const roleDisplay = computed(() => {
  const j = (jabatanName.value && jabatanName.value !== '-') ? jabatanName.value : ''
  const b = (bagianName.value && bagianName.value !== '-') ? bagianName.value : ''
  return [j, b].filter(Boolean).join(' ')
})
</script>

<template>
  <div class="relative">
    <!-- Loader Overlay -->
    <transition name="fade">
      <div v-if="isLoading" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[9999]">
        <img src="/logo_unikom.png" alt="Loading..." class="w-28 h-auto animate-pulse" />
      </div>
    </transition>

    <!-- Hamburger -->
    <button @click="toggleSidebar" class="md:hidden fixed top-4 left-4 z-50 text-cyan-600 dark:text-cyan-400">
      <i class="fas fa-bars text-2xl"></i>
    </button>

    <!-- Overlay -->
    <div v-if="isOpen" @click="toggleSidebar" class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden"></div>

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed md:static top-0 left-0 h-screen w-72 flex flex-col transition-transform duration-300 z-50',
        'bg-white dark:bg-slate-800 shadow-xl border-r border-blue-200 dark:border-slate-700',
        isOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
      ]"
    >
      <!-- Logo -->
      <div class="flex justify-center mb-6 p-4">
        <img src="/logo_unikom.png" alt="Logo UNIKOM" class="w-40 h-auto" />
      </div>

      <!-- Profil -->
      <div class="flex flex-col items-center text-center border-b border-blue-200 pb-6 px-4">
        <div class="avatar">
          <div class="w-24 h-24 rounded-full ring ring-cyan-500 ring-offset-2 overflow-hidden">
            <template v-if="user?.profile?.foto">
              <img :src="`/storage/${user.profile.foto}`" alt="Avatar" class="w-full h-full object-cover" />
            </template>
            <template v-else>
              <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-3xl font-bold">
                {{ user?.profile?.nama_lengkap ? user.profile.nama_lengkap.charAt(0).toUpperCase() : 'U' }}
              </div>
            </template>
          </div>
        </div>

        <!-- Nama -->
        <h2 class="mt-3 text-lg font-bold text-blue-900 dark:text-white">
          {{ user?.profile?.nama_lengkap ?? 'User' }}
        </h2>

        <!-- Satu baris: "Direktur Logistik" (rapi + tooltip + truncate) -->
        <div
          class="mt-1 flex items-start gap-2 max-w-[12rem] md:max-w-[14rem]"
          :title="roleDisplay"
        >
          <div class="flex flex-col leading-tight truncate">
            <span v-if="jabatanName && jabatanName !== '-'" class="text-[13px] text-slate-600">
              {{ jabatanName }}
            </span>
            <span v-if="bagianName && bagianName !== '-'" class="text-[13px] font-semibold text-slate-900">
              {{ bagianName }}
            </span>
          </div>
        </div>


        <!-- Button Profile -->
        <Link href="/profil" class="btn btn-sm mt-4 bg-gradient-to-r from-cyan-500 to-blue-500 text-white">
          <i class="fas fa-user mr-2"></i> Profile
        </Link>
      </div>

      <!-- Menu -->
      <nav class="mt-6 space-y-2 flex-1 overflow-y-scroll custom-scroll px-2">
        <Link href="/dashboard" class="menu-link"><i class="fas fa-home w-5"></i> Dashboard</Link>
        <Link href="/barang-pengajuan" class="menu-link"><i class="fas fa-box w-5"></i> Barang Pengajuan</Link>
        <Link href="/pengumuman" class="menu-link"><i class="fas fa-bullhorn w-5"></i> Pengumuman</Link>
        <Link href="/aktivasi" class="menu-link"><i class="fas fa-chart-bar w-5"></i> Aktivasi</Link>
        <Link href="/daftar-pengajuan" class="menu-link"><i class="fas fa-file-alt w-5"></i> Daftar Pengajuan</Link>
        <Link href="/cetak-berkas" class="menu-link"><i class="fas fa-print w-5"></i> Cetak Berkas</Link>
        <Link href="/histori-pengajuan" class="menu-link"><i class="fas fa-history w-5"></i> Histori Pengajuan</Link>
        <Link href="/manajemen-user" class="menu-link"><i class="fas fa-users w-5"></i> Manajemen User</Link>
      </nav>
    </aside>
  </div>
</template>

<style>
/* fade */
.fade-enter-active, .fade-leave-active { transition: opacity 0.8s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

/* menu link */
.menu-link {
  @apply flex items-center gap-3 px-4 py-3 rounded-lg 
         hover:bg-blue-100 dark:hover:bg-slate-700 
         text-blue-700 dark:text-gray-200 font-medium;
}
.custom-scroll::-webkit-scrollbar { width: 8px; }
.custom-scroll::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
.custom-scroll::-webkit-scrollbar-thumb {
  background: linear-gradient(to bottom, #06b6d4, #3b82f6);
  border-radius: 8px; border: 2px solid #f1f5f9;
}
.custom-scroll::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(to bottom, #0891b2, #2563eb);
}
</style>
