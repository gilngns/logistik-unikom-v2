<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'

const props = defineProps({
  stats: Array
})
</script>

<template>
  <DashboardLayout title="Dashboard" :user="$page.props.auth.user">
    <div class="p-6">
      <!-- Welcome Section -->
      <div class="relative bg-gradient-to-r from-blue-700 via-cyan-600 to-blue-500 rounded-3xl p-8 mb-10 shadow-2xl overflow-hidden">
      <!-- Background Accent -->
      <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-400/20 rounded-full blur-2xl"></div>

      <!-- Content -->
      <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <!-- Left Text -->
        <div class="text-white">
          <div class="flex items-center gap-2 mb-2">
            <span class="px-3 py-1 text-xs font-semibold bg-white/20 rounded-full backdrop-blur-sm">
              Sistem Logistik UNIKOM 🚀
            </span>
          </div>
          <h1 class="text-3xl md:text-4xl font-extrabold">
            Selamat Datang, <span class="text-yellow-300">{{ $page.props.auth.user.profile?.nama_lengkap }}</span>
          </h1>
          <p class="mt-2 text-white/90 text-sm md:text-base">
            {{ $page.props.auth.user.profile?.jabatan?.nama ?? '-' }} •
            {{ $page.props.auth.user.profile?.bagian?.nama ?? '-' }}
          </p>
          <p class="mt-1 text-white/70 text-xs">NIP: {{ $page.props.auth.user.profile?.nip }}</p>

          <!-- Tagline / Quote -->
          <p class="mt-4 italic text-white/80 text-sm border-l-4 border-yellow-300 pl-3">
            “Manajemen logistik yang baik adalah kunci keberhasilan operasional.”
          </p>
        </div>

        <!-- Right Photo -->
        <div class="relative">
          <img
            :src="`/storage/${$page.props.auth.user.profile?.foto}`"
            alt="Foto Profil"
            class="w-28 h-28 md:w-32 md:h-32 rounded-full border-4 border-white shadow-xl object-cover"
          />
          <!-- Glow Effect -->
          <div class="absolute inset-0 rounded-full bg-cyan-400/40 blur-2xl -z-10"></div>
        </div>
      </div>
    </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
          v-for="stat in props.stats"
          :key="stat.title"
          class="flex items-center rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition"
        >
          <!-- Left Gradient Icon Section -->
          <div class="w-20 h-full flex items-center justify-center bg-gradient-to-br from-cyan-500 to-blue-600 text-white">
            <i :class="stat.icon" class="text-3xl"></i>
          </div>
          
          <!-- Right Content -->
          <div class="flex-1 p-6 bg-white dark:bg-slate-900">
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ stat.subtitle }}</p>
            <p class="text-3xl font-bold text-blue-700 dark:text-cyan-400">{{ stat.value }}</p>
            <h3 class="mt-1 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ stat.title }}</h3>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <footer class="mt-20 border-t pt-4 text-center text-xs text-gray-500 dark:text-gray-400">
        © 2025 PTSI UNIKOM CodeLabs. All rights reserved.
      </footer>
    </div>
  </DashboardLayout>
</template>
