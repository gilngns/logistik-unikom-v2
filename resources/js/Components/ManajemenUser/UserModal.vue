<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref, watch, onMounted, onBeforeUnmount, nextTick, computed } from 'vue'

const props = defineProps({
  show: Boolean,
  user: Object,
  onClose: Function,
  onSubmit: Function,
  jabatans: Array, 
  bagians: Array,
  sub_bagians: Array   
})

const form = useForm({
  nip: '',
  nama_lengkap: '',
  email: '',
  username: '',
  password: '',
  jenis_kelamin: 'Laki-laki', // default sesuai DB
  jabatan_id: '',
  bagian_id: '',
  sub_bagian_id: '',
})

function fillFromUser(u) {
  form.nip  = u?.profile?.nip ?? ''
  form.nama_lengkap = u?.profile?.nama_lengkap ?? u?.username ?? ''
  form.email = u?.email ?? ''
  form.username = u?.username ?? ''
  form.password = ''
  form.jenis_kelamin = u?.profile?.jenis_kelamin ?? 'Laki-laki'
  form.jabatan_id = u?.profile?.jabatan?.id ?? ''
  form.bagian_id  = u?.profile?.bagian?.id ?? ''
  form.sub_bagian_id = u?.profile?.sub_bagian?.id ?? ''
}

watch(() => props.user, (u) => { if (u) fillFromUser(u) }, { immediate: true })

const filteredBagians = computed(() =>
  (props.bagians ?? []).filter(b => b.jabatan_id === form.jabatan_id)
)
const filteredSubBagians = computed(() =>
  (props.sub_bagians ?? []).filter(sb => sb.bagian_id === form.bagian_id)
)

const firstRef = ref(null)
const onKey = (e) => { if (e.key === 'Escape' && props.show) props.onClose?.() }
watch(() => props.show, async (v) => {
  document.body.style.overflow = v ? 'hidden' : ''
  if (v) { await nextTick(); firstRef.value?.focus() }
})
onMounted(() => window.addEventListener('keydown', onKey))
onBeforeUnmount(() => { window.removeEventListener('keydown', onKey); document.body.style.overflow = '' })

const submit = () => {
  if (typeof props.onSubmit === 'function') return props.onSubmit(form)
}
</script>

<template>
  <transition name="fade-scale">
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center">
      <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="onClose?.()"></div>

      <form @submit.prevent="submit" class="relative bg-white w-full max-w-3xl rounded-2xl shadow-2xl p-6 z-10" @click.stop>
        <!-- header -->
        <div class="flex items-center gap-2 mb-6 border-b pb-3">
          <i class="fas fa-pen text-blue-600"></i>
          <h3 class="font-bold text-xl text-blue-600">Edit akun</h3>
        </div>

        <!-- body -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 max-h-[70vh] overflow-y-auto pr-2">
          <div>
            <label class="label-black">NIP</label>
            <input ref="firstRef" v-model="form.nip" type="text" class="input" placeholder="Masukkan NIP" />
          </div>
          <div>
            <label class="label-black">Nama Lengkap</label>
            <input v-model="form.nama_lengkap" type="text" class="input" placeholder="Masukkan nama lengkap" />
          </div>
          <div>
            <label class="label-black">Email</label>
            <input v-model="form.email" type="email" class="input" placeholder="Masukkan email" />
          </div>
          <div>
            <label class="label-black">Username</label>
            <input v-model="form.username" type="text" class="input" placeholder="Masukkan username" />
          </div>
          <div class="md:col-span-2">
            <label class="label-black">Password (kosongkan jika tidak diubah)</label>
            <input v-model="form.password" type="password" class="input" placeholder="••••••••" autocomplete="new-password" />
          </div>

          <!-- Jenis Kelamin -->
          <div class="md:col-span-2">
            <label class="label-black">Jenis Kelamin</label>
            <div class="flex items-center gap-6 mt-1">
              <label class="inline-flex items-center gap-2">
                <input type="radio" value="Laki-laki" v-model="form.jenis_kelamin" />
                <span class="text-slate-900">Laki-laki</span>
              </label>
              <label class="inline-flex items-center gap-2">
                <input type="radio" value="Perempuan" v-model="form.jenis_kelamin" />
                <span class="text-slate-900">Perempuan</span>
              </label>
            </div>
          </div>

          <div>
            <label class="label-black">Jabatan</label>
            <select v-model="form.jabatan_id" class="select">
              <option value="" disabled>Pilih jabatan…</option>
              <option v-for="jab in props.jabatans" :key="jab.id" :value="jab.id">{{ jab.nama }}</option>
            </select>
          </div>

          <div v-if="form.jabatan_id">
            <label class="label-black">Unit / Bagian</label>
            <select v-model="form.bagian_id" class="select">
              <option value="" disabled>Pilih unit…</option>
              <option v-for="bag in filteredBagians" :key="bag.id" :value="bag.id">{{ bag.nama }}</option>
            </select>
          </div>
        </div>

        <div v-if="form.bagian_id && filteredSubBagians.length > 0">
          <label class="label-black">Sub Bagian / Prodi</label>
          <select v-model="form.sub_bagian_id" class="select">
            <option value="" disabled>Pilih sub bagian…</option>
            <option v-for="sb in filteredSubBagians" :key="sb.id" :value="sb.id">{{ sb.nama }}</option>
          </select>
        </div>

        <!-- footer -->
        <div class="flex justify-end gap-3 mt-6">
          <button type="button" class="btn btn-danger" @click="onClose?.()">Batal</button>
          <button type="submit" class="btn btn-primary" :disabled="form.processing">
            <span v-if="form.processing" class="animate-pulse">Menyimpan…</span>
            <span v-else>Simpan</span>
          </button>
        </div>
      </form>
    </div>
  </transition>
</template>

<style scoped>
.label-black { @apply block text-sm font-medium text-slate-900; }
.input { @apply w-full mt-1 px-3 py-2 border rounded-lg text-slate-900 bg-white placeholder-slate-400 border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none; }
.select { @apply w-full mt-1 px-3 py-2 border rounded-lg bg-white text-slate-900 border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none; }
.btn-primary { @apply px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition; }
.btn-danger  { @apply px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-slate-800 transition; }
.fade-scale-enter-active, .fade-scale-leave-active { transition: all .25s ease; }
.fade-scale-enter-from, .fade-scale-leave-to { opacity: 0; transform: scale(.96); }
</style>
