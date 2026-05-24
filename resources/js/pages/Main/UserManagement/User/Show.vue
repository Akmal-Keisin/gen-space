<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useTrans } from '@/composables/useTrans';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Check, Copy, Database, Download, Pencil, QrCode } from 'lucide-vue-next';
import QrcodeVue from 'qrcode.vue';
import { ref } from 'vue';

interface User {
    id: number;
    uuid?: string;
    name: string;
    phone_number: string;
    category?: string;
    group_id: number | null;
    group?: {
        id: number;
        village_id: number;
        name: string;
        village?: {
            id: number;
            name: string;
        };
    };
}

interface UserCategory {
    value: string;
    label: string;
}

const props = defineProps<{
    user: User;
    userCategories: UserCategory[];
    can?: { edit?: boolean; data?: boolean };
}>();

const { __ } = useTrans();

const copied = ref(false);

const downloadQRCode = () => {
    const canvas = document.querySelector('.qr-code-container canvas') as HTMLCanvasElement;
    if (canvas) {
        const url = canvas.toDataURL('image/png');
        const a = document.createElement('a');
        a.href = url;
        a.download = `QR_${props.user.name.replace(/\s+/g, '_')}.png`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }
};

const copyUUID = () => {
    if (props.user.uuid) {
        navigator.clipboard.writeText(props.user.uuid);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    }
};
</script>

<template>
    <AppLayout :title="__('user.show_title')">
        <div class="space-y-6 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Button variant="outline" size="icon" as-child>
                        <Link :href="route('master-data.users.index')">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>
                    <div>
                        <h1 class="text-2xl font-semibold">{{ __('user.show_title') }}</h1>
                        <p class="text-sm text-muted-foreground">{{ __('user.show_subtitle') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button v-if="props.can?.data" variant="outline" as-child>
                        <Link :href="route('master-data.users.data', user.id)">
                            <Database class="mr-2 h-4 w-4" />
                            {{ __('user.button_additional_data') }}
                        </Link>
                    </Button>
                    <Button v-if="props.can?.edit" as-child>
                        <Link :href="route('master-data.users.edit', user.id)">
                            <Pencil class="mr-2 h-4 w-4" />
                            {{ __('user.button_edit_basic_info') }}
                        </Link>
                    </Button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>{{ __('user.basic_info_card') }}</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground">ID</p>
                            <p class="font-medium">{{ user.id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_name') }}</p>
                            <p class="font-medium">{{ user.name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_phone') }}</p>
                            <p class="font-medium">{{ user.phone_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_category') }}</p>
                            <p class="font-medium">
                                {{ userCategories.find((c) => c.value === user.category)?.label || __('user.no_category') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_village') }}</p>
                            <p class="font-medium">{{ user.group?.village?.name || __('user.no_village') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground">{{ __('user.label_group') }}</p>
                            <p class="font-medium">{{ user.group?.name || __('user.no_group') }}</p>
                        </div>
                    </CardContent>
                </Card>

                <div class="space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>{{ __('user.quick_actions_card') }}</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-3">
                            <Button variant="outline" class="w-full justify-start" as-child>
                                <Link :href="route('master-data.users.data', user.id)">
                                    <Database class="mr-2 h-4 w-4" />
                                    {{ __('user.button_manage_additional_data') }}
                                </Link>
                            </Button>
                            <Button variant="outline" class="w-full justify-start" as-child>
                                <Link :href="route('master-data.users.edit', user.id)">
                                    <Pencil class="mr-2 h-4 w-4" />
                                    {{ __('user.button_edit_basic_info') }}
                                </Link>
                            </Button>
                        </CardContent>
                    </Card>

                    <!-- QR Code Card -->
                    <Card
                        class="overflow-hidden border border-primary/10 bg-gradient-to-br from-card to-primary/5 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5"
                    >
                        <CardHeader class="border-b border-primary/5 pb-2">
                            <div class="flex items-center gap-2">
                                <div class="rounded-lg bg-primary/10 p-2 text-primary">
                                    <QrCode class="h-5 w-5" />
                                </div>
                                <div>
                                    <CardTitle class="text-lg font-bold text-foreground">User QR Code</CardTitle>
                                    <p class="text-xs text-muted-foreground">Scan identifier for authentication & validation</p>
                                </div>
                            </div>
                        </CardHeader>
                        <CardContent class="flex flex-col items-center justify-center space-y-6 p-6">
                            <!-- QR Code Container with dynamic border and scanning micro-animation effect -->
                            <div
                                class="group qr-code-container relative rounded-2xl border border-primary/15 bg-white p-4 shadow-inner transition-transform duration-500 hover:scale-105"
                            >
                                <!-- Neon corners decoration -->
                                <div class="absolute -top-1 -left-1 h-4 w-4 rounded-tl border-t-2 border-l-2 border-primary"></div>
                                <div class="absolute -top-1 -right-1 h-4 w-4 rounded-tr border-t-2 border-r-2 border-primary"></div>
                                <div class="absolute -bottom-1 -left-1 h-4 w-4 rounded-bl border-b-2 border-l-2 border-primary"></div>
                                <div class="absolute -right-1 -bottom-1 h-4 w-4 rounded-br border-r-2 border-b-2 border-primary"></div>

                                <qrcode-vue
                                    v-if="user.uuid"
                                    :value="user.uuid"
                                    :size="160"
                                    level="H"
                                    class="block"
                                    foreground="#09090b"
                                    background="#ffffff"
                                />
                            </div>

                            <div class="w-full space-y-3 text-center">
                                <!-- Monospace UUID label -->
                                <div
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-muted px-3 py-1.5 font-mono text-xs text-muted-foreground select-all"
                                >
                                    <span class="max-w-[240px] truncate">{{ user.uuid }}</span>
                                    <button
                                        @click="copyUUID"
                                        type="button"
                                        class="rounded p-1 text-primary transition-colors hover:bg-primary/10 hover:text-primary/80"
                                        title="Copy UUID"
                                    >
                                        <Check v-if="copied" class="h-3.5 w-3.5 text-green-500" />
                                        <Copy v-else class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <!-- Action buttons -->
                                <div class="flex w-full gap-2">
                                    <Button
                                        variant="outline"
                                        class="w-full gap-2 border-primary/20 text-xs font-medium transition-all duration-300 hover:bg-primary/5"
                                        @click="downloadQRCode"
                                    >
                                        <Download class="h-4 w-4" />
                                        Download PNG
                                    </Button>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
