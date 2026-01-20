<script setup>
const props = defineProps({
  form: Object,
  onSubmit: Function
})
</script>

<template>
  <div class="space-y-5">
    <div>
      <label class="block text-sm font-semibold text-blue-600 mb-1">Email</label>
      <input v-model="props.form.email" type="email" class="input input-bordered w-full bg-white text-gray-800 border" />
    </div>

    <div>
      <label class="block text-sm font-semibold text-blue-600 mb-1">Username</label>
      <input v-model="props.form.username" type="text" class="input input-bordered w-full bg-white text-gray-800 border" />
    </div>

    <div>
      <label class="block text-sm font-semibold text-blue-600 mb-1">Password Baru</label>
      <input v-model="props.form.password" type="password" placeholder="Ganti Password" class="input input-bordered w-full bg-white text-gray-800 border" />
    </div>
  </div>

  <div class="flex justify-end mt-8">
    <button @click="props.onSubmit"
            class="btn bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-8 rounded-lg shadow-md hover:opacity-90 transition"
            :disabled="props.form.processing">
      Update
    </button>
  </div>
</template>
