<script setup>
const props = defineProps({
  show: Boolean,
  item: Object
})
const emit = defineEmits(['close'])
</script>

<template>
  <transition name="fade">
    <div v-if="props.show && props.item" class="fixed inset-0 z-50 flex items-center justify-center">
      <div class="absolute inset-0 bg-black bg-opacity-60" @click="emit('close')"></div>
      <div class="relative bg-white w-full max-w-lg rounded-xl shadow-2xl flex flex-col max-h-[80vh]">
        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-4 flex justify-between items-center text-white">
          <h3 class="font-bold flex items-center gap-2"><i class="fas fa-bullhorn"></i> Detail Pengumuman</h3>
          <button @click="emit('close')" class="text-xl">&times;</button>
        </div>
        <div class="p-6 space-y-4 overflow-y-auto">
        <!-- Judul -->
        <h2 class="text-xl font-semibold text-black">
            {{ props.item?.judul }}
        </h2>

        <!-- Meta -->
        <div class="text-sm text-gray-500 flex flex-col sm:flex-row sm:items-center sm:gap-4">
            <span>
            <i class="fas fa-user mr-1"></i>
            Dibuat oleh <b>{{ props.item?.user?.profile?.nama_lengkap || 'Admin' }}</b>
            </span>
            <span>
            <i class="fas fa-calendar-alt mr-1"></i>
            {{ new Date(props.item?.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
            </span>
            <span>
            <i class="fas fa-clock mr-1"></i>
            {{ new Date(props.item?.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
            </span>
        </div>

        <!-- Gambar -->
        <img
            v-if="props.item?.foto"
            :src="`/storage/${props.item.foto}`"
            class="w-full rounded-lg border"
        />

        <!-- Konten -->
        <div class="prose prose-sm max-w-none" v-html="props.item?.konten"></div>
        </div>
        <div class="px-6 py-3 border-t bg-gray-50 flex justify-end">
          <button @click="emit('close')" class="btn btn-primary">Tutup</button>
        </div>
      </div>
    </div>
  </transition>
</template>
