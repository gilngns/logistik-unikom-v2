<script setup>
const props = defineProps({
  activeTab: String,
  setTab: Function
})
</script>

<template>
  <div class="flex space-x-4 border-b">
    <button
      @click="props.setTab('profil')"
      :class="['px-4 py-2 font-semibold', props.activeTab === 'profil' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700']">
      Profil
    </button>
    <button
      @click="props.setTab('akun')"
      :class="['px-4 py-2 font-semibold', props.activeTab === 'akun' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700']">
      Akun
    </button>
  </div>
</template>
