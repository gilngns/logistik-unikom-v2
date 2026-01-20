<script setup>
const props = defineProps({
  type: { type: String, default: 'empty' },
  title: { type: String, required: true },
  subtitle: { type: String, default: '' }
})
</script>

<template>
  <div
    :class="[
      'border rounded-xl p-6 text-center',
      type === 'empty'
        ? 'border-slate-200 bg-slate-50 text-slate-600'
        : 'border-amber-200 bg-amber-50 text-amber-800'
    ]"
  >
    <i
      :class="[
        'text-2xl mb-2',
        type === 'empty' ? 'fas fa-users-slash text-slate-400' : 'fas fa-search-minus text-amber-600'
      ]"
    />
    <p class="font-medium">{{ title }}</p>
    <p v-if="subtitle" class="text-sm opacity-80" v-html="subtitle"></p>
  </div>
</template>
