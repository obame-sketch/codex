<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { CalendarDays, LoaderCircle, Search, Shield } from '@lucide/vue'
import PaginationControls from '../components/PaginationControls.vue'
import StatusBadge from '../components/StatusBadge.vue'
import { getApiFailure } from '../services/api'
import { getAdminTasks } from '../services/admin'
import { useDateFormat } from '../composables/useDateFormat'
import type { PaginationMeta } from '../types/api'
import type { Task } from '../types/task'

const { formatDate } = useDateFormat()
const filters = reactive({ page: 1, per_page: 10, search: '', status: '', priority: '' })
const tasks = ref<Task[]>([])
const meta = ref<PaginationMeta | null>(null)
const loading = ref(true)
const error = ref('')

async function load(page = filters.page) {
  filters.page = page
  loading.value = true
  error.value = ''
  try {
    const response = await getAdminTasks(filters)
    tasks.value = response.data
    meta.value = response.meta
  } catch (failure) {
    error.value = getApiFailure(failure, 'Les tâches ne peuvent pas être chargées.').message
  } finally {
    loading.value = false
  }
}

onMounted(() => load(1))
</script>

<template>
  <div class="page-stack">
    <section class="page-heading-row">
      <div><span class="eyebrow">ESPACE ADMINISTRATEUR</span><h1>Toutes les tâches</h1><p>Vue de supervision en lecture seule sur les tâches des comptes.</p></div>
      <div class="heading-count"><Shield :size="17" />{{ meta?.total ?? '—' }} tâche{{ meta?.total === 1 ? '' : 's' }}</div>
    </section>

    <div v-if="error" class="notice notice-error" role="alert"><span>{{ error }}</span><button class="text-button" @click="load()">Réessayer</button></div>
    <section class="panel task-panel">
      <form class="filters-bar" @submit.prevent="load(1)">
        <div class="search-input"><Search :size="17" /><input v-model.trim="filters.search" type="search" placeholder="Rechercher par titre…" aria-label="Rechercher une tâche" /></div>
        <select v-model="filters.status" class="filter-select" aria-label="Filtrer par statut" @change="load(1)">
          <option value="">Tous les statuts</option><option>en attente</option><option>en cours</option><option>terminée</option>
        </select>
        <select v-model="filters.priority" class="filter-select" aria-label="Filtrer par priorité" @change="load(1)">
          <option value="">Toutes les priorités</option><option>faible</option><option>moyenne</option><option>élevée</option>
        </select>
        <button class="button button-outline filter-submit" type="submit">Rechercher</button>
      </form>

      <div v-if="loading" class="loading-state"><LoaderCircle class="spin" :size="22" /> Chargement des tâches…</div>
      <div v-else-if="tasks.length" class="table-scroll">
        <table class="data-table">
          <thead><tr><th>Tâche</th><th>Propriétaire</th><th>Échéance</th><th>Priorité</th><th>Statut</th></tr></thead>
          <tbody>
            <tr v-for="task in tasks" :key="task.id">
              <td><div class="task-title-cell"><span class="task-check" :class="{ 'task-check-done': task.status === 'terminée' }"></span><div><strong>{{ task.title }}</strong><small>{{ task.description || 'Aucune description' }}</small></div></div></td>
              <td><div class="admin-owner"><span class="avatar avatar-table">{{ task.user?.name.slice(0, 1).toUpperCase() || '?' }}</span><span>{{ task.user?.name || 'Compte indisponible' }}</span></div></td>
              <td class="muted-cell"><CalendarDays :size="15" />{{ formatDate(task.due_date) }}</td>
              <td><StatusBadge :value="task.priority" /></td>
              <td><StatusBadge :value="task.status" /></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else-if="!error" class="empty-state"><span class="empty-icon"><Search :size="23" /></span><strong>Aucune tâche trouvée.</strong><p>Essayez d’autres filtres.</p></div>
      <PaginationControls v-if="meta && !loading && tasks.length" :meta="meta" @page="load" />
    </section>
  </div>
</template>
