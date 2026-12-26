<script setup lang="ts">
import type { TaskPriority, TaskStatus } from '../types/task'

defineProps<{ value: TaskStatus | TaskPriority }>()

const classNames: Record<TaskStatus | TaskPriority, string> = {
  'en attente': 'badge badge-pending',
  'en cours': 'badge badge-progress',
  terminée: 'badge badge-complete',
  faible: 'badge badge-low',
  moyenne: 'badge badge-medium',
  élevée: 'badge badge-high',
}
</script>

<template>
  <span :class="classNames[value]">{{ value }}</span>
</template>
