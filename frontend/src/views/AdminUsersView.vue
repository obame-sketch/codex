<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { LoaderCircle, Search, ShieldCheck, UserRound } from '@lucide/vue'
import PaginationControls from '../components/PaginationControls.vue'
import { getApiFailure } from '../services/api'
import { getUsers, setUserRole } from '../services/admin'
import { useAuthStore } from '../stores/auth'
import type { PaginationMeta } from '../types/api'
import type { User, UserRole } from '../types/user'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()
const filters = reactive<{ page: number; per_page: number; search: string; role: UserRole | '' }>({
  page: 1,
  per_page: 10,
  search: '',
  role: '',
})
const users = ref<User[]>([])
const meta = ref<PaginationMeta | null>(null)
const loading = ref(true)
const error = ref('')
const updating = ref<number | null>(null)

async function load(page = filters.page) {
  filters.page = page
  loading.value = true
  error.value = ''
  try {
    const response = await getUsers(filters)
    users.value = response.data
    meta.value = response.meta
  } catch (failure) {
    error.value = getApiFailure(failure, 'La liste des utilisateurs ne peut pas être chargée.').message
  } finally {
    loading.value = false
  }
}

async function changeRole(user: User, role: UserRole) {
  if (role === user.role) return
  if (!window.confirm(`Modifier le rôle de ${user.name} en « ${role} » ?`)) return
  updating.value = user.id
  error.value = ''
  try {
    const updated = await setUserRole(user.id, role)
    users.value = users.value.map((item) => item.id === updated.id ? updated : item)
    if (auth.user?.id === updated.id) {
      auth.user = updated
      if (updated.role !== 'admin') await router.replace({ name: 'dashboard' })
    }
  } catch (failure) {
    error.value = getApiFailure(failure, 'Le rôle n’a pas pu être modifié.').message
  } finally {
    updating.value = null
  }
}

onMounted(() => load(1))
</script>

<template>
  <div class="page-stack">
    <section class="page-heading-row">
      <div><span class="eyebrow">ESPACE ADMINISTRATEUR</span><h1>Utilisateurs</h1><p>Consultez les comptes et gérez leurs rôles.</p></div>
      <div class="heading-count"><UserRound :size="17" />{{ meta?.total ?? '—' }} compte{{ meta?.total === 1 ? '' : 's' }}</div>
    </section>

    <div v-if="error" class="notice notice-error" role="alert"><span>{{ error }}</span><button class="text-button" @click="load()">Réessayer</button></div>
    <section class="panel task-panel">
      <form class="filters-bar" @submit.prevent="load(1)">
        <div class="search-input"><Search :size="17" /><input v-model.trim="filters.search" type="search" placeholder="Nom ou adresse e-mail…" aria-label="Rechercher un utilisateur" /></div>
        <select v-model="filters.role" class="filter-select" aria-label="Filtrer par rôle" @change="load(1)">
          <option value="">Tous les rôles</option><option value="user">Utilisateur</option><option value="admin">Administrateur</option>
        </select>
        <button class="button button-outline filter-submit" type="submit">Rechercher</button>
      </form>

      <div v-if="loading" class="loading-state"><LoaderCircle class="spin" :size="22" /> Chargement des comptes…</div>
      <div v-else-if="users.length" class="table-scroll">
        <table class="data-table">
          <thead><tr><th>Utilisateur</th><th>Adresse e-mail</th><th>Rôle</th><th>Compte créé</th></tr></thead>
          <tbody>
            <tr v-for="user in users" :key="user.id">
              <td><div class="user-cell"><span class="avatar avatar-table">{{ user.name.slice(0, 1).toUpperCase() }}</span><strong>{{ user.name }}</strong></div></td>
              <td class="muted-cell">{{ user.email }}</td>
              <td>
                <label class="sr-only" :for="`role-${user.id}`">Rôle de {{ user.name }}</label>
                <div class="role-control"><ShieldCheck :size="15" /><select :id="`role-${user.id}`" :value="user.role" class="role-select" :disabled="updating === user.id" @change="changeRole(user, ($event.target as HTMLSelectElement).value as UserRole)">
                  <option value="user">Utilisateur</option><option value="admin">Administrateur</option>
                </select><LoaderCircle v-if="updating === user.id" class="spin" :size="14" /></div>
              </td>
              <td class="muted-cell">{{ user.created_at ? new Intl.DateTimeFormat('fr-FR', { dateStyle: 'medium' }).format(new Date(user.created_at)) : '—' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else-if="!error" class="empty-state"><span class="empty-icon"><UserRound :size="23" /></span><strong>Aucun compte trouvé.</strong><p>Modifiez les critères de recherche.</p></div>
      <PaginationControls v-if="meta && !loading && users.length" :meta="meta" @page="load" />
    </section>
  </div>
</template>
