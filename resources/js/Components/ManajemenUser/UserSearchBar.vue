<script setup>
import { onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },       // v-model
  placeholder: { type: String, default: 'Cari NIP, nama, jabatan, atau bagian…' }
})
const emit = defineEmits(['update:modelValue', 'clear'])

const onInput = (e) => emit('update:modelValue', e.target.value)
const clear = () => { emit('update:modelValue', ''); emit('clear') }

const onKey = (e) => {
  if (e.key === 'Escape' && props.modelValue) clear()
}
onMounted(() => window.addEventListener('keydown', onKey))
onBeforeUnmount(() => window.removeEventListener('keydown', onKey))
</script>

<template>
  <div class="relative w-full md:max-w-md">
    <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-indigo-100 to-sky-100 opacity-60 pointer-events-none"></div>
    <div class="relative">
      <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
      <input
        :value="modelValue"
        @input="onInput"
        :placeholder="placeholder"
        type="text"
        class="w-full pl-9 pr-10 py-2 rounded-xl border border-slate-300 bg-white text-slate-900
               shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400
               placeholder:text-slate-400"
      />
      <button
        v-if="modelValue"
        @click="clear"
        class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
        aria-label="Clear" title="Bersihkan (Esc)"
      >
        <i class="fas fa-times-circle"></i>
      </button>
    </div>
  </div>
</template>
