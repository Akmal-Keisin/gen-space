<script setup lang="ts">
interface Props {
    title: string;
    description?: string;
}

withDefaults(defineProps<Props>(), { description: '' });
</script>

<template>
    <div class="mb-6">
        <h2 class="text-2xl leading-tight font-semibold">{{ title }}</h2>
        <p v-if="description" class="mt-1 text-sm text-muted-foreground">{{ description }}</p>
    </div>
</template>
