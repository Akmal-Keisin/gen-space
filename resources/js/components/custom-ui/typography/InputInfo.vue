<script setup lang="ts">
import { Info } from 'lucide-vue-next';

defineProps<{
    message?: string;
}>();
</script>

<template>
    <div v-show="message" class="flex items-center gap-1">
        <Info class="h-4 w-4 text-muted-foreground" />
        <p class="text-sm text-muted-foreground">
            {{ message }}
        </p>
    </div>
</template>
