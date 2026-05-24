<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { BrowserMultiFormatReader } from '@zxing/browser';
import { ArrowLeft, CalendarDays, CheckCircle, Clock, QrCode, ScanLine, XCircle } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

interface AttendanceData {
    id: number;
    schedule_snapshot: any;
    date: string;
}

const props = defineProps<{
    attendance: AttendanceData;
}>();

const { __ } = useTrans();

// Refs
const videoRef = ref<HTMLVideoElement | null>(null);
const scanStatus = ref<'idle' | 'success' | 'error'>('idle');
const scanMessage = ref('');
const scanName = ref('');
const isProcessing = ref(false);
const cameraError = ref('');

let codeReader: BrowserMultiFormatReader | null = null;
let cooldownTimer: ReturnType<typeof setTimeout> | null = null;
let resetTimer: ReturnType<typeof setTimeout> | null = null;

// Map backend error codes to translation keys
const errorCodeMap: Record<string, string> = {
    user_not_found: 'attendance.error_user_not_found',
    out_of_scope: 'attendance.error_out_of_scope',
    already_attended: 'attendance.error_already_attended',
};

async function handleScan(uuid: string) {
    if (isProcessing.value) return;
    isProcessing.value = true;

    try {
        const response = await fetch(route('attendance.scan.store', props.attendance.id), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '',
            },
            body: JSON.stringify({ uuid }),
        });

        const data = await response.json();

        if (data.status === 'success') {
            scanStatus.value = 'success';
            scanName.value = data.name;
            scanMessage.value = `${__('attendance.scan_success').replace(':name', data.name)} (${__('attendance.status_' + data.attendance_status)})`;
        } else {
            scanStatus.value = 'error';
            const translationKey = errorCodeMap[data.code] ?? 'attendance.error_user_not_found';
            scanMessage.value = __(translationKey);
        }
    } catch {
        scanStatus.value = 'error';
        scanMessage.value = __('attendance.error_user_not_found');
    }

    // Reset UI after 2.5 seconds
    resetTimer = setTimeout(() => {
        scanStatus.value = 'idle';
        scanMessage.value = '';
        scanName.value = '';
        isProcessing.value = false;
        cooldownTimer = null;
    }, 2500);
}

async function startScanner() {
    if (!videoRef.value) return;

    codeReader = new BrowserMultiFormatReader();

    try {
        const devices = await BrowserMultiFormatReader.listVideoInputDevices();
        const deviceId = devices.length > 0 ? devices[devices.length - 1].deviceId : undefined;

        codeReader.decodeFromVideoDevice(deviceId, videoRef.value, (result) => {
            if (result && !isProcessing.value) {
                handleScan(result.getText());
            }
        });
    } catch (e: unknown) {
        const errorMessage = e instanceof Error ? e.message : 'Unknown error';
        cameraError.value = `Camera access failed: ${errorMessage}`;
    }
}

function stopScanner() {
    if (codeReader) {
        BrowserMultiFormatReader.releaseAllStreams();
        codeReader = null;
    }
    if (cooldownTimer) clearTimeout(cooldownTimer);
    if (resetTimer) clearTimeout(resetTimer);
}

onMounted(startScanner);
onUnmounted(stopScanner);
</script>

<template>
    <AppLayout :title="__('attendance.scanner_title')">
        <div class="space-y-4 p-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Button variant="outline" size="icon" as-child>
                    <Link :href="route('attendance.show', props.attendance.id)">
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                </Button>
                <div>
                    <h1 class="text-2xl font-semibold">{{ __('attendance.scanner_title') }}</h1>
                    <p class="text-sm text-muted-foreground">{{ __('attendance.scanner_subtitle') }}</p>
                </div>
            </div>

            <!-- Session Info Card -->
            <Card>
                <CardHeader class="pb-3">
                    <CardTitle class="text-base">{{ props.attendance.schedule_snapshot.name }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-wrap gap-4 text-sm text-muted-foreground">
                        <div class="flex items-center gap-1.5">
                            <CalendarDays class="h-4 w-4 shrink-0" />
                            <span>{{ props.attendance.date }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <Clock class="h-4 w-4 shrink-0" />
                            <span>{{ props.attendance.schedule_snapshot.clock_in }} – {{ props.attendance.schedule_snapshot.clock_out }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Scanner Viewport -->
            <Card class="overflow-hidden">
                <CardContent class="p-0">
                    <div class="relative bg-black">
                        <!-- Camera feed -->
                        <video ref="videoRef" class="w-full" style="max-height: 420px; object-fit: cover" autoplay muted playsinline />

                        <!-- Scan overlay frame -->
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="relative h-56 w-56">
                                <!-- Corner brackets -->
                                <span class="absolute top-0 left-0 h-8 w-8 rounded-tl-lg border-t-4 border-l-4 border-primary" />
                                <span class="absolute top-0 right-0 h-8 w-8 rounded-tr-lg border-t-4 border-r-4 border-primary" />
                                <span class="absolute bottom-0 left-0 h-8 w-8 rounded-bl-lg border-b-4 border-l-4 border-primary" />
                                <span class="absolute right-0 bottom-0 h-8 w-8 rounded-br-lg border-r-4 border-b-4 border-primary" />

                                <!-- Animated scan line -->
                                <div
                                    v-if="scanStatus === 'idle' && !cameraError"
                                    class="absolute right-2 left-2 h-0.5 rounded-full bg-primary/70 shadow-[0_0_8px_2px_hsl(var(--primary)/0.5)]"
                                    style="animation: scan-line 2s ease-in-out infinite"
                                />
                            </div>
                        </div>

                        <!-- Success overlay -->
                        <Transition name="fade">
                            <div
                                v-if="scanStatus === 'success'"
                                class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-black/60 backdrop-blur-sm"
                            >
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-green-500/20 ring-2 ring-green-500">
                                    <CheckCircle class="h-8 w-8 text-green-400" />
                                </div>
                                <p class="text-center text-lg font-semibold text-white">{{ scanName }}</p>
                                <p class="text-center text-sm text-green-300">{{ scanMessage }}</p>
                            </div>
                        </Transition>

                        <!-- Error overlay -->
                        <Transition name="fade">
                            <div
                                v-if="scanStatus === 'error'"
                                class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-black/60 backdrop-blur-sm"
                            >
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-destructive/20 ring-2 ring-destructive">
                                    <XCircle class="h-8 w-8 text-destructive" />
                                </div>
                                <p class="text-center text-sm font-medium text-white">{{ scanMessage }}</p>
                            </div>
                        </Transition>

                        <!-- Camera error -->
                        <div v-if="cameraError" class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-black/80 p-6 text-center">
                            <XCircle class="h-10 w-10 text-destructive" />
                            <p class="text-sm text-muted-foreground">{{ cameraError }}</p>
                        </div>
                    </div>

                    <!-- Status bar below camera -->
                    <div
                        class="flex items-center justify-center gap-2 border-t p-4 text-sm"
                        :class="{
                            'text-muted-foreground': scanStatus === 'idle',
                            'text-green-600 dark:text-green-400': scanStatus === 'success',
                            'text-destructive': scanStatus === 'error',
                        }"
                    >
                        <template v-if="scanStatus === 'idle'">
                            <ScanLine class="h-4 w-4 animate-pulse" />
                            <span>{{ __('attendance.scanner_instruction') }}</span>
                        </template>
                        <template v-else-if="scanStatus === 'success'">
                            <CheckCircle class="h-4 w-4" />
                            <span>{{ scanMessage }}</span>
                        </template>
                        <template v-else-if="scanStatus === 'error'">
                            <XCircle class="h-4 w-4" />
                            <span>{{ scanMessage }}</span>
                        </template>
                    </div>
                </CardContent>
            </Card>

            <!-- QR icon hint -->
            <div class="flex items-center justify-center gap-2 text-xs text-muted-foreground">
                <QrCode class="h-3.5 w-3.5" />
                <span>Scanning will resume automatically after each result</span>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
@keyframes scan-line {
    0% {
        top: 8px;
        opacity: 1;
    }
    50% {
        top: calc(100% - 8px);
        opacity: 0.6;
    }
    100% {
        top: 8px;
        opacity: 1;
    }
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
