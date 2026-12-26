<script setup lang="ts">
import { CheckSquare, ShieldCheck } from '@lucide/vue'
</script>

<template>
  <main class="auth-shell">
    <section class="auth-aside">
      <RouterLink class="brand brand-light" to="/login">
        <span class="brand-mark"><CheckSquare :size="22" /></span>
        <span>codex<span class="brand-period">.</span></span>
      </RouterLink>
      <div class="auth-pitch">
        <span class="eyebrow eyebrow-light">VOTRE ESPACE, ENFIN CLAIR</span>
        <h1>Les bonnes choses commencent par une tâche.</h1>
        <p>Organisez votre quotidien, avancez à votre rythme et gardez l’essentiel en vue.</p>
        <div class="trust-note"><ShieldCheck :size="17" /> Vos données restent privées et protégées.</div>
      </div>
      <span class="auth-aside-foot">CODEX · GESTION SIMPLE, ESPRIT LIBRE</span>
    </section>
    <section class="auth-content">
      <div class="auth-form-wrap">
        <RouterView />
      </div>
      <p class="auth-foot">En continuant, vous acceptez nos conditions d’utilisation.</p>
    </section>
  </main>
</template>
