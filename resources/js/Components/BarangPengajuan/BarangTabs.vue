<script setup>
const props = defineProps({
  tabs: Array,
  activeTab: String
})
const emit = defineEmits(['change'])
</script>

<template>
  <div class="flex flex-wrap gap-4 md:gap-6 border-b mb-6">
    <button
      v-for="tab in props.tabs"
      :key="tab.value"
      @click="emit('change', tab.value)"
      class="relative pb-2 font-semibold transition-colors duration-300 flex items-center gap-2 text-sm md:text-base"
      :class="props.activeTab === tab.value ? 'text-blue-600' : 'text-gray-600 hover:text-blue-500'"
    >
      <i :class="tab.icon"></i>
      <span class="tracking-wide">{{ tab.label.toUpperCase() }}</span>
      <span
        class="absolute left-0 -bottom-[2px] h-[3px] w-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full scale-x-0 transition-transform duration-300"
        :class="props.activeTab === tab.value ? 'scale-x-100' : ''"
      ></span>
    </button>
  </div>
</template>
