<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import PengumumanList from '@/Components/Pengumuman/PengumumanList.vue'
import PengumumanModalAdd from '@/Components/Pengumuman/PengumumanModalAdd.vue'
import PengumumanModalDetail from '@/Components/Pengumuman/PengumumanModalDetail.vue'
import PengumumanModalEdit from '@/Components/Pengumuman/PengumumanModalEdit.vue'
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import axios from 'axios'
import { toast } from 'vue-sonner'

const props = defineProps({ pengumuman: Array })

// state
const showAdd = ref(false)
const showDetail = ref(false)
const showEdit = ref(false)
const detailItem = ref(null)
const editItem = ref(null)
const form = ref({ judul: '', konten: '', foto: null })

// save
const savePengumuman = async () => {
  const data = new FormData()
  data.append('judul', form.value.judul)
  data.append('konten', form.value.konten)
  if (form.value.foto) data.append('foto', form.value.foto)

  try {
    await axios.post('/pengumuman', data)
    toast.success('Pengumuman berhasil ditambahkan')

    // ✅ reload data dari server tanpa full reload
    router.reload({ only: ['pengumuman'] })

    // reset modal
    form.value = { judul: '', konten: '', foto: null }
    showAdd.value = false
  } catch {
    toast.error('Gagal tambah pengumuman')
  }
}

// update
const updatePengumuman = () => {
  const data = new FormData()
  data.append('judul', editItem.value.judul)
  data.append('konten', editItem.value.konten)
  if (editItem.value.foto instanceof File) data.append('foto', editItem.value.foto)
  data.append('_method', 'PUT')
  router.post(`/pengumuman/${editItem.value.id}`, data, {
    onSuccess: () => { toast.success('Berhasil update'); showEdit.value = false }
  })
}

// delete
const deletePengumuman = (id) => {
  if (confirm('Yakin hapus?')) {
    router.delete(`/pengumuman/${id}`, { onSuccess: () => toast.success('Dihapus ✅') })
  }
}
</script>

<template>
  <DashboardLayout title="Manajemen Pengumuman" :user="$page.props.auth.user">
    <div>
      <PengumumanList
        :items="props.pengumuman"
        @detail="i => { detailItem = i; showDetail = true }"
        @edit="i => { editItem = i; showEdit = true }"
        @delete="deletePengumuman"
      />

      <!-- Floating button -->
      <button 
        @click="showAdd = true" 
        class="btn btn-circle bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-lg hover:scale-110 transition 
              w-14 h-14 text-2xl fixed bottom-8 right-8"
      >
        <i class="fas fa-plus"></i>
      </button>

      <!-- Modals -->
      <PengumumanModalAdd
        :show="showAdd"
        :form="form"
        @close="showAdd=false"
        @save="savePengumuman"
        @file="e => form.foto = e.target.files[0]"
      />

      <PengumumanModalDetail
        :show="showDetail"
        :item="detailItem"
        @close="showDetail=false"
      />

      <PengumumanModalEdit
        :show="showEdit"
        :item="editItem"
        @close="showEdit=false"
        @update="updatePengumuman"
        @file="e => editItem.foto = e.target.files[0]"
      />
    </div>
  </DashboardLayout>
</template>
