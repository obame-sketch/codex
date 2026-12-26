<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { ArrowRight, LoaderCircle, LockKeyhole, Mail } from '@lucide/vue'
import { getApiFailure, firstFieldError, type ApiFailure } from '../services/api'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const email = ref('')
const password = ref('')
const loading = ref(false)
const failure = ref<ApiFailure | null>(null)

async function submit() {
  loading.value = true
  failure.value = null
  try {
    await auth.login({ email: email.value, password: password.value })
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/dashboard'
    await router.replace(redirect)
  } catch (error) {
    failure.value = getApiFailure(error, 'La connexion a échoué. Vérifiez vos identifiants.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-heading">
    <span class="eyebrow">BON RETOUR</span>
    <h2>Content de vous revoir.</h2>
    <p>Connectez-vous pour retrouver votre espace de travail.</p>
  </div>

  <div v-if="route.query.unavailable" class="notice notice-error">
    La session n’a pas pu être vérifiée. Vérifiez que l’API Laravel est démarrée.
  </div>
  <div v-if="failure" class="notice notice-error" role="alert">{{ failure.message }}</div>

  <form class="auth-form" @submit.prevent="submit">
    <label class="field-label" for="email">Adresse e-mail</label>
    <div class="input-wrap">
      <Mail :size="17" />
      <input id="email" v-model.trim="email" type="email" autocomplete="email" placeholder="vous@exemple.fr" required />
    </div>
    <span v-if="failure && firstFieldError(failure, 'email')" class="field-error">{{ firstFieldError(failure, 'email') }}</span>

    <div class="field-label-row">
      <label class="field-label" for="password">Mot de passe</label>
    </div>
    <div class="input-wrap">
      <LockKeyhole :size="17" />
      <input id="password" v-model="password" type="password" autocomplete="current-password" placeholder="Votre mot de passe" required />
    </div>
    <span v-if="failure && firstFieldError(failure, 'password')" class="field-error">{{ firstFieldError(failure, 'password') }}</span>

    <button class="button button-primary button-full" type="submit" :disabled="loading">
      <LoaderCircle v-if="loading" class="spin" :size="18" />
      <span>{{ loading ? 'Connexion…' : 'Se connecter' }}</span>
      <ArrowRight v-if="!loading" :size="18" />
    </button>
  </form>

  <p class="auth-switch">Pas encore de compte ? <RouterLink to="/register">Créer un compte</RouterLink></p>
</template>
