<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight, ChevronsLeft, ChevronsRight, MoreHorizontal } from 'lucide-vue-next';
import { computed } from 'vue';

interface PaginationLink {
    url: string | null;
    label: string;
    page?: number | null;
    active: boolean;
}

export interface PaginationMeta {
    current_page: number;
    from?: number;
    last_page: number;
    links?: PaginationLink[];
    path?: string;
    per_page: number;
    to?: number;
    total: number;
}

interface Props {
    meta: PaginationMeta;
    routeName: string;
    preserveScroll?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    preserveScroll: true,
});

const showingText = computed(() => {
    const from = props.meta.from || (props.meta.current_page - 1) * props.meta.per_page + 1;
    const to = props.meta.to || Math.min(props.meta.current_page * props.meta.per_page, props.meta.total);
    return `Showing ${from} to ${to} of ${props.meta.total} results`;
});

const visiblePages = computed(() => {
    const current = props.meta.current_page;
    const last = props.meta.last_page;
    const delta = 2;
    const pages: (number | 'ellipsis')[] = [];

    // Always show first page
    pages.push(1);

    // Calculate range around current page
    const rangeStart = Math.max(2, current - delta);
    const rangeEnd = Math.min(last - 1, current + delta);

    // Add ellipsis after first page if needed
    if (rangeStart > 2) {
        pages.push('ellipsis');
    }

    // Add pages in range
    for (let i = rangeStart; i <= rangeEnd; i++) {
        pages.push(i);
    }

    // Add ellipsis before last page if needed
    if (rangeEnd < last - 1) {
        pages.push('ellipsis');
    }

    // Always show last page if more than one page
    if (last > 1) {
        pages.push(last);
    }

    return pages;
});

function navigateToPage(page: number) {
    if (page < 1 || page > props.meta.last_page || page === props.meta.current_page) {
        return;
    }

    // Get current query params from the URL
    const currentUrl = new URL(window.location.href);
    const params: Record<string, string> = {};

    currentUrl.searchParams.forEach((value, key) => {
        params[key] = value;
    });

    // Add/update page parameter
    params.page = page.toString();
    router.get(route(props.routeName), params, {
        preserveState: true,
        preserveScroll: props.preserveScroll,
    });
}

console.log(props.meta);
</script>

<template>
    <div v-if="meta.last_page > 1" class="mt-4 flex items-center justify-between">
        <p class="text-sm text-muted-foreground">{{ showingText }}</p>

        <nav class="flex items-center gap-1" aria-label="Pagination">
            <!-- First Page -->
            <Button variant="outline" size="icon" :disabled="meta.current_page === 1" @click="navigateToPage(1)">
                <ChevronsLeft class="h-4 w-4" />
            </Button>

            <!-- Previous Page -->
            <Button variant="outline" size="icon" :disabled="meta.current_page === 1" @click="navigateToPage(meta.current_page - 1)">
                <ChevronLeft class="h-4 w-4" />
            </Button>

            <!-- Page Numbers -->
            <template v-for="(page, index) in visiblePages" :key="index">
                <!-- Ellipsis -->
                <Button v-if="page === 'ellipsis'" variant="ghost" size="icon" disabled>
                    <MoreHorizontal class="h-4 w-4" />
                </Button>

                <!-- Page Number -->
                <Button v-else :variant="page === meta.current_page ? 'default' : 'outline'" size="icon" @click="navigateToPage(page)">
                    {{ page }}
                </Button>
            </template>

            <!-- Next Page -->
            <Button variant="outline" size="icon" :disabled="meta.current_page === meta.last_page" @click="navigateToPage(meta.current_page + 1)">
                <ChevronRight class="h-4 w-4" />
            </Button>

            <!-- Last Page -->
            <Button variant="outline" size="icon" :disabled="meta.current_page === meta.last_page" @click="navigateToPage(meta.last_page)">
                <ChevronsRight class="h-4 w-4" />
            </Button>
        </nav>
    </div>
</template>
