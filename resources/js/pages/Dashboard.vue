<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { useTrans } from '@/composables/useTrans';

// UI components
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

// Lucide Icons
import {
    Users,
    Calendar,
    TrendingUp,
    MapPin,
    AlertTriangle,
    ChevronRight,
    Map,
    Home,
    Layers
} from 'lucide-vue-next';

// Charting
import { Bar, Doughnut } from 'vue-chartjs';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    ArcElement,
    ChartOptions
} from 'chart.js';

// Register Chart.js components
ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    ArcElement
);

// Define TS Interfaces
interface KpiStats {
    total_members: number;
    active_schedules: number;
    attendance_rate: number;
    geo_counts: Record<string, number>;
    scope_label: string;
}

interface UpcomingSchedule {
    id: number;
    name: string;
    date: string;
    clock_in: string;
    clock_out: string;
    user_categories: string[];
    scope_name: string;
}

interface TopGroup {
    id: number;
    name: string;
    rate: number;
}

// Props
const props = defineProps<{
    kpiStats: KpiStats;
    monthlyAttendance: {
        labels: string[];
        datasets: any[];
    };
    statusBreakdown: {
        labels: string[];
        datasets: any[];
    };
    memberCategoryBreakdown: {
        labels: string[];
        datasets: any[];
    };
    upcomingSchedules: UpcomingSchedule[];
    topGroups: TopGroup[];
    missedSchedules: number;
}>();

const { __ } = useTrans();

const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    {
        title: __('dashboard.title'),
        href: '/dashboard',
    },
]);

// Chart Options
const barChartOptions = computed<ChartOptions<'bar'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                boxWidth: 12,
                font: { family: 'Inter, sans-serif', size: 11 },
                color: 'currentColor'
            }
        },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { family: 'Inter, sans-serif', weight: 'bold' },
            bodyFont: { family: 'Inter, sans-serif' },
            padding: 12,
            cornerRadius: 8
        }
    },
    scales: {
        x: {
            stacked: true,
            grid: { display: false },
            ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 } }
        },
        y: {
            stacked: true,
            grid: { color: 'rgba(156, 163, 175, 0.1)' },
            ticks: { color: 'currentColor', font: { family: 'Inter, sans-serif', size: 10 } }
        }
    }
}));

const doughnutChartOptions = computed<ChartOptions<'doughnut'>>(() => ({
    responsive: true,
    maintainAspectRatio: false,
    cutout: '75%',
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                boxWidth: 10,
                padding: 10,
                font: { family: 'Inter, sans-serif', size: 11 },
                color: 'currentColor'
            }
        },
        tooltip: {
            backgroundColor: '#1E293B',
            titleFont: { family: 'Inter, sans-serif', weight: 'bold' },
            bodyFont: { family: 'Inter, sans-serif' },
            padding: 12,
            cornerRadius: 8
        }
    }
}));

// Helpers
const getCategoryColor = (cat: string) => {
    switch (cat.toLowerCase()) {
        case 'pre-teenager':
            return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border-emerald-200/50';
        case 'teenager':
            return 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-400 border-teal-200/50';
        case 'adult':
            return 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400 border-indigo-200/50';
        default:
            return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400';
    }
};

const getStatusBadgeVariant = (rate: number) => {
    if (rate >= 80) return 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20';
    if (rate >= 60) return 'bg-sky-500/10 text-sky-500 border-sky-500/20';
    return 'bg-amber-500/10 text-amber-500 border-amber-500/20';
};
</script>

<template>
    <Head :title="__('dashboard.title')" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6 pb-12 max-w-[1600px] mx-auto">
            <!-- Header section with Scope badge -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-border/40 pb-5">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-foreground via-foreground/90 to-muted-foreground bg-clip-text text-transparent">
                        {{ __('dashboard.title') }}
                    </h1>
                    <p class="text-sm text-muted-foreground mt-1">{{ __('dashboard.subtitle') }}</p>
                </div>
                <!-- Premium Scope Badge -->
                <div class="flex items-center gap-2 bg-muted/60 dark:bg-muted/30 border border-border/60 rounded-full px-4 py-1.5 shadow-sm">
                    <MapPin class="h-4 w-4 text-primary animate-pulse" />
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mr-1">
                        {{ __('dashboard.scope') }}:
                    </span>
                    <span class="text-sm font-bold text-foreground">
                        {{ props.kpiStats.scope_label }}
                    </span>
                </div>
            </div>

            <!-- Missed Schedules Alert Banner -->
            <div
                v-if="props.missedSchedules > 0"
                class="relative overflow-hidden rounded-xl border border-destructive/20 bg-destructive/5 p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 transition-all duration-300 hover:shadow-md animate-fade-in"
            >
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-destructive"></div>
                <div class="flex items-start gap-3 pl-2">
                    <div class="p-2 bg-destructive/10 rounded-lg text-destructive mt-0.5">
                        <AlertTriangle class="h-5 w-5" />
                    </div>
                    <div>
                        <h4 class="font-semibold text-destructive text-base">
                            {{ __('dashboard.missed_schedules') }}
                        </h4>
                        <p class="text-sm text-muted-foreground mt-0.5">
                            {{ __('dashboard.missed_schedules_desc', { count: props.missedSchedules }) }}
                        </p>
                    </div>
                </div>
                <Button variant="destructive" size="sm" as-child class="shrink-0 self-end sm:self-center">
                    <Link href="/scheduling">
                        {{ __('dashboard.view_schedules') }}
                        <ChevronRight class="ml-1 h-4 w-4" />
                    </Link>
                </Button>
            </div>

            <!-- KPI Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- KPI 1: Members -->
                <Card class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 border border-border/50">
                    <div class="absolute top-0 right-0 p-6 opacity-5 dark:opacity-10 text-primary transition-all duration-300 group-hover:scale-110">
                        <Users class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('dashboard.total_members') }}</span>
                        <div class="p-2 bg-primary/10 rounded-lg text-primary">
                            <Users class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-extrabold tracking-tight text-foreground">{{ props.kpiStats.total_members }}</div>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('Active registered accounts') }}</p>
                    </CardContent>
                </Card>

                <!-- KPI 2: Active Schedules -->
                <Card class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 border border-border/50">
                    <div class="absolute top-0 right-0 p-6 opacity-5 dark:opacity-10 text-amber-500 transition-all duration-300 group-hover:scale-110">
                        <Calendar class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('dashboard.active_schedules') }}</span>
                        <div class="p-2 bg-amber-500/10 rounded-lg text-amber-500">
                            <Calendar class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-extrabold tracking-tight text-foreground">{{ props.kpiStats.active_schedules }}</div>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('Scheduled sessions today or later') }}</p>
                    </CardContent>
                </Card>

                <!-- KPI 3: Attendance Rate -->
                <Card class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 border border-border/50">
                    <div class="absolute top-0 right-0 p-6 opacity-5 dark:opacity-10 text-emerald-500 transition-all duration-300 group-hover:scale-110">
                        <TrendingUp class="h-24 w-24" />
                    </div>
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('dashboard.attendance_rate') }}</span>
                        <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-500">
                            <TrendingUp class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold tracking-tight text-foreground">
                                {{ props.kpiStats.attendance_rate }}%
                            </span>
                            <Badge variant="outline" :class="getStatusBadgeVariant(props.kpiStats.attendance_rate)">
                                {{ props.kpiStats.attendance_rate >= 80 ? __('Excellent') : props.kpiStats.attendance_rate >= 60 ? __('Good') : __('Needs Focus') }}
                            </Badge>
                        </div>
                        <!-- Mini progress bar -->
                        <div class="w-full bg-muted rounded-full h-1.5 mt-2.5 overflow-hidden">
                            <div
                                class="h-full rounded-full transition-all duration-500"
                                :class="props.kpiStats.attendance_rate >= 80 ? 'bg-emerald-500' : props.kpiStats.attendance_rate >= 60 ? 'bg-sky-500' : 'bg-amber-500'"
                                :style="{ width: props.kpiStats.attendance_rate + '%' }"
                            ></div>
                        </div>
                    </CardContent>
                </Card>

                <!-- KPI 4: Scope Entities count -->
                <Card class="group relative overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 border border-border/50 bg-gradient-to-br from-card to-muted/20">
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <span class="text-sm font-medium text-muted-foreground">{{ __('Organization Units') }}</span>
                        <div class="p-2 bg-indigo-500/10 rounded-lg text-indigo-500">
                            <Layers class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center gap-4 py-1">
                            <div v-if="props.kpiStats.geo_counts.regions !== undefined" class="flex flex-col">
                                <span class="text-lg font-bold text-foreground">{{ props.kpiStats.geo_counts.regions }}</span>
                                <span class="text-[10px] text-muted-foreground flex items-center gap-1 uppercase tracking-wider font-semibold">
                                    <Map class="h-3 w-3 text-muted-foreground/60" /> {{ __('dashboard.regions') }}
                                </span>
                            </div>
                            <div v-if="props.kpiStats.geo_counts.villages !== undefined" class="flex flex-col">
                                <span class="text-lg font-bold text-foreground">{{ props.kpiStats.geo_counts.villages }}</span>
                                <span class="text-[10px] text-muted-foreground flex items-center gap-1 uppercase tracking-wider font-semibold">
                                    <Home class="h-3 w-3 text-muted-foreground/60" /> {{ __('dashboard.villages') }}
                                </span>
                            </div>
                            <div v-if="props.kpiStats.geo_counts.groups !== undefined" class="flex flex-col">
                                <span class="text-lg font-bold text-foreground">{{ props.kpiStats.geo_counts.groups }}</span>
                                <span class="text-[10px] text-muted-foreground flex items-center gap-1 uppercase tracking-wider font-semibold">
                                    <Users class="h-3 w-3 text-muted-foreground/60" /> {{ __('dashboard.groups') }}
                                </span>
                            </div>
                        </div>
                        <p class="text-[10px] text-muted-foreground mt-2 border-t border-border/40 pt-1.5">
                            {{ __('Your geographical authority scope') }}
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Bar Chart: Monthly Performance -->
                <Card class="lg:col-span-2 border border-border/50 shadow-sm hover:shadow-md transition-shadow">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('dashboard.monthly_performance') }}</CardTitle>
                        <CardDescription>{{ __('Attendance patterns for the last 6 months') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="h-[320px] pt-4">
                        <Bar
                            v-if="props.monthlyAttendance.labels.length > 0"
                            :data="props.monthlyAttendance"
                            :options="barChartOptions"
                        />
                        <div v-else class="flex flex-col items-center justify-center h-full text-muted-foreground gap-2">
                            <TrendingUp class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                </Card>

                <!-- Donut Chart: Status Breakdown -->
                <Card class="border border-border/50 shadow-sm hover:shadow-md transition-shadow">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('dashboard.status_breakdown') }}</CardTitle>
                        <CardDescription>{{ __('Total historical attendance distribution') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="h-[320px] pt-4 relative flex items-center justify-center">
                        <Doughnut
                            v-if="props.statusBreakdown.datasets[0].data.some((val: number) => val > 0)"
                            :data="props.statusBreakdown"
                            :options="doughnutChartOptions"
                        />
                        <div v-else class="flex flex-col items-center justify-center h-full text-muted-foreground gap-2">
                            <TrendingUp class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Detail Widgets Row -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Member Category Breakdown -->
                <Card class="border border-border/50 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('dashboard.category_breakdown') }}</CardTitle>
                        <CardDescription>{{ __('Demographic segmentation of active members') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="h-[250px] pt-2 relative flex items-center justify-center">
                        <Doughnut
                            v-if="props.memberCategoryBreakdown.datasets[0].data.some((val: number) => val > 0)"
                            :data="props.memberCategoryBreakdown"
                            :options="doughnutChartOptions"
                        />
                        <div v-else class="flex flex-col items-center justify-center h-full text-muted-foreground gap-2">
                            <Users class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_data') }}</span>
                        </div>
                    </CardContent>
                    <div class="p-4 border-t border-border/40 bg-muted/20 dark:bg-muted/10 rounded-b-xl flex items-center justify-between">
                        <span class="text-xs text-muted-foreground">{{ __('Total Categories') }}: 3</span>
                        <Link href="/master-data/user" class="text-xs font-semibold text-primary hover:underline flex items-center">
                            {{ __('Manage Members') }} <ChevronRight class="ml-0.5 h-3.5 w-3.5" />
                        </Link>
                    </div>
                </Card>

                <!-- Upcoming Schedules -->
                <Card class="lg:col-span-2 border border-border/50 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    <div>
                        <CardHeader class="pb-2">
                            <CardTitle class="text-lg font-bold">{{ __('dashboard.upcoming_schedules') }}</CardTitle>
                            <CardDescription>{{ __('Next scheduled events in your organization scope') }}</CardDescription>
                        </CardHeader>
                        <CardContent class="pt-2 px-0 sm:px-6">
                            <Table v-if="props.upcomingSchedules.length > 0">
                                <TableHeader>
                                    <TableRow class="hover:bg-transparent">
                                        <TableHead>{{ __('dashboard.schedule_name') }}</TableHead>
                                        <TableHead>{{ __('dashboard.date') }}</TableHead>
                                        <TableHead>{{ __('dashboard.time') }}</TableHead>
                                        <TableHead>{{ __('dashboard.target_categories') }}</TableHead>
                                        <TableHead>{{ __('dashboard.scope_target') }}</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="schedule in props.upcomingSchedules" :key="schedule.id" class="transition-colors hover:bg-muted/40">
                                        <TableCell class="font-medium max-w-[150px] truncate">
                                            {{ schedule.name }}
                                        </TableCell>
                                        <TableCell class="text-xs">
                                            {{ new Date(schedule.date).toLocaleDateString(undefined, { day: 'numeric', month: 'short', year: 'numeric' }) }}
                                        </TableCell>
                                        <TableCell class="text-xs font-mono text-muted-foreground">
                                            {{ schedule.clock_in }} - {{ schedule.clock_out }}
                                        </TableCell>
                                        <TableCell>
                                            <div class="flex flex-wrap gap-1">
                                                <Badge
                                                    v-for="cat in schedule.user_categories"
                                                    :key="cat"
                                                    variant="outline"
                                                    class="text-[10px] px-1.5 py-0.5 rounded-full capitalize"
                                                    :class="getCategoryColor(cat)"
                                                >
                                                    {{ cat }}
                                                </Badge>
                                            </div>
                                        </TableCell>
                                        <TableCell class="text-xs">
                                            <span class="inline-flex items-center gap-1 font-semibold">
                                                {{ schedule.scope_name }}
                                            </span>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                            <div v-else class="flex flex-col items-center justify-center py-10 text-muted-foreground gap-2">
                                <Calendar class="h-8 w-8 text-muted-foreground/40" />
                                <span class="text-sm">{{ __('dashboard.no_upcoming') }}</span>
                            </div>
                        </CardContent>
                    </div>
                    <div class="p-4 border-t border-border/40 bg-muted/20 dark:bg-muted/10 rounded-b-xl flex items-center justify-between">
                        <span class="text-xs text-muted-foreground">
                            {{ __('Showing next :count schedules', { count: props.upcomingSchedules.length }) }}
                        </span>
                        <Link href="/scheduling" class="text-xs font-semibold text-primary hover:underline flex items-center">
                            {{ __('Manage Schedules') }} <ChevronRight class="ml-0.5 h-3.5 w-3.5" />
                        </Link>
                    </div>
                </Card>
            </div>

            <!-- Row 3: Top Performing Groups -->
            <div class="grid grid-cols-1 gap-6">
                <Card class="border border-border/50 shadow-sm hover:shadow-md transition-shadow">
                    <CardHeader class="pb-2">
                        <CardTitle class="text-lg font-bold">{{ __('dashboard.top_groups') }}</CardTitle>
                        <CardDescription>{{ __('Your organization\'s leading groups based on check-in rate') }}</CardDescription>
                    </CardHeader>
                    <CardContent class="pt-4">
                        <div v-if="props.topGroups.length > 0" class="grid grid-cols-1 md:grid-cols-5 gap-6">
                            <div
                                v-for="(group, index) in props.topGroups"
                                :key="group.id"
                                class="relative p-4 rounded-xl border border-border/60 bg-muted/20 dark:bg-muted/10 hover:bg-muted/30 transition-colors flex flex-col justify-between"
                            >
                                <!-- Placement Ribbon -->
                                <div class="absolute -top-2.5 -left-2.5 h-6 w-6 rounded-full flex items-center justify-center font-bold text-xs shadow-sm border border-border/80"
                                     :class="[
                                         index === 0 ? 'bg-amber-500 text-amber-950 border-amber-400' :
                                         index === 1 ? 'bg-slate-300 text-slate-900 border-slate-200' :
                                         index === 2 ? 'bg-amber-700 text-amber-50 border-amber-600' :
                                         'bg-muted-foreground/20 text-muted-foreground'
                                     ]"
                                >
                                    {{ index + 1 }}
                                </div>
                                <div class="pl-1">
                                    <h4 class="font-bold text-foreground text-sm truncate mt-1">
                                        {{ group.name }}
                                    </h4>
                                </div>
                                <div class="mt-4 pl-1">
                                    <div class="flex justify-between items-baseline mb-1">
                                        <span class="text-[10px] text-muted-foreground uppercase font-bold tracking-wider">
                                            {{ __('Rate') }}
                                        </span>
                                        <span class="text-sm font-extrabold text-foreground">{{ group.rate }}%</span>
                                    </div>
                                    <div class="w-full bg-muted rounded-full h-2 overflow-hidden">
                                        <div
                                            class="h-full rounded-full transition-all duration-500"
                                            :class="[
                                                index === 0 ? 'bg-amber-500' :
                                                index === 1 ? 'bg-slate-400' :
                                                index === 2 ? 'bg-amber-700' :
                                                'bg-primary/80'
                                            ]"
                                            :style="{ width: group.rate + '%' }"
                                        ></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="flex flex-col items-center justify-center py-10 text-muted-foreground gap-2">
                            <Users class="h-8 w-8 text-muted-foreground/40" />
                            <span class="text-sm">{{ __('dashboard.no_top_groups') }}</span>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}
</style>
