<script setup>
const props = defineProps({
  show: Boolean,
  activeTab: String,
  form: Object,
  satuanOptions: Array,
  kategoriOptions: Array
})
const emit = defineEmits(['close', 'save'])
</script>

<template>
  <transition name="fade-scale">
    <div v-if="props.show" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
      <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-bold text-blue-600 mb-4">Tambah Barang</h2>

        <!-- Nama Barang -->
        <div class="mb-4">
          <label class="block text-sm font-semibold text-blue-600 mb-1">Nama Barang</label>
          <input 
            v-model="props.form.nama" 
            type="text" 
            placeholder="Masukkan nama barang"
            class="input input-bordered w-full bg-white text-gray-800 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
          />
        </div>

        <!-- Satuan -->
        <div class="mb-4">
          <label class="block text-sm font-semibold text-blue-600 mb-1">Satuan</label>
          <select 
            v-model="props.form.satuan" 
            class="select select-bordered w-full bg-white text-gray-800 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
          >
            <option disabled value="">Pilih satuan</option>
            <option v-for="s in props.satuanOptions" :key="s" :value="s">{{ s }}</option>
          </select>
        </div>

        <!-- Kategori (khusus kelas) -->
        <div class="mb-4" v-if="props.activeTab === 'kelas'">
          <label class="block text-sm font-semibold text-blue-600 mb-1">Kategori</label>
          <select 
            v-model="props.form.kategori" 
            class="select select-bordered w-full bg-white text-gray-800 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
          >
            <option disabled value="">Pilih kategori</option>
            <option v-for="k in props.kategoriOptions" :key="k" :value="k">{{ k }}</option>
          </select>
        </div>

        <!-- Action -->
        <div class="flex justify-end gap-3 mt-6">
          <button @click="emit('close')" class="btn btn-outline btn-error">Batal</button>
          <button @click="emit('save')" class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white">Simpan</button>
        </div>
      </div>
    </div>
  </transition>
</template>