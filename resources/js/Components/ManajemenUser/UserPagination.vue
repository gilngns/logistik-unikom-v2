<script setup>
import { computed } from 'vue'

const props = defineProps({
  currentPage: { type: Number, required: true },
  totalPages:  { type: Number, required: true },
  onChange:    { type: Function, required: true }
})

const windowSize = 2
const pages = computed(() => {
  const t = props.totalPages
  const c = props.currentPage
  const out = []

  if (t <= 1) return [1]

  const s = Math.max(2, c - windowSize)   
  const e = Math.min(t - 1, c + windowSize) 

  out.push(1) 

  if (s > 2) out.push('…')
  for (let p = s; p <= e; p++) out.push(p)
  if (e < t - 1) out.push('…')

  out.push(t)   
  return out
})

const go = (p) => {
  if (p < 1 || p > props.totalPages || p === props.currentPage) return
  props.onChange(p)
}
</script>

<template>
  <div class="flex flex-wrap items-center justify-center gap-2 mt-6 select-none">
    <!-- Prev -->
    <button
      class="flex items-center justify-center w-9 h-9 rounded-full border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition"
      :disabled="currentPage === 1"
      @click="go(currentPage - 1)"
    >
      <i class="fas fa-chevron-left text-sm"></i>
    </button>

    <!-- Pages -->
    <button
      v-for="(p, i) in pages"
      :key="i"
      class="w-9 h-9 flex items-center justify-center rounded-full border text-sm font-medium transition"
      :class="[
        p === '…'
          ? 'border-transparent text-slate-400 cursor-default'
          : (p === currentPage
              ? 'bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-600'
              : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100')
      ]"
      :disabled="p === '…'"
      @click="p !== '…' && go(p)"
    >
      {{ p }}
    </button>

    <!-- Next -->
    <button
      class="flex items-center justify-center w-9 h-9 rounded-full border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-40 transition"
      :disabled="currentPage === totalPages"
      @click="go(currentPage + 1)"
    >
      <i class="fas fa-chevron-right text-sm"></i>
    </button>
  </div>
</template>