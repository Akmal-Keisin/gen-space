<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, QrCode } from 'lucide-vue-next';

interface AttendanceData {
    id: number;
    schedule_snapshot: any;
    date: string;
    attendance_users: Array<{
        id: number;
        status: string;
        attended_at: string | null;
        user: {
            name: string;
            group?: {
                name: string;
            };
        };
    }>;
}

const props = defineProps<{
    attendance: AttendanceData;
    can?: { scan?: boolean };
}>();

const { __ } = useTrans();

const getStatusBadgeVariant = (status: string) => {
    switch (status) {
        case 'early':
            return 'secondary';
        case 'on-time':
            return 'default';
        case 'late':
            return 'destructive';
        default:
            return 'outline';
    }
};

const formatTime = (datetime: string | null) => {
    if (!datetime) return '-';
    return new Date(datetime).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <AppLayout :title="__('attendance.detail_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('attendance.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ __('attendance.detail_title') }}</h1>
                        <p class="text-sm text-muted-foreground">{{ props.attendance.schedule_snapshot.name }}</p>
                    </div>
                </div>
                <Button v-if="props.can?.scan" as-child>
                    <Link :href="route('attendance.scan', props.attendance.id)">
                        <QrCode class="mr-2 h-4 w-4" />
                        {{ __('attendance.button_scan') }}
                    </Link>
                </Button>
            </div>

            <!-- Session Info -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ __('attendance.information_card') }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('attendance.label_schedule') }}</Label>
                            <p class="text-lg font-medium">{{ props.attendance.schedule_snapshot.name }}</p>
                        </div>
                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('attendance.label_date') }}</Label>
                            <p class="text-lg font-medium">{{ props.attendance.date }}</p>
                        </div>
                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('attendance.label_clock_in') }}</Label>
                            <p class="text-lg font-medium">{{ props.attendance.schedule_snapshot.clock_in }}</p>
                        </div>
                        <div class="grid gap-1">
                            <Label class="text-muted-foreground">{{ __('attendance.label_clock_out') }}</Label>
                            <p class="text-lg font-medium">{{ props.attendance.schedule_snapshot.clock_out }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Attendees Table -->
            <Card>
                <CardHeader>
                    <CardTitle>{{ __('attendance.attendees_title') }} ({{ props.attendance.attendance_users.length }})</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>{{ __('attendance.label_user') }}</TableHead>
                                <TableHead>{{ __('attendance.label_group') }}</TableHead>
                                <TableHead>{{ __('attendance.label_status') }}</TableHead>
                                <TableHead>{{ __('attendance.label_attended_at') }}</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="props.attendance.attendance_users.length === 0">
                                <TableCell colspan="4" class="py-6 text-center text-muted-foreground">
                                    {{ __('attendance.no_attendees') }}
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="attendee in props.attendance.attendance_users" :key="attendee.id">
                                <TableCell class="font-medium">{{ attendee.user.name }}</TableCell>
                                <TableCell>{{ attendee.user.group?.name || '-' }}</TableCell>
                                <TableCell>
                                    <Badge :variant="getStatusBadgeVariant(attendee.status)">
                                        {{ __('attendance.status_' + attendee.status) }}
                                    </Badge>
                                </TableCell>
                                <TableCell>{{ formatTime(attendee.attended_at) }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
