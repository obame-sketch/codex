<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowRight, CalendarDays, CheckCheck, CircleAlert, ClipboardList, Clock3, LoaderCircle, Plus } from '@lucide/vue'
import StatusBadge from '../components/StatusBadge.vue'
import { getApiFailure } from '../services/api'
import { getDashboard, type DashboardData } from '../services/dashboard'
import { useAuthStore } from '../stores/auth'
import { useDateFormat } from '../composables/useDateFormat'

const auth = useAuthStore()
const { formatDate } = useDateFormat()
const dashboard = ref<DashboardData | null>(null)
const loading = ref(true)
const error = ref('')
const greeting = computed(() => {
  const hour = new Date().getHours()
  return hour < 12 ? 'Bonjour' : hour < 18 ? 'Bon après-midi' : 'Bonsoir'
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    dashboard.value = await getDashboard()
  } catch (failure) {
    error.value = getApiFailure(failure, 'Le tableau de bord ne peut pas être chargé.').message
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <div class="page-stack">
    <section class="welcome-banner">
      <div class="welcome-copy">
        <span class="eyebrow eyebrow-light">VOTRE ESPACE, À VOTRE RYTHME</span>
        <h1>{{ greeting }}, {{ auth.user?.name.split(' ')[0] || 'bienvenue' }}<span class="welcome-dot">.</span></h1>
        <p>Un pas à la fois. Voici où vous en êtes aujourd’hui.</p>
      </div>
      <RouterLink class="button button-white" :to="{ name: 'tasks' }">
        <Plus :size="17" /> Ajouter une tâche
      </RouterLink>
      <div class="banner-orb banner-orb-one"></div>
      <div class="banner-orb banner-orb-two"></div>
    </section>

    <div v-if="error" class="notice notice-error" role="alert">
      <span>{{ error }}</span><button class="text-button" @click="load">Réessayer</button>
    </div>
    <div v-else-if="loading" class="loading-state"><LoaderCircle class="spin" :size="22" /> Chargement des statistiques…</div>

    <template v-else-if="dashboard">
      <section class="stats-grid">
        <article class="stat-card">
          <span class="stat-icon stat-blue"><ClipboardList :size="19" /></span>
          <span class="stat-label">Total des tâches</span>
          <strong class="stat-value">{{ dashboard.stats.total }}</strong>
          <span class="stat-foot">Dans votre espace personnel</span>
        </article>
        <article class="stat-card">
          <span class="stat-icon stat-amber"><Clock3 :size="19" /></span>
          <span class="stat-label">En attente</span>
          <strong class="stat-value">{{ dashboard.stats.pending }}</strong>
          <span class="stat-foot">Prêtes quand vous l’êtes</span>
        </article>
        <article class="stat-card">
          <span class="stat-icon stat-violet"><ArrowRight :size="19" /></span>
          <span class="stat-label">En cours</span>
          <strong class="stat-value">{{ dashboard.stats.in_progress }}</strong>
          <span class="stat-foot">Vous êtes sur la bonne voie</span>
        </article>
        <article class="stat-card">
          <span class="stat-icon stat-green"><CheckCheck :size="19" /></span>
          <span class="stat-label">Terminées</span>
          <strong class="stat-value">{{ dashboard.stats.completed }}</strong>
          <span class="stat-foot">Chaque avancée compte</span>
        </article>
      </section>

      <div v-if="dashboard.stats.overdue" class="notice notice-warning">
        <CircleAlert :size="18" />
        <span><strong>{{ dashboard.stats.overdue }} tâche{{ dashboard.stats.overdue > 1 ? 's' : '' }}</strong> avec une échéance dépassée. Vous pouvez encore les ajuster.</span>
        <RouterLink :to="{ name: 'tasks' }">Voir <ArrowRight :size="15" /></RouterLink>
      </div>

      <section class="panel">
        <div class="panel-heading">
          <div>
            <span class="eyebrow">DERNIÈRES ACTIVITÉS</span>
            <h2>Vos tâches récentes</h2>
          </div>
          <RouterLink class="link-arrow" :to="{ name: 'tasks' }">Toutes les tâches <ArrowRight :size="16" /></RouterLink>
        </div>

        <div v-if="dashboard.recent_tasks.length" class="table-scroll">
          <table class="data-table">
            <thead><tr><th>Tâche</th><th>Échéance</th><th>Priorité</th><th>Statut</th></tr></thead>
            <tbody>
              <tr v-for="task in dashboard.recent_tasks" :key="task.id">
                <td>
                  <div class="task-title-cell">
                    <span class="task-check" :class="{ 'task-check-done': task.status === 'terminée' }"></span>
                    <div><strong>{{ task.title }}</strong><small>{{ task.description || 'Aucune description' }}</small></div>
                  </div>
                </td>
                <td class="muted-cell"><CalendarDays :size="15" /> {{ task.due_date ? formatDate(task.due_date, false) : 'Sans échéance' }}</td>
                <td><StatusBadge :value="task.priority" /></td>
                <td><StatusBadge :value="task.status" /></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-else class="empty-state">
          <span class="empty-icon"><ClipboardList :size="23" /></span>
          <strong>Votre liste est encore libre.</strong>
          <p>Ajoutez une première tâche pour donner le coup d’envoi.</p>
          <RouterLink class="button button-primary button-small" :to="{ name: 'tasks' }"><Plus :size="16" /> Créer une tâche</RouterLink>
        </div>
      </section>

      <section class="tip-card">
        <span class="tip-icon"><CheckCheck :size="19" /></span>
        <div><strong>Une petite étape suffit.</strong><p>Des objectifs clairs rendent les projets plus légers. Vous êtes déjà en mouvement.</p></div>
      </section>
    </template>
  </div>
</template>
