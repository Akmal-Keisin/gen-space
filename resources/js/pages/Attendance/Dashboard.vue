<script setup lang="ts">
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

// UI components
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

// Lucide Icons
import { Calendar, Layers, TrendingUp, Users } from 'lucide-vue-next';

// Charting
import {
    ArcElement,
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    ChartOptions,
    Filler,
    Legend,
    LinearScale,
    LineElement,
    PointElement,
    Title,
    Tooltip,
} from 'chart.js';
import { Bar, Doughnut, Line } from 'vue-chartjs';

// Register Chart.js components
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement, LineElement, PointElement, Filler);

// Define TS Interfaces
interface KpiStats {
    total_sessions: number;
    sessions_this_month: number;
    overall_attendance_rate: number;
}

// Props
const props = defineProps<{
    kpiStats: KpiStats;
    statusBreakdown: {
        labels: string[];
        datasets: any[];
    };
    monthlyTrend: {
        labels: string[];
        datasets: any[];
    };
    attendanceByCategory: {
        labels: string[];
        datasets: any[];
        raw_data: Record<string, any>;
        selected_month: string;
    };
    filters: {
        month: string;
    };
}>();

const { __ } = useTrans();

const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    {
        title: __('Attendance'),
        href: '#',
    },
    {
        title: __('Dashboard'),
        href: route('attendance.dashboard.index'),
    },
]);

// Month filter state
const selectedMonth = ref(props.filters.month);

watch(selectedMonth, (newMonth) => {
    router.get(route('attendance.dashboard.index'), { month: newMonth }, { preserveState: true, preserveScroll: true });
});

// Chart Options
const lineChartOptions = computed<ChartOptions<'line'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { family: 'Inter, sans-serif', weight: 'bold' },
            bodyFont: { family: 'Inter, sans-serif' },
            padding: 12,
            cornerRadius: 8,
        },
    },
    scales: {
        x: { grid: { display: false }, ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 } } },
        y: {
            beginAtZero: true,
            max: 100,
            grid: { color: 'rgba(156, 163, 175, 0.1)' },
            ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 }, stepSize: 20 },
        },
    },
}));

const doughnutChartOptions = computed<ChartOptions<'doughnut'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    cutout: '75%',
    plugins: {
        legend: {
            position: 'bottom',
            labels: { boxWidth: 10, padding: 10, font: { family: 'Inter, sans-serif', size: 11 }, color: 'currentColor' },
        },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { family: 'Inter, sans-serif', weight: 'bold' },
            bodyFont: { family: 'Inter, sans-serif' },
            padding: 12,
            cornerRadius: 8,
        },
    },
}));

const barChartOptions = computed<ChartOptions<'bar'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { family: 'Inter, sans-serif', weight: 'bold' },
            bodyFont: { family: 'Inter, sans-serif' },
            padding: 12,
            cornerRadius: 8,
        },
    },
    scales: {
        x: { grid: { display: false }, ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 } } },
        y: {
            beginAtZero: true,
            max: 100,
            grid: { color: 'rgba(156, 163, 175, 0.1)' },
            ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 }, stepSize: 20 },
        },
    },
}));

// Helpers
const getStatusBadgeVariant = (rate: number) => {
    if (rate >= 80) return 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20';
    if (rate >= 60) return 'bg-sky-500/10 text-sky-500 border-sky-500/20';
    return 'bg-amber-500/10 text-amber-500 border-amber-500/20';
};
</script>

<template>
    <Head :title="__('Attendance Dashboard')" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-[1600px] space-y-6 p-6 pb-12">
            <!-- Header section -->
            <div class="flex flex-col items-start justify-between gap-4 border-b border-border/40 pb-5 md:flex-row md:items-center">
                <div>
                    <h1
                        class="bg-gradient-to-r from-foreground via-foreground/90 to-muted-foreground bg-clip-text text-3xl font-extrabold tracking-tight text-transparent"
                    >
                        {{ __('Attendance Dashboard') }}
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __('Detailed performance reporting for attendance') }}</p>
                </div>
            </div>

            <!-- KPI Row -->
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <!-- KPI 1: Total Sessions -->
                <Card class="group relative overflow-hidden border border-border/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div
                        class="absolute top-0 right-0 p-6 text-indigo-500 opacity-5 transition-all duration-300 group-hover:scale-110 dark:opacity-10"
                    >
                        <Layers class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('Total Sessions') }}</span>
                        <div class="rounded-lg bg-indigo-500/10 p-2 text-indigo-500">
                            <Layers class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-extrabold tracking-tight text-foreground">{{ props.kpiStats.total_sessions }}</div>
                        <p class="mt-1 text-xs text-muted-foreground">{{ __('Historical created sessions') }}</p>
                    </CardContent>
                </Card>

                <!-- KPI 2: Sessions This Month -->
                <Card class="group relative overflow-hidden border border-border/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div
                        class="absolute top-0 right-0 p-6 text-amber-500 opacity-5 transition-all duration-300 group-hover:scale-110 dark:opacity-10"
                    >
                        <Calendar class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('Sessions This Month') }}</span>
                        <div class="rounded-lg bg-amber-500/10 p-2 text-amber-500">
                            <Calendar class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-extrabold tracking-tight text-foreground">{{ props.kpiStats.sessions_this_month }}</div>
                        <p class="mt-1 text-xs text-muted-foreground">{{ __('Attendance instances recorded this month') }}</p>
                    </CardContent>
                </Card>

                <!-- KPI 3: Overall Attendance Rate -->
                <Card class="group relative overflow-hidden border border-border/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div
                        class="absolute top-0 right-0 p-6 text-emerald-500 opacity-5 transition-all duration-300 group-hover:scale-110 dark:opacity-10"
                    >
                        <TrendingUp class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('Overall Attendance Rate') }}</span>
                        <div class="rounded-lg bg-emerald-500/10 p-2 text-emerald-500">
                            <TrendingUp class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold tracking-tight text-foreground">
                                {{ props.kpiStats.overall_attendance_rate }}%
                            </span>
                            <Badge variant="outline" :class="getStatusBadgeVariant(props.kpiStats.overall_attendance_rate)">
                                {{
                                    props.kpiStats.overall_attendance_rate >= 80
                                        ? __('Excellent')
                                        : props.kpiStats.overall_attendance_rate >= 60
                                          ? __('Good')
                                          : __('Needs Focus')
                                }}
                            </Badge>
                        </div>
                        <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-muted">
                            <div
                                class="h-full rounded-full transition-all duration-500"
                                :class="
                                    props.kpiStats.overall_attendance_rate >= 80
                                        ? 'bg-emerald-500'
                                        : props.kpiStats.overall_attendance_rate >= 60
                                          ? 'bg-sky-500'
                                          : 'bg-amber-500'
                                "
                                :style="{ width: props.kpiStats.overall_attendance_rate + '%' }"
                            ></div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Line Chart: Monthly Trend -->
                <Card class="border border-border/50 shadow-sm transition-shadow hover:shadow-md lg:col-span-2">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('Monthly Attendance Trend') }}</CardTitle>
                        <CardDescription>{{ __('Average attendance rate over the last 6 months') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="h-[320px] pt-4">
                        <Line v-if="props.monthlyTrend.labels.length > 0" :data="props.monthlyTrend" :options="lineChartOptions" />
                        <div v-else class="flex h-full flex-col items-center justify-center gap-2 text-muted-foreground">
                            <TrendingUp class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Donut Chart: Status Breakdown -->
                <Card class="border border-border/50 shadow-sm transition-shadow hover:shadow-md">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('Status Breakdown') }}</CardTitle>
                        <CardDescription>{{ __('Overall historical punctuality distribution') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="relative flex h-[320px] items-center justify-center pt-4">
                        <Doughnut
                            v-if="props.statusBreakdown.datasets[0].data.some((val: number) => val > 0)"
                            :data="props.statusBreakdown"
                            :options="doughnutChartOptions"
                        />
                        <div v-else class="flex h-full flex-col items-center justify-center gap-2 text-muted-foreground">
                            <TrendingUp class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Category Breakdown Chart Row -->
            <div class="grid grid-cols-1 gap-6">
                <Card class="border border-border/50 shadow-sm transition-shadow hover:shadow-md">
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <div>
                            <CardTitle class="text-lg font-bold">{{ __('Attendance By User Category') }}</CardTitle>
                            <CardDescription>{{ __('Attendance rate based on category for the selected month') }}</CardDescription>
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="text-sm font-medium text-muted-foreground">{{ __('Month') }}:</label>
                            <input type="month" v-model="selectedMonth" class="rounded-md border border-border bg-background px-3 py-1.5 text-sm" />
                        </div>
                    </CardHeader>
                    <CardContent class="h-[320px] pt-4">
                        <Bar v-if="props.attendanceByCategory.labels.length > 0" :data="props.attendanceByCategory" :options="barChartOptions" />
                        <div v-else class="flex h-full flex-col items-center justify-center gap-2 text-muted-foreground">
                            <Users class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
