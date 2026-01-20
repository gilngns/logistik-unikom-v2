<script setup>
const props = defineProps({
  users: Array,
  onEdit: Function,
  onDelete: Function,
  startIndex: Number
})
</script>

<template>
  <div class="w-full">
    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse text-sm text-slate-900">
        <!-- THEAD -->
        <thead class="bg-indigo-600 text-white">
          <tr>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">No</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">NIP</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">Nama</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">Jabatan</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">Bagian</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-left">Sub Bagian / Prodi</th>
            <th class="border border-indigo-500/40 px-3 py-2 text-center">Aksi</th>
          </tr>
        </thead>

        <!-- TBODY -->
        <tbody>
          <tr
            v-for="(user, i) in props.users"
            :key="user.id"
            class="odd:bg-white even:bg-slate-50 hover:bg-indigo-50/60 transition-colors"
          >
            <td class="border border-slate-200 px-3 py-2 whitespace-nowrap">
              {{ props.startIndex + i + 1 }}
            </td>

            <td class="border border-slate-200 px-3 py-2 whitespace-nowrap">
              {{ user.profile?.nip ?? '-' }}
            </td>

            <td class="border border-slate-200 px-3 py-2">
              <div class="truncate max-w-[200px]" :title="user.profile?.nama_lengkap ?? user.username">
                {{ user.profile?.nama_lengkap ?? user.username }}
              </div>
            </td>

            <td class="border border-slate-200 px-3 py-2">
              {{ user.profile?.jabatan?.nama ?? '-' }}
            </td>

            <td class="border border-slate-200 px-3 py-2">
              {{ user.profile?.bagian?.nama ?? '-' }}
            </td>

            <td class="border border-slate-200 px-3 py-2">
              {{ user.profile?.sub_bagian?.nama ?? '-' }}
            </td>

            <td class="border border-slate-200 px-3 py-2">
              <div class="flex gap-2 justify-center">
                <button
                  @click="props.onEdit && props.onEdit(user)"
                  class="px-2.5 py-1.5 rounded-md border border-indigo-300 text-indigo-700 hover:bg-indigo-50"
                  aria-label="Edit"
                >
                  <i class="fas fa-pen text-xs"></i>
                </button>
                <button
                  @click="props.onDelete && props.onDelete(user)"
                  class="px-2.5 py-1.5 rounded-md border border-rose-300 text-rose-700 hover:bg-rose-50"
                  aria-label="Hapus"
                >
                  <i class="fas fa-trash text-xs"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
