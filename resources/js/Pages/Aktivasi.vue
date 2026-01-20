<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

const props = defineProps({
  aktivasi: Array
})

const toggleStatus = (id, status) => {
  router.put(`/aktivasi/${id}`, { status }, {
    onSuccess: () => toast.success("Status berhasil diperbarui"),
    onError: () => toast.error("Gagal update status")
  })
}
</script>

<template>
  <DashboardLayout title="Aktivasi Pengajuan" :user="$page.props.auth.user">

    <!-- Grid Kartu Aktivasi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        v-for="item in props.aktivasi"
        :key="item.id"
        class="bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex flex-col"
      >
        <!-- Header Kartu -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-t-xl border-b">
          <h3 class="font-bold text-lg text-gray-900">
            ATK {{ item.jenis.toUpperCase() }} {{ item.tahun }}
          </h3>
          <p class="text-sm text-gray-700 mt-1">
            Berakhir: <span class="font-medium">{{ item.tanggal_berakhir }}</span>
          </p>
        </div>

        <!-- Body -->
        <div class="flex-1 p-6 flex flex-col justify-between">
          <!-- Status -->
          <div class="mb-4">
            <span
              v-if="item.status === 'aktif'"
              class="inline-block px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 border border-green-300 rounded-full"
            >
              ● Sedang Aktif
            </span>
            <span
              v-else
              class="inline-block px-3 py-1 text-sm font-semibold text-red-800 bg-red-100 border border-red-300 rounded-full"
            >
              ● Tidak Aktif
            </span>
          </div>

          <!-- Tombol -->
          <div class="mt-auto flex justify-end">
            <button
              v-if="item.status !== 'aktif'"
              @click="toggleStatus(item.id, 'aktif')"
              class="px-4 py-2 rounded-lg text-white font-medium bg-blue-600 hover:bg-blue-700 transition"
            >
              Aktifkan
            </button>
            <button
              v-else
              @click="toggleStatus(item.id, 'nonaktif')"
              class="px-4 py-2 rounded-lg text-white font-medium bg-red-600 hover:bg-red-700 transition"
            >
              Nonaktifkan
            </button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>
