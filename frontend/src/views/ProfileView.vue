<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { LoaderCircle, Save, ShieldCheck, UserRound } from '@lucide/vue'
import { getApiFailure, type ApiFailure } from '../services/api'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const loading = ref(false)
const saved = ref(false)
const failure = ref<ApiFailure | null>(null)
const form = reactive({ name: '', email: '' })
const roleLabel = computed(() => auth.user?.role === 'admin' ? 'Administrateur' : 'Utilisateur')

watch(
  () => auth.user,
  (user) => {
    if (user) {
      form.name = user.name
      form.email = user.email
    }
  },
  { immediate: true },
)

async function submit() {
  failure.value = null
  saved.value = false
  loading.value = true
  try {
    await auth.updateProfile(form)
    saved.value = true
  } catch (error) {
    failure.value = getApiFailure(error, 'Votre profil n’a pas pu être mis à jour.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="page-stack">
    <section class="page-heading-row">
      <div><span class="eyebrow">VOTRE COMPTE</span><h1>Mon profil</h1><p>Gérez les informations associées à votre compte.</p></div>
    </section>

    <div class="profile-layout">
      <section class="panel profile-card">
        <div class="profile-banner">
          <span class="profile-large-avatar">{{ auth.user?.name.slice(0, 1).toUpperCase() }}</span>
          <div><h2>{{ auth.user?.name }}</h2><p>{{ auth.user?.email }}</p></div>
        </div>
        <div class="profile-details">
          <div class="detail-row"><span class="detail-icon"><UserRound :size="17" /></span><div><small>Nom complet</small><strong>{{ auth.user?.name }}</strong></div></div>
          <div class="detail-row"><span class="detail-icon"><ShieldCheck :size="17" /></span><div><small>Type de compte</small><strong>{{ roleLabel }}</strong></div></div>
        </div>
      </section>

      <section class="panel profile-edit">
        <div class="panel-heading">
          <div><span class="eyebrow">INFORMATIONS PERSONNELLES</span><h2>Modifier mes coordonnées</h2></div>
        </div>
        <div v-if="failure" class="notice notice-error" role="alert">{{ failure.message }}</div>
        <div v-if="saved" class="notice notice-success" role="status">Votre profil a été mis à jour.</div>
        <form class="task-form" @submit.prevent="submit">
          <label class="field-label" for="profile-name">Nom complet</label>
          <input id="profile-name" v-model.trim="form.name" class="text-input" autocomplete="name" maxlength="255" required />
          <span v-if="failure?.errors.name?.[0]" class="field-error">{{ failure.errors.name[0] }}</span>

          <label class="field-label" for="profile-email">Adresse e-mail</label>
          <input id="profile-email" v-model.trim="form.email" class="text-input" type="email" autocomplete="email" maxlength="255" required />
          <span v-if="failure?.errors.email?.[0]" class="field-error">{{ failure.errors.email[0] }}</span>

          <div class="profile-note"><ShieldCheck :size="17" /><span>Le changement de mot de passe n’est pas encore proposé par l’API.</span></div>

          <div class="modal-actions">
            <button class="button button-primary" type="submit" :disabled="loading">
              <LoaderCircle v-if="loading" class="spin" :size="17" />
              <Save v-else :size="17" />
              {{ loading ? 'Enregistrement…' : 'Enregistrer les changements' }}
            </button>
          </div>
        </form>
      </section>
    </div>
  </div>
</template>
