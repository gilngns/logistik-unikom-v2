<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import ProfileTabs from '@/Components/Profile/ProfileTabs.vue'
import ProfileForm from '@/Components/Profile/ProfileForm.vue'
import AccountForm from '@/Components/Profile/AccountForm.vue'
import { useForm } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { toast } from 'vue-sonner'

const props = defineProps({
  user: Object,
  jabatans: Array,
  bagians: Array
})

const activeTab = ref('profil')

const previewUrl = ref(
  props.user.profile?.foto ? `/storage/${props.user.profile.foto}` : '/default.png'
)

const formProfil = useForm({
  nip: props.user.profile?.nip || '',
  nama_lengkap: props.user.profile?.nama_lengkap || '',
  jenis_kelamin: props.user.profile?.jenis_kelamin || '',
  // NOTE: v-model select akan jadi string. Simpan sebagai string, nanti di child di-cast Number() saat filter.
  jabatan_id: props.user.profile?.jabatan_id ? String(props.user.profile.jabatan_id) : '',
  bagian_id: props.user.profile?.bagian_id ? String(props.user.profile.bagian_id) : '',
  foto: null
})

const formAkun = useForm({
  email: props.user.email || '',
  username: props.user.username || '',
  password: ''
})

const handleFileChange = (e) => {
  const file = e.target.files[0]
  if (file) {
    formProfil.foto = file
    previewUrl.value = URL.createObjectURL(file)
  }
}

// Kalau ganti tab ke "akun", tidak kirim ProfileForm.
const submitProfil = () => {
  formProfil.post('/profil/update', {
    forceFormData: true,
    onSuccess: () => toast.success('Profil berhasil diupdate ✅'),
    onError: () => toast.error('Gagal mengupdate profil ❌')
  })
}

const submitAkun = () => {
  formAkun.post('/akun/update', {
    onSuccess: () => toast.success('Akun berhasil diupdate ✅'),
    onError: () => toast.error('Gagal mengupdate akun ❌')
  })
}

// Safety: kalau jabatan berubah, kosongkan bagian agar user memilih ulang bagian yang valid
watch(() => formProfil.jabatan_id, () => {
  formProfil.bagian_id = ''
})
</script>

<template>
  <DashboardLayout title="Profil" :user="$page.props.auth.user">
    <div class="max-w-4xl mx-auto space-y-6">
      <ProfileTabs :activeTab="activeTab" :setTab="(tab) => (activeTab = tab)" />

      <div class="bg-white shadow rounded-xl p-8 text-gray-800">
        <ProfileForm
          v-if="activeTab === 'profil'"
          :form="formProfil"
          :preview-url="previewUrl"
          :handle-file-change="handleFileChange"
          :on-submit="submitProfil"
          :jabatans="props.jabatans"
          :bagians="props.bagians"
        />

        <AccountForm
          v-else
          :form="formAkun"
          :onSubmit="submitAkun"
        />
      </div>
    </div>
  </DashboardLayout>
</template>
