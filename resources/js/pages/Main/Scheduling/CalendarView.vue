<script setup lang="ts">
import { useTrans } from '@/composables/useTrans';
import { router } from '@inertiajs/vue3';
import { createCalendar, createViewDay, createViewMonthAgenda, createViewMonthGrid, createViewWeek } from '@schedule-x/calendar';
import { createEventModalPlugin } from '@schedule-x/event-modal';
import { createEventsServicePlugin } from '@schedule-x/events-service';
import '@schedule-x/theme-default/dist/index.css';
import { ScheduleXCalendar } from '@schedule-x/vue';
import axios from 'axios';
import { onMounted, ref, shallowRef } from 'vue';

interface DateEvent {
    id: number;
    title: string;
    start: string;
    end: string;
    calendarId: string;
}

const { __ } = useTrans();

const eventsService = createEventsServicePlugin();
const eventModal = createEventModalPlugin();

import { Button } from '@/components/ui/button';
import { Calendar, Clock } from 'lucide-vue-next';

const calendarApp = shallowRef(
    createCalendar({
        views: [createViewMonthGrid(), createViewMonthAgenda(), createViewWeek(), createViewDay()],
        events: [],
        plugins: [eventsService, eventModal],
        calendars: {
            region: {
                colorName: 'region',
                lightColors: { main: '#10B981', container: '#D1FAE5', onContainer: '#065F46' },
                darkColors: { main: '#10B981', container: '#064E3B', onContainer: '#A7F3D0' },
            },
            village: {
                colorName: 'village',
                lightColors: { main: '#0D9488', container: '#CCFBF1', onContainer: '#115E59' },
                darkColors: { main: '#0D9488', container: '#134E4A', onContainer: '#99F6E4' },
            },
            group: {
                colorName: 'group',
                lightColors: { main: '#6366F1', container: '#E0E7FF', onContainer: '#3730A3' },
                darkColors: { main: '#6366F1', container: '#312E81', onContainer: '#C7D2FE' },
            },
            default: {
                colorName: 'default',
                lightColors: { main: '#64748B', container: '#F1F5F9', onContainer: '#334155' },
                darkColors: { main: '#64748B', container: '#0F172A', onContainer: '#CBD5E1' },
            },
        },
    }),
);

const isLoading = ref(true);

onMounted(async () => {
    try {
        const response = await axios.get(route('scheduling.events'));
        const dateEvents = response.data.map((item: DateEvent) => {
            return {
                ...item,
                start: Temporal.PlainDate.from(item.start),
                end: Temporal.PlainDate.from(item.end),
            };
        });
        console.log(dateEvents);
        eventsService.set(dateEvents);
    } catch (e) {
        console.error('Failed to load events', e);
    } finally {
        isLoading.value = false;
    }
});

function editSchedule(id: string) {
    router.get(route('scheduling.edit', id));
}

function deleteSchedule(id: string) {
    if (confirm(__('scheduling.delete_confirm'))) {
        router.delete(route('scheduling.destroy', id), {
            onSuccess: () => {
                eventsService.remove(id);
                eventModal.close();
            },
        });
    }
}
</script>

<template>
    <div>
        <div class="sx-calendar-container h-[750px] w-full overflow-hidden rounded-xl border border-border/50 bg-card shadow-sm">
            <div v-if="isLoading" class="flex h-full w-full items-center justify-center">
                <div class="flex flex-col items-center gap-2">
                    <div class="h-6 w-6 animate-spin rounded-full border-b-2 border-primary"></div>
                    <span class="text-sm text-muted-foreground">{{ __('Loading calendar...') }}</span>
                </div>
            </div>
            <ScheduleXCalendar v-else :calendar-app="calendarApp">
                <template #eventModal="{ calendarEvent }">
                    <div class="w-full rounded-lg border border-border bg-popover p-4 text-popover-foreground shadow-lg">
                        <div class="mb-3">
                            <h2 class="text-lg font-semibold">{{ calendarEvent.title }}</h2>
                            <span
                                class="mt-1 inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-medium text-primary capitalize"
                            >
                                {{ calendarEvent.calendarId }} Scope
                            </span>
                        </div>

                        <div class="grid gap-3 py-2">
                            <div class="flex items-center gap-3 text-sm">
                                <Calendar class="h-4 w-4 text-muted-foreground" />
                                <span>{{ calendarEvent.start.toString().split(' ')[0] }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <Clock class="h-4 w-4 text-muted-foreground" />
                                <span
                                    >{{ calendarEvent.start.toString().split(' ')[1] || '00:00' }} -
                                    {{ calendarEvent.end.toString().split(' ')[1] || '23:59' }}</span
                                >
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end gap-2">
                            <Button variant="outline" size="sm" @click="editSchedule(String(calendarEvent.id))">{{ __('Edit') }}</Button>
                            <Button variant="destructive" size="sm" @click="deleteSchedule(String(calendarEvent.id))">{{ __('Delete') }}</Button>
                        </div>
                    </div>
                </template>
            </ScheduleXCalendar>
        </div>
    </div>
</template>

<style>
/* Adjust sx styles to follow dark mode seamlessly if active */
.sx-vue-calendar-wrapper {
    width: 100%;
    height: 100%;
}
.sx-calendar-container .sx-react-calendar-wrapper {
    height: 100%;
}
</style>
