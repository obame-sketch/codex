<script setup lang="ts">
import { computed, ref } from 'vue'
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router'
import {
  CheckSquare,
  ClipboardList,
  LayoutDashboard,
  LogOut,
  Menu,
  Shield,
  UserRound,
  X,
} from '@lucide/vue'
import { useAuthStore } from '../stores/auth'
import { getApiFailure } from '../services/api'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const menuOpen = ref(false)

const pageTitle = computed(() => {
  const titles: Record<string, string> = {
    dashboard: 'Vue d’ensemble',
    tasks: 'Mes tâches',
    profile: 'Mon profil',
    'admin-users': 'Utilisateurs',
    'admin-tasks': 'Toutes les tâches',
  }
  return titles[String(route.name)] || 'CODEX'
})

const primaryLinks = [
  { name: 'dashboard', label: 'Vue d’ensemble', icon: LayoutDashboard },
  { name: 'tasks', label: 'Mes tâches', icon: ClipboardList },
]

const adminLinks = [
  { name: 'admin-users', label: 'Utilisateurs', icon: UserRound },
  { name: 'admin-tasks', label: 'Toutes les tâches', icon: Shield },
]

async function signOut() {
  try {
    await auth.logout()
    await router.replace({ name: 'login' })
  } catch (error) {
    const failure = getApiFailure(error, 'La déconnexion serveur a échoué.')
    window.alert(`${failure.message} Votre session locale a été fermée.`)
    await router.replace({ name: 'login' })
  }
}
</script>

<template>
  <div class="app-shell">
    <div v-if="menuOpen" class="mobile-scrim" @click="menuOpen = false"></div>
    <aside class="sidebar" :class="{ 'sidebar-open': menuOpen }">
      <div class="sidebar-top">
        <RouterLink class="brand" to="/dashboard" @click="menuOpen = false">
          <span class="brand-mark"><CheckSquare :size="21" /></span>
          <span>codex<span class="brand-period">.</span></span>
        </RouterLink>
        <button class="icon-button sidebar-close" aria-label="Fermer le menu" @click="menuOpen = false">
          <X :size="19" />
        </button>
      </div>

      <div class="workspace-label">ESPACE DE TRAVAIL</div>
      <nav class="side-nav" aria-label="Navigation principale">
        <RouterLink
          v-for="item in primaryLinks"
          :key="item.name"
          :to="{ name: item.name }"
          class="nav-link"
          @click="menuOpen = false"
        >
          <component :is="item.icon" :size="18" />
          <span>{{ item.label }}</span>
        </RouterLink>
      </nav>

      <template v-if="auth.user?.role === 'admin'">
        <div class="workspace-label admin-label">ADMINISTRATION</div>
        <nav class="side-nav" aria-label="Administration">
          <RouterLink
            v-for="item in adminLinks"
            :key="item.name"
            :to="{ name: item.name }"
            class="nav-link"
            @click="menuOpen = false"
          >
            <component :is="item.icon" :size="18" />
            <span>{{ item.label }}</span>
          </RouterLink>
        </nav>
      </template>

      <div class="sidebar-bottom">
        <RouterLink class="profile-mini" :to="{ name: 'profile' }" @click="menuOpen = false">
          <span class="avatar">{{ auth.user?.name?.slice(0, 1).toUpperCase() || 'U' }}</span>
          <span class="profile-mini-copy">
            <strong>{{ auth.user?.name }}</strong>
            <small>{{ auth.user?.role === 'admin' ? 'Administrateur' : 'Compte personnel' }}</small>
          </span>
          <UserRound :size="17" class="profile-mini-icon" />
        </RouterLink>
        <button class="nav-link signout-link" @click="signOut">
          <LogOut :size="18" /><span>Se déconnecter</span>
        </button>
      </div>
    </aside>

    <div class="main-column">
      <header class="topbar">
        <button class="icon-button mobile-menu-button" aria-label="Ouvrir le menu" @click="menuOpen = true">
          <Menu :size="21" />
        </button>
        <div class="topbar-title">{{ pageTitle }}</div>
        <div class="topbar-right">
          <span class="online-dot"></span>
          <span class="topbar-status">Espace sécurisé</span>
          <RouterLink class="topbar-avatar" :to="{ name: 'profile' }" :aria-label="`Profil de ${auth.user?.name}`">
            {{ auth.user?.name?.slice(0, 1).toUpperCase() || 'U' }}
          </RouterLink>
        </div>
      </header>
      <main class="page-content">
        <RouterView />
      </main>
    </div>
  </div>
</template>
