<script setup lang="ts">
interface Props {
    title: string;
    description?: string;
}

withDefaults(defineProps<Props>(), { description: '' });
</script>

<template>
    <div class="mb-4">
        <h3 class="text-lg leading-tight font-medium">{{ title }}</h3>
        <p v-if="description" class="mt-1 text-sm text-muted-foreground">{{ description }}</p>
    </div>
</template>
