<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import UserTable from '@/Components/ManajemenUser/UserTable.vue'
import UserModal from '@/Components/ManajemenUser/UserModal.vue'
import UserSearchBar from '@/Components/ManajemenUser/UserSearchBar.vue'
import EmptyState from '@/Components/ManajemenUser/EmptyState.vue'
import UserListBottomBar from '@/Components/ManajemenUser/UserListBottomBar.vue'

import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

const props = defineProps({ 
  users: Array,
  jabatans: Array,
  bagians: Array,
  sub_bagians: Array
})


/* Search */
const searchQuery = ref('')

const filteredUsers = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  if (!q) return props.users
  return props.users.filter(u => {
    const nip     = (u.profile?.nip ?? '').toString().toLowerCase()
    const nama    = (u.profile?.nama_lengkap ?? u.username ?? '').toLowerCase()
    const jabatan = (u.profile?.jabatan?.nama ?? '').toLowerCase()
    const bagian  = (u.profile?.bagian?.nama ?? '').toLowerCase()
    return nip.includes(q) || nama.includes(q) || jabatan.includes(q) || bagian.includes(q)
  })
})

/* Pagination */
const currentPage = ref(1)
const perPage = 10
watch(searchQuery, () => { currentPage.value = 1 })

const paginatedUsers = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredUsers.value.slice(start, start + perPage)
})
const totalPages = computed(() => Math.max(1, Math.ceil(filteredUsers.value.length / perPage)))
const handlePageChange = (p) => (currentPage.value = p)

/* Modal Edit/Delete */
const showEditModal = ref(false)
const selectedUser = ref(null)

const openEdit = (user) => { selectedUser.value = user; showEditModal.value = true }
const closeModal = () => (showEditModal.value = false)

const submitEdit = (form) => {
  form.put(`/manajemen-user/${selectedUser.value.id}`, {
    preserveScroll: true,
    onSuccess: () => { 
        toast.success('✅ User berhasil diupdate'); 
        showEditModal.value = false;
        router.reload();
    },
    onError: () => toast.error('❌ Gagal update user')
})
}

const openDelete = (user) => {
  if (confirm(`Yakin ingin menghapus user ${user.profile?.nama_lengkap ?? user.username}?`)) {
    router.delete(`/manajemen-user/${user.id}`, {
        preserveScroll: true,
        onSuccess: () => toast.success('🗑️ User berhasil dihapus'),
        onError: () => toast.error('❌ Gagal hapus user')
    })
  }
}

</script>

<template>
  <DashboardLayout title="Manajemen User" :user="$page.props.auth.user">
    <section class="w-full pt-2">
      <!-- Search -->
      <div class="mb-4 px-2 md:px-0 flex justify-end">
        <UserSearchBar v-model="searchQuery" />
      </div>

      <!-- Empty states -->
      <div v-if="props.users.length === 0" class="px-2 md:px-0">
        <EmptyState type="empty" title="Belum ada data user." subtitle="Tambahkan user terlebih dahulu." />
      </div>

      <div v-else-if="filteredUsers.length === 0" class="px-2 md:px-0">
        <EmptyState
          type="notfound"
          title="User tidak ditemukan"
          :subtitle="`Coba kata kunci lain atau <button class='underline' onclick='window.__resetSearch&&window.__resetSearch()'>reset pencarian</button>.`"
        />
      </div>

      <!-- Tabel + Bottom bar -->
      <template v-else>
        <UserTable
          :users="paginatedUsers"
          :onEdit="openEdit"
          :onDelete="openDelete"
          :startIndex="(currentPage - 1) * perPage"
        />

        <UserListBottomBar
          :currentPage="currentPage"
          :totalPages="totalPages"
          :onChange="handlePageChange"
          :shown="paginatedUsers.length"
          :total="props.users.length"
          :filtered="searchQuery ? filteredUsers.length : null"
        />
      </template>
    </section>

    <!-- Modal Edit -->
    <UserModal
      :show="showEditModal"
      :user="selectedUser"
      :onClose="closeModal"
      :onSubmit="submitEdit"
      :jabatans="props.jabatans"
      :bagians="props.bagians"
      :sub_bagians="props.sub_bagians"
    />
  </DashboardLayout>
</template>

<script>
// trik kecil untuk tombol "reset pencarian" di EmptyState notfound
if (typeof window !== 'undefined') {
  window.__resetSearch = () => {
    const ev = new Event('reset-search')
    window.dispatchEvent(ev)
  }
}
</script>
