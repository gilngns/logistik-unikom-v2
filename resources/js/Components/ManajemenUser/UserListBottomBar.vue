<script setup>
import UserPagination from '@/Components/ManajemenUser/UserPagination.vue'

const props = defineProps({
  currentPage: { type: Number, required: true },
  totalPages:  { type: Number, required: true },
  onChange:    { type: Function, required: true },
  shown:       { type: Number, required: true },   // paginatedUsers.length
  total:       { type: Number, required: true },   // props.users.length
  filtered:    { type: Number, default: null }     // filteredUsers.length (optional)
})
</script>

<template>
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mt-4 px-2 md:px-0">
    <p class="text-sm text-slate-600">
      Menampilkan {{ shown }} dari {{ total }} user
      <span v-if="filtered !== null" class="text-slate-500">
        (hasil pencarian: {{ filtered }})
      </span>
    </p>

    <UserPagination
      :currentPage="currentPage"
      :totalPages="totalPages"
      :onChange="onChange"
    />
  </div>
</template>
