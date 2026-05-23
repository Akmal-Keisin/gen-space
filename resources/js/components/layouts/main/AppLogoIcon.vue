<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <!-- <img src="@assets/images/logo_dark.webp" class="w-full" alt="logo" /> -->
    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <polygon points="20,2 23,14 35,14 25,22 28,35 20,28 12,35 15,22 5,14 17,14" fill="currentColor" opacity="0.9" />
        <circle cx="20" cy="20" r="5" fill="white" opacity="0.7" />
    </svg>
</template>
