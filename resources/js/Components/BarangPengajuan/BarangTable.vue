<script setup>
const props = defineProps({
  items: Array,
  activeTab: String,
  currentPage: Number,
  itemsPerPage: Number
})
const emit = defineEmits(['delete'])
</script>

<template>
  <table class="table w-full text-xs sm:text-sm md:text-base">
    <thead class="bg-gradient-to-r from-blue-50 to-cyan-50 text-gray-700">
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Satuan</th>
        <th v-if="props.activeTab==='kelas'">Kategori</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <tr
        v-for="(item, i) in props.items"
        :key="item.id"
        class="hover:bg-blue-50 transition"
      >
        <td class="text-gray-900">{{ (props.currentPage - 1) * props.itemsPerPage + i + 1 }}</td>
        <td class="font-medium text-gray-900">{{ item.nama }}</td>
        <td><span class="badge badge-outline badge-info">{{ item.satuan }}</span></td>
        <td v-if="props.activeTab==='kelas'">
          <span
            :class="item.kategori === 'Habis Pakai' ? 'badge badge-error' : 'badge badge-success'"
          >
            {{ item.kategori }}
          </span>
        </td>
        <td>
          <button @click="emit('delete', item.id)" class="btn btn-error btn-xs gap-1">
            <i class="fas fa-trash"></i> Hapus
          </button>
        </td>
      </tr>
      <tr v-if="props.items.length === 0">
        <td colspan="5" class="text-center py-6 text-gray-400">
          <i class="fas fa-box-open text-3xl mb-2"></i>
          <p>Belum ada data barang</p>
        </td>
      </tr>
    </tbody>
  </table>
</template>