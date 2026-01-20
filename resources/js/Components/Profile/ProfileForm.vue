<script setup>
import { computed, watch } from 'vue'

const props = defineProps({
  form: Object,
  previewUrl: String,
  handleFileChange: Function,
  onSubmit: Function,
  jabatans: Array,
  bagians: Array
})

// Filter bagian berdasarkan jabatan_id (cast ke number agar cocok dengan data dari backend)
const filteredBagians = computed(() => {
  if (!props.form.jabatan_id) return []
  const jid = Number(props.form.jabatan_id)
  return props.bagians.filter(b => Number(b.jabatan_id) === jid)
})

// Safety: jika bagian yang tersimpan tidak ada di filtered list (misal user ganti jabatan), kosongkan
watch(filteredBagians, (list) => {
  if (!props.form.bagian_id) return
  const exists = list.some(b => String(b.id) === String(props.form.bagian_id))
  if (!exists) props.form.bagian_id = ''
})
</script>

<template>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Foto -->
    <div class="flex flex-col items-center">
      <img :src="props.previewUrl" class="w-32 h-32 rounded-full border object-cover mb-4 shadow-md" />
      <input id="foto" type="file" accept="image/*" @change="props.handleFileChange" class="hidden" />
      <label for="foto" class="cursor-pointer inline-block px-6 py-2 rounded-lg 
                    bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-medium 
                    shadow hover:opacity-90 transition">
        <i class="fas fa-upload mr-2"></i> Pilih Foto
      </label>
    </div>

    <!-- Form -->
    <div class="md:col-span-2 space-y-5">
      <!-- NIP -->
      <div>
        <label class="block text-sm font-semibold text-blue-600 mb-1">NIP</label>
        <input v-model="props.form.nip" type="text" class="input input-bordered w-full bg-white text-gray-800 border" />
      </div>

      <!-- Nama Lengkap -->
      <div>
        <label class="block text-sm font-semibold text-blue-600 mb-1">Nama Lengkap</label>
        <input v-model="props.form.nama_lengkap" type="text" class="input input-bordered w-full bg-white text-gray-800 border" />
      </div>

      <!-- Jenis Kelamin -->
      <div>
        <label class="block text-sm font-semibold text-blue-600 mb-2">Jenis Kelamin</label>
        <div class="flex gap-8">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" v-model="props.form.jenis_kelamin" value="Laki-laki" class="radio radio-primary" />
            <span class="text-gray-800">Laki-laki</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" v-model="props.form.jenis_kelamin" value="Perempuan" class="radio radio-primary" />
            <span class="text-gray-800">Perempuan</span>
          </label>
        </div>
      </div>

      <!-- Jabatan -->
      <div>
        <label class="block text-sm font-semibold text-blue-600 mb-1">Jabatan</label>
        <select
          v-model="props.form.jabatan_id"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm"
        >
          <option value="">-- Pilih Jabatan --</option>
          <option v-for="j in props.jabatans" :key="`j-${j.id}`" :value="String(j.id)">
            {{ j.nama }}
          </option>
        </select>
      </div>

      <!-- Bagian -->
      <div>
        <label class="block text-sm font-semibold text-blue-600 mb-1">Bagian</label>
        <select
          v-model="props.form.bagian_id"
          :disabled="!props.form.jabatan_id"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-gray-100 disabled:cursor-not-allowed"
        >
          <option value="">-- Pilih Bagian --</option>
          <option v-for="b in filteredBagians" :key="`b-${b.id}`" :value="String(b.id)">
            {{ b.nama }}
          </option>
        </select>
      </div>
    </div>
  </div>

  <!-- Action -->
  <div class="flex justify-end mt-8">
    <button @click="props.onSubmit"
            class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-8 rounded-lg shadow-md hover:opacity-90 transition"
            :disabled="props.form.processing">
      Simpan Perubahan
    </button>
  </div>
</template>
