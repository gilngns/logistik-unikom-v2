<script setup>
import PengumumanCard from './PengumumanCard.vue'

const props = defineProps({
  items: { type: Array, default: () => [] }
})
const emit = defineEmits(['detail', 'edit', 'delete'])
</script>

<template>
  <!-- Empty State -->
  <div v-if="!items.length" class="flex flex-col items-center justify-center py-24 bg-white rounded-xl shadow border border-gray-200">
    <!-- Icon -->
    <div class="flex items-center justify-center w-20 h-20 rounded-full bg-blue-100 mb-6">
      <i class="fas fa-bullhorn text-4xl text-blue-500"></i>
    </div>

    <!-- Text -->
    <h2 class="text-xl font-semibold text-gray-800">Belum Ada Pengumuman</h2>
    <p class="text-gray-500 mt-2 text-center max-w-sm">
      Tekan tombol <span class="font-semibold text-blue-600">+</span> di kanan bawah untuk membuat pengumuman baru.
    </p>
  </div>

  <!-- List -->
  <div v-else class="space-y-4">
    <PengumumanCard
      v-for="item in items"
      :key="item.id"
      :item="item"
      @detail="emit('detail', $event)"
      @edit="emit('edit', $event)"
      @delete="emit('delete', $event)"
    />
  </div>
</template>
