<script setup lang="ts">
import { ChevronLeft, ChevronRight } from '@lucide/vue'
import type { PaginationMeta } from '../types/api'

defineProps<{ meta: PaginationMeta }>()
const emit = defineEmits<{ page: [number] }>()
</script>

<template>
  <div v-if="meta.last_page > 1" class="pagination">
    <span class="pagination-count">
      {{ meta.from ?? 0 }}–{{ meta.to ?? 0 }} sur {{ meta.total }}
    </span>
    <div class="pagination-actions">
      <button class="icon-button pagination-button" :disabled="meta.current_page <= 1" aria-label="Page précédente" @click="emit('page', meta.current_page - 1)">
        <ChevronLeft :size="17" />
      </button>
      <span class="page-number">{{ meta.current_page }} / {{ meta.last_page }}</span>
      <button class="icon-button pagination-button" :disabled="meta.current_page >= meta.last_page" aria-label="Page suivante" @click="emit('page', meta.current_page + 1)">
        <ChevronRight :size="17" />
      </button>
    </div>
  </div>
  <div v-else class="pagination pagination-single">
    <span>{{ meta.total }} résultat{{ meta.total > 1 ? 's' : '' }}</span>
  </div>
</template>
