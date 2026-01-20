<script setup>
import { watch, nextTick } from 'vue'
import Quill from 'quill'
import 'quill/dist/quill.snow.css'

const props = defineProps({
  show: Boolean,
  item: Object
})
const emit = defineEmits(['close', 'update', 'file'])

let quillEdit = null

watch(
  () => props.show,
  async (val) => {
    if (val) {
      await nextTick()
      if (quillEdit) {
        quillEdit.off('text-change')
        quillEdit = null
        document.querySelector('#editorEdit').innerHTML = ''
      }
      quillEdit = new Quill('#editorEdit', {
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
      quillEdit.root.innerHTML = props.item?.konten || ''
      quillEdit.on('text-change', () => {
        props.item.konten = quillEdit.root.innerHTML
      })
    } else {
      if (quillEdit) {
        quillEdit.off('text-change')
        quillEdit = null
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
      <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl relative z-10 flex flex-col max-h-[85vh]">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-4 text-white flex justify-between items-center rounded-t-xl">
          <h2 class="font-bold"><i class="fas fa-edit mr-2"></i> Edit Pengumuman</h2>
          <button @click="emit('close')" class="text-xl hover:text-gray-200">&times;</button>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-4 overflow-y-auto flex-1 text-gray-900">
          <!-- Judul -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Judul</label>
            <input
              v-model="props.item.judul"
              type="text"
              placeholder="Masukkan judul"
              class="input input-bordered w-full bg-white text-gray-800 placeholder-gray-400
                     border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
            />
          </div>

          <!-- Konten -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Konten</label>
            <div id="editorEdit" class="h-40 border rounded bg-white text-gray-900"></div>
          </div>

          <!-- Lampiran -->
          <div>
            <label class="block text-sm font-semibold text-blue-600 mb-1">Lampiran</label>
            <input
              type="file"
              @change="emit('file',$event)"
              class="file-input file-input-bordered w-full bg-white text-gray-800"
            />
            <div v-if="props.item?.foto" class="mt-3">
              <img
                :src="typeof props.item.foto === 'string' ? `/storage/${props.item.foto}` : URL.createObjectURL(props.item.foto)"
                class="h-32 rounded border object-contain"
              />
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-2 rounded-b-xl">
          <button @click="emit('close')" class="btn btn-outline btn-error">Batal</button>
          <button @click="emit('update')" class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white">
            <i class="fas fa-save mr-1"></i> Update
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>
