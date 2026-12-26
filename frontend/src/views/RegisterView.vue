<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { ArrowRight, LoaderCircle, LockKeyhole, Mail, UserRound } from '@lucide/vue'
import { getApiFailure, firstFieldError, type ApiFailure } from '../services/api'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const loading = ref(false)
const failure = ref<ApiFailure | null>(null)

async function submit() {
  loading.value = true
  failure.value = null
  try {
    await auth.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })
    await router.replace({ name: 'dashboard' })
  } catch (error) {
    failure.value = getApiFailure(error, 'La création du compte a échoué.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-heading">
    <span class="eyebrow">COMMENCEZ SIMPLEMENT</span>
    <h2>Créez votre espace.</h2>
    <p>Quelques informations suffisent pour vous lancer.</p>
  </div>

  <div v-if="failure" class="notice notice-error" role="alert">{{ failure.message }}</div>

  <form class="auth-form" @submit.prevent="submit">
    <label class="field-label" for="name">Nom complet</label>
    <div class="input-wrap">
      <UserRound :size="17" />
      <input id="name" v-model.trim="name" type="text" autocomplete="name" placeholder="Votre nom" required />
    </div>
    <span v-if="failure && firstFieldError(failure, 'name')" class="field-error">{{ firstFieldError(failure, 'name') }}</span>

    <label class="field-label" for="email">Adresse e-mail</label>
    <div class="input-wrap">
      <Mail :size="17" />
      <input id="email" v-model.trim="email" type="email" autocomplete="email" placeholder="vous@exemple.fr" required />
    </div>
    <span v-if="failure && firstFieldError(failure, 'email')" class="field-error">{{ firstFieldError(failure, 'email') }}</span>

    <label class="field-label" for="password">Mot de passe</label>
    <div class="input-wrap">
      <LockKeyhole :size="17" />
      <input id="password" v-model="password" type="password" autocomplete="new-password" minlength="8" placeholder="8 caractères minimum" required />
    </div>
    <span v-if="failure && firstFieldError(failure, 'password')" class="field-error">{{ firstFieldError(failure, 'password') }}</span>

    <label class="field-label" for="password-confirmation">Confirmer le mot de passe</label>
    <div class="input-wrap">
      <LockKeyhole :size="17" />
      <input id="password-confirmation" v-model="passwordConfirmation" type="password" autocomplete="new-password" placeholder="Saisissez-le à nouveau" required />
    </div>

    <button class="button button-primary button-full" type="submit" :disabled="loading">
      <LoaderCircle v-if="loading" class="spin" :size="18" />
      <span>{{ loading ? 'Création…' : 'Créer mon compte' }}</span>
      <ArrowRight v-if="!loading" :size="18" />
    </button>
  </form>

  <p class="auth-switch">Vous avez déjà un compte ? <RouterLink to="/login">Se connecter</RouterLink></p>
</template>
