<script setup>
const props = defineProps({
  item: Object
})
const emit = defineEmits(['detail', 'edit', 'delete'])
</script>

<template>
  <div class="bg-white border border-gray-200 rounded-xl shadow p-6 flex gap-6">
    <div class="w-40 flex-shrink-0">
      <img v-if="item.foto" :src="`/storage/${item.foto}`" class="rounded-lg w-full h-28 object-cover border" />
      <div v-else class="w-full h-28 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
        <i class="fas fa-image text-2xl"></i>
      </div>
    </div>
    <div class="flex-1">
      <h2 class="text-lg font-semibold text-gray-900 mb-1">{{ item.judul }}</h2>
      <div class="text-xs text-gray-500 flex items-center gap-3 mb-2">
        <span><i class="fas fa-user mr-1"></i>{{ item.user?.profile?.nama_lengkap || 'Admin' }}</span>
        <span><i class="fas fa-clock mr-1"></i>{{ new Date(item.created_at).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}) }}</span>
        <span><i class="fas fa-calendar-alt mr-1"></i>{{ new Date(item.created_at).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}) }}</span>
      </div>
      <div class="prose prose-sm max-w-none text-gray-700" v-html="item.konten"></div>
      <div class="mt-3 flex gap-2">
        <button @click="emit('detail', item)" class="btn btn-xs btn-info"><i class="fas fa-eye"></i> Detail</button>
        <button @click="emit('edit', item)" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i> Edit</button>
        <button @click="emit('delete', item.id)" class="btn btn-xs btn-error"><i class="fas fa-trash"></i> Hapus</button>
      </div>
    </div>
  </div>
</template>
