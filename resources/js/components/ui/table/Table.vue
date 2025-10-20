<script setup lang="ts">
import { cn } from '@/lib/utils'
import { computed } from 'vue'

const props = defineProps<{
  class?: string
}>()

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props
  return delegated
})
</script>

<template>
  <div :class="cn('relative w-full overflow-auto', props.class)">
    <table
      v-bind="delegatedProps"
      :class="cn('w-full caption-bottom text-sm')"
    >
      <slot />
    </table>
  </div>
</template>
