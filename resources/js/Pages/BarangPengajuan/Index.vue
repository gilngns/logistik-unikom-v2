<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

const props = defineProps({
  barang: Array,
  aktivasi: Array
})

const tabs = [
  { label: 'ATK Tahunan', value: 'tahunan', icon: 'fas fa-calendar-alt' },
  { label: 'ATK Ujian', value: 'ujian', icon: 'fas fa-pencil-alt' },
  { label: 'ATK Kelas', value: 'kelas', icon: 'fas fa-chalkboard' }
]

const activeTab = ref('tahunan')

const isAktif = computed(() => {
  const current = props.aktivasi.find(a => a.jenis === activeTab.value)
  return current && current.status === 'aktif'
})

const showModal = ref(false)
const form = ref({ nama: '', satuan: '', kategori: '', jenis: 'tahunan' })

const satuanOptions = ['Pak', 'Dus', 'Buah', 'Box', 'Lembar']
const kategoriOptions = ['Habis Pakai', 'Tidak Habis Pakai']

// ✅ Search & Pagination state
const search = ref('')
const currentPage = ref(1)
const itemsPerPage = 10

const filteredBarang = computed(() => {
  return props.barang
    .filter(b => b.jenis === activeTab.value)
    .filter(b => b.nama.toLowerCase().includes(search.value.toLowerCase()))
})

const paginatedBarang = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  return filteredBarang.value.slice(start, start + itemsPerPage)
})

const totalPages = computed(() => Math.ceil(filteredBarang.value.length / itemsPerPage))

const changePage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

const saveBarang = () => {
  form.value.jenis = activeTab.value
  router.post('/barang-pengajuan', form.value, {
    onSuccess: () => {
      toast.success('Barang berhasil ditambahkan')
      form.value = { nama: '', satuan: '', kategori: '', jenis: activeTab.value }
      showModal.value = false
    },
    onError: () => {
      toast.error('Gagal menambahkan barang ❌')
    }
  })
}

const deleteBarang = (id) => {
  router.delete(`/barang-pengajuan/${id}`, {
    onSuccess: () => {
      toast.warning('Barang dihapus 🗑️', {
        description: 'Data berhasil dihapus dari daftar'
      })
    }
  })
}
</script>

<template>
  <DashboardLayout title="Barang Pengajuan" :user="$page.props.auth.user">
    <div class="px-2 md:px-6">
      <!-- Tabs -->
      <div class="flex flex-wrap gap-4 md:gap-6 border-b mb-6">
        <button
          v-for="tab in tabs"
          :key="tab.value"
          @click="activeTab = tab.value; currentPage = 1"
          class="relative pb-2 font-semibold transition-colors duration-300 flex items-center gap-2 text-sm md:text-base"
          :class="activeTab === tab.value ? 'text-blue-600' : 'text-gray-600 hover:text-blue-500'"
        >
          <i :class="tab.icon"></i>
          <span class="tracking-wide">{{ tab.label.toUpperCase() }}</span>
          <span
            class="absolute left-0 -bottom-[2px] h-[3px] w-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full scale-x-0 transition-transform duration-300"
            :class="activeTab === tab.value ? 'scale-x-100' : ''"
          ></span>
        </button>
      </div>

      <!-- Search -->
      <div class="flex justify-end mb-4">
        <input
          v-model="search"
          type="text"
          placeholder="🔍 Cari barang..."
          class="input input-bordered input-sm md:input-md w-full max-w-xs 
            bg-white text-gray-800 placeholder-gray-400 border border-gray-300 
            rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <!-- Responsive Table -->
      <div class="overflow-x-auto shadow-xl rounded-xl border border-gray-200 bg-white">
        <div
          v-if="!isAktif"
          class="m-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 font-medium shadow-sm text-sm md:text-base"
        >
          <i class="fas fa-exclamation-circle mr-2"></i>
          Pengajuan ATK {{ activeTab.toUpperCase() }} sedang <b>ditutup</b>.
          Anda tidak dapat menambahkan barang baru.
        </div>
        <!-- FAB Tombol Create -->
        <button 
          v-if="isAktif"
          @click="showModal = true"
          class="btn btn-circle bg-gradient-to-r from-blue-600 to-cyan-500 
                text-white text-2xl shadow-lg fixed bottom-8 right-8 hover:scale-105 transition w-14 h-14"
        >
          <i class="fas fa-plus"></i>
        </button>

        <table class="table w-full text-xs sm:text-sm md:text-base">
          <thead class="bg-gradient-to-r from-blue-50 to-cyan-50 text-gray-700">
            <tr>
              <th>No</th>
              <th>Nama Barang</th>
              <th>Satuan</th>
              <th v-if="activeTab==='kelas'">Kategori</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(item, i) in paginatedBarang"
              :key="item.id"
              class="hover:bg-blue-50 transition"
            >
              <td class="text-gray-900">{{ (currentPage - 1) * itemsPerPage + i + 1 }}</td>
              <td class="font-medium text-gray-900">{{ item.nama }}</td>
              <td>
                <span class="badge badge-outline badge-info">{{ item.satuan }}</span>
              </td>
              <td v-if="activeTab==='kelas'">
                <span
                  :class="item.kategori === 'Habis Pakai' ? 'badge badge-error' : 'badge badge-success'"
                >
                  {{ item.kategori }}
                </span>
              </td>
              <td>
                <button @click="deleteBarang(item.id)" class="btn btn-error btn-xs gap-1">
                  <i class="fas fa-trash"></i> Hapus
                </button>
              </td>
            </tr>
            <tr v-if="paginatedBarang.length === 0">
              <td colspan="5" class="text-center py-6 text-gray-400">
                <i class="fas fa-box-open text-3xl mb-2"></i>
                <p>Belum ada data barang</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="flex justify-center mt-4 gap-1 sm:gap-2 flex-wrap">
        <button
          @click="changePage(currentPage - 1)"
          :disabled="currentPage === 1"
          class="btn btn-xs sm:btn-sm btn-outline btn-primary"
        >
          «
        </button>
        <button
          v-for="page in totalPages"
          :key="page"
          @click="changePage(page)"
          class="btn btn-xs sm:btn-sm"
          :class="page === currentPage ? 'btn-primary' : 'btn-outline btn-primary'"
        >
          {{ page }}
        </button>
        <button
          @click="changePage(currentPage + 1)"
          :disabled="currentPage === totalPages"
          class="btn btn-xs sm:btn-sm btn-outline btn-primary"
        >
          »
        </button>
      </div>

      <!-- Modal Tambah Barang -->
      <transition name="fade-scale">
        <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
          <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
            <h2 class="text-lg font-bold text-blue-600 mb-4">Tambah Barang</h2>

            <!-- Nama Barang -->
            <div class="mb-4">
              <label class="block text-sm font-semibold text-blue-600 mb-1">Nama Barang</label>
              <input 
                v-model="form.nama" 
                type="text" 
                placeholder="Masukkan nama barang"
                class="input input-bordered w-full bg-white text-gray-800 
                      border border-gray-300 rounded-lg focus:ring-2 
                      focus:ring-blue-400 focus:outline-none"
              />
            </div>

            <!-- Satuan -->
            <div class="mb-4">
              <label class="block text-sm font-semibold text-blue-600 mb-1">Satuan</label>
              <select 
                v-model="form.satuan" 
                class="select select-bordered w-full bg-white text-gray-800 
                      border border-gray-300 rounded-lg focus:ring-2 
                      focus:ring-blue-400 focus:outline-none"
              >
                <option disabled value="">Pilih satuan</option>
                <option v-for="s in satuanOptions" :key="s" :value="s">{{ s }}</option>
              </select>
            </div>

            <!-- Kategori (khusus kelas) -->
            <div class="mb-4" v-if="activeTab === 'kelas'">
              <label class="block text-sm font-semibold text-blue-600 mb-1">Kategori</label>
              <select 
                v-model="form.kategori" 
                class="select select-bordered w-full bg-white text-gray-800 
                      border border-gray-300 rounded-lg focus:ring-2 
                      focus:ring-blue-400 focus:outline-none"
              >
                <option disabled value="">Pilih kategori</option>
                <option v-for="k in kategoriOptions" :key="k" :value="k">{{ k }}</option>
              </select>
            </div>

            <!-- Action -->
            <div class="flex justify-end gap-3 mt-6">
              <button @click="showModal = false" class="btn btn-outline btn-error">Batal</button>
              <button @click="saveBarang" class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white">Simpan</button>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </DashboardLayout>
</template>

<style scoped>
.fade-scale-enter-active,
.fade-scale-leave-active {
  transition: all 0.3s ease;
}
.fade-scale-enter-from {
  opacity: 0;
  transform: scale(0.9);
}
.fade-scale-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>
