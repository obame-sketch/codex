<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { CalendarDays, LoaderCircle, Pencil, Plus, Search, Trash2 } from '@lucide/vue'
import PaginationControls from '../components/PaginationControls.vue'
import StatusBadge from '../components/StatusBadge.vue'
import TaskFormModal from '../components/TaskFormModal.vue'
import { getApiFailure } from '../services/api'
import { deleteTask, getTasks, type TaskFilters } from '../services/tasks'
import { useDateFormat } from '../composables/useDateFormat'
import type { PaginationMeta } from '../types/api'
import type { Task } from '../types/task'

const { formatDate } = useDateFormat()
const filters = reactive<TaskFilters>({
  page: 1,
  per_page: 10,
  search: '',
  status: '',
  priority: '',
  sort_by: 'created_at',
  sort_direction: 'desc',
})
const tasks = ref<Task[]>([])
const meta = ref<PaginationMeta | null>(null)
const loading = ref(true)
const error = ref('')
const modalTask = ref<Task | null>(null)
const modalOpen = ref(false)

async function load(page = filters.page || 1) {
  filters.page = page
  loading.value = true
  error.value = ''
  try {
    const response = await getTasks(filters)
    tasks.value = response.data
    meta.value = response.meta
  } catch (failure) {
    error.value = getApiFailure(failure, 'Les tâches ne peuvent pas être chargées.').message
  } finally {
    loading.value = false
  }
}

function openNewTask() {
  modalTask.value = null
  modalOpen.value = true
}

function openEditTask(task: Task) {
  modalTask.value = task
  modalOpen.value = true
}

async function removeTask(task: Task) {
  if (!window.confirm(`Supprimer « ${task.title} » ? Cette action est définitive.`)) return
  try {
    await deleteTask(task.id)
    await load(tasks.value.length === 1 && (filters.page || 1) > 1 ? (filters.page || 1) - 1 : filters.page)
  } catch (failure) {
    error.value = getApiFailure(failure, 'La tâche n’a pas pu être supprimée.').message
  }
}

onMounted(() => load(1))
</script>

<template>
  <div class="page-stack">
    <section class="page-heading-row">
      <div><span class="eyebrow">RESTEZ AUX COMMANDES</span><h1>Mes tâches</h1><p>Tout ce que vous voulez faire, au même endroit.</p></div>
      <button class="button button-primary" @click="openNewTask"><Plus :size="18" /> Nouvelle tâche</button>
    </section>

    <div v-if="error" class="notice notice-error" role="alert"><span>{{ error }}</span><button class="text-button" @click="load()">Réessayer</button></div>

    <section class="panel task-panel">
      <form class="filters-bar" @submit.prevent="load(1)">
        <div class="search-input">
          <Search :size="17" />
          <input v-model.trim="filters.search" type="search" placeholder="Rechercher une tâche…" aria-label="Rechercher une tâche" />
        </div>
        <select v-model="filters.status" class="filter-select" aria-label="Filtrer par statut" @change="load(1)">
          <option value="">Tous les statuts</option><option>en attente</option><option>en cours</option><option>terminée</option>
        </select>
        <select v-model="filters.priority" class="filter-select" aria-label="Filtrer par priorité" @change="load(1)">
          <option value="">Toutes les priorités</option><option>faible</option><option>moyenne</option><option>élevée</option>
        </select>
        <select v-model="filters.sort_by" class="filter-select sort-select" aria-label="Trier par" @change="load(1)">
          <option value="created_at">Plus récentes</option><option value="due_date">Échéance</option><option value="title">Titre</option>
        </select>
        <button class="button button-outline filter-submit" type="submit">Rechercher</button>
      </form>

      <div v-if="loading" class="loading-state"><LoaderCircle class="spin" :size="22" /> Chargement des tâches…</div>
      <div v-else-if="tasks.length" class="table-scroll">
        <table class="data-table">
          <thead><tr><th>Tâche</th><th>Échéance</th><th>Priorité</th><th>Statut</th><th class="actions-heading">Actions</th></tr></thead>
          <tbody>
            <tr v-for="task in tasks" :key="task.id">
              <td><div class="task-title-cell"><span class="task-check" :class="{ 'task-check-done': task.status === 'terminée' }"></span><div><strong>{{ task.title }}</strong><small>{{ task.description || 'Aucune description' }}</small></div></div></td>
              <td class="muted-cell"><CalendarDays :size="15" />{{ formatDate(task.due_date) }}</td>
              <td><StatusBadge :value="task.priority" /></td>
              <td><StatusBadge :value="task.status" /></td>
              <td><div class="row-actions"><button class="icon-button" :aria-label="`Modifier ${task.title}`" @click="openEditTask(task)"><Pencil :size="16" /></button><button class="icon-button danger-icon" :aria-label="`Supprimer ${task.title}`" @click="removeTask(task)"><Trash2 :size="16" /></button></div></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-else-if="!error" class="empty-state">
        <span class="empty-icon"><Search :size="23" /></span>
        <strong>{{ filters.search || filters.status || filters.priority ? 'Aucun résultat.' : 'Aucune tâche pour le moment.' }}</strong>
        <p>{{ filters.search || filters.status || filters.priority ? 'Essayez d’autres filtres.' : 'Une petite tâche est un bon début.' }}</p>
        <button v-if="!filters.search && !filters.status && !filters.priority" class="button button-primary button-small" @click="openNewTask"><Plus :size="16" /> Créer une tâche</button>
      </div>

      <PaginationControls v-if="meta && !loading && tasks.length" :meta="meta" @page="load" />
    </section>
  </div>

  <TaskFormModal v-if="modalOpen" :task="modalTask" @close="modalOpen = false" @saved="modalOpen = false; load(1)" />
</template>
