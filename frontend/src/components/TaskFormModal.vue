<script setup lang="ts">
import { reactive, ref, watch } from 'vue'
import { LoaderCircle, X } from '@lucide/vue'
import { createTask, updateTask } from '../services/tasks'
import { getApiFailure, type ApiFailure } from '../services/api'
import type { Task, TaskPayload, TaskPriority, TaskStatus } from '../types/task'

const props = defineProps<{ task: Task | null }>()
const emit = defineEmits<{ close: []; saved: [] }>()
const saving = ref(false)
const failure = ref<ApiFailure | null>(null)
const form = reactive<TaskPayload>({
  title: '',
  description: '',
  due_date: '',
  priority: 'moyenne',
  status: 'en attente',
})

watch(
  () => props.task,
  (task) => {
    form.title = task?.title || ''
    form.description = task?.description || ''
    form.due_date = task?.due_date || ''
    form.priority = task?.priority || 'moyenne'
    form.status = task?.status || 'en attente'
    failure.value = null
  },
  { immediate: true },
)

async function submit() {
  saving.value = true
  failure.value = null
  try {
    const payload: TaskPayload = {
      ...form,
      description: form.description || null,
      due_date: form.due_date || null,
    }
    if (props.task) {
      await updateTask(props.task.id, payload)
    } else {
      await createTask(payload)
    }
    emit('saved')
  } catch (error) {
    failure.value = getApiFailure(error, 'La tâche n’a pas pu être enregistrée.')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="modal-backdrop" @click.self="emit('close')">
    <section class="modal-card" role="dialog" aria-modal="true" :aria-labelledby="'task-modal-title'">
      <div class="modal-heading">
        <div>
          <span class="eyebrow">ESPACE DE TRAVAIL</span>
          <h2 id="task-modal-title">{{ task ? 'Modifier la tâche' : 'Nouvelle tâche' }}</h2>
        </div>
        <button class="icon-button" aria-label="Fermer" @click="emit('close')"><X :size="19" /></button>
      </div>
      <div v-if="failure" class="notice notice-error" role="alert">{{ failure.message }}</div>
      <form class="task-form" @submit.prevent="submit">
        <label class="field-label" for="task-title">Titre</label>
        <input id="task-title" v-model.trim="form.title" class="text-input" maxlength="255" required placeholder="Ex. Préparer la présentation" />
        <span v-if="failure?.errors.title?.[0]" class="field-error">{{ failure.errors.title[0] }}</span>

        <label class="field-label" for="task-description">Description <span class="optional">Facultatif</span></label>
        <textarea id="task-description" v-model="form.description" class="text-input text-area" rows="3" placeholder="Ajoutez quelques détails utiles…"></textarea>

        <div class="form-grid">
          <div>
            <label class="field-label" for="task-date">Échéance</label>
            <input id="task-date" v-model="form.due_date" class="text-input" type="date" />
          </div>
          <div>
            <label class="field-label" for="task-priority">Priorité</label>
            <select id="task-priority" v-model="form.priority" class="text-input">
              <option v-for="priority in (['faible', 'moyenne', 'élevée'] as TaskPriority[])" :key="priority" :value="priority">{{ priority }}</option>
            </select>
          </div>
        </div>

        <label class="field-label" for="task-status">Statut</label>
        <select id="task-status" v-model="form.status" class="text-input">
          <option v-for="status in (['en attente', 'en cours', 'terminée'] as TaskStatus[])" :key="status" :value="status">{{ status }}</option>
        </select>

        <div class="modal-actions">
          <button class="button button-quiet" type="button" @click="emit('close')">Annuler</button>
          <button class="button button-primary" type="submit" :disabled="saving">
            <LoaderCircle v-if="saving" class="spin" :size="17" />
            {{ saving ? 'Enregistrement…' : task ? 'Enregistrer' : 'Créer la tâche' }}
          </button>
        </div>
      </form>
    </section>
  </div>
</template>

