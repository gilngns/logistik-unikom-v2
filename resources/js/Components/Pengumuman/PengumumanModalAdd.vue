<script setup>
import { watch, nextTick } from 'vue'
import Quill from 'quill'
import 'quill/dist/quill.snow.css'

const props = defineProps({
  show: Boolean,
  form: Object
})
const emit = defineEmits(['close', 'save', 'file'])

let quillInstance = null

// ✅ Re-init editor setiap kali modal dibuka / ditutup
watch(
  () => props.show,
  async (val) => {
    if (val) {
      // Modal dibuka
      await nextTick()
      quillInstance = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis isi pengumuman...',
        modules: {
          toolbar: [
            [{ header: [1, 2, false] }],
            ['bold', 'italic', 'underline'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link', 'image']
          ]
        }
      })
      quillInstance.on('text-change', () => {
        props.form.konten = quillInstance.root.innerHTML
      })
      quillInstance.root.innerHTML = props.form.konten || ''
    } else {
      // Modal ditutup → reset editor
      if (quillInstance) {
        quillInstance.off('text-change')
        quillInstance = null
      }
    }
  }
)
</script>

<template>
  <transition name="fade">
    <div v-if="props.show" class="fixed inset-0 z-50 flex items-center justify-center">
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-60" @click="emit('close')"></div>

      <!-- Modal box -->
      <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg relative z-10 flex flex-col max-h-[85vh]">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-4 text-white font-bold rounded-t-xl">
          Buat Pengumuman
        </div>

        <!-- Body -->
        <div class="p-6 space-y-4 overflow-y-auto flex-1 text-gray-900">
          <!-- Judul -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Judul</label>
            <input
              v-model="props.form.judul"
              type="text"
              placeholder="Masukkan judul"
              class="input input-bordered w-full bg-white text-gray-800 placeholder-gray-400
                     border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
            />
          </div>

          <!-- Konten -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Konten</label>
            <div id="editor" class="h-48 border rounded bg-white text-gray-900"></div>
          </div>

          <!-- Lampiran -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Lampiran</label>
            <input
              type="file"
              @change="emit('file', $event)"
              class="file-input file-input-bordered w-full bg-white text-gray-800"
            />
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t flex justify-end gap-2 bg-gray-50 rounded-b-xl">
          <button @click="emit('close')" class="btn btn-outline btn-error">Batal</button>
          <button @click="emit('save')" class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white">
            Simpan
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>
