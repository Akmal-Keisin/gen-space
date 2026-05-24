<script setup lang="ts">
import AppLogoIcon from '@/components/layouts/main/AppLogoIcon.vue';
import { Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="auth-page relative flex min-h-svh bg-background text-foreground">
        <!-- ── Left decorative panel (hidden on mobile) ── -->
        <div
            class="relative hidden flex-col overflow-hidden lg:flex lg:w-[48%] xl:w-[44%]"
            style="background: linear-gradient(155deg, hsl(162 72% 20%), hsl(168 72% 14%) 40%, hsl(176 75% 12%))"
        >
            <!-- Background mesh grid -->
            <div
                class="pointer-events-none absolute inset-0"
                style="
                    background-image:
                        linear-gradient(hsl(162 60% 50% / 0.08) 1px, transparent 1px),
                        linear-gradient(90deg, hsl(162 60% 50% / 0.08) 1px, transparent 1px);
                    background-size: 48px 48px;
                "
            />

            <!-- Radial glow -->
            <div
                class="pointer-events-none absolute inset-0"
                style="
                    background:
                        radial-gradient(ellipse 70% 60% at 30% 40%, hsl(162 72% 40% / 0.25) 0%, transparent 65%),
                        radial-gradient(ellipse 50% 40% at 80% 80%, hsl(176 75% 35% / 0.2) 0%, transparent 60%);
                "
            />

            <!-- Floating Islamic stars -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div
                    class="panel-star absolute"
                    style="width: 28px; height: 28px; top: 8%; left: 12%; animation-delay: 0s; animation-duration: 7s; opacity: 0.25"
                />
                <div
                    class="panel-star absolute"
                    style="width: 16px; height: 16px; top: 22%; left: 72%; animation-delay: 1.5s; animation-duration: 5s; opacity: 0.2"
                />
                <div
                    class="panel-star absolute"
                    style="width: 22px; height: 22px; top: 58%; left: 18%; animation-delay: 3s; animation-duration: 8s; opacity: 0.2"
                />
                <div
                    class="panel-star absolute"
                    style="width: 14px; height: 14px; top: 75%; left: 62%; animation-delay: 0.8s; animation-duration: 6s; opacity: 0.18"
                />
                <div
                    class="panel-star absolute"
                    style="width: 32px; height: 32px; top: 42%; left: 80%; animation-delay: 2.2s; animation-duration: 9s; opacity: 0.15"
                />
                <div
                    class="panel-star absolute"
                    style="width: 12px; height: 12px; top: 88%; left: 30%; animation-delay: 4s; animation-duration: 6s; opacity: 0.2"
                />
            </div>

            <!-- Top: Back to home link -->
            <div class="relative z-10 p-8">
                <Link :href="route('home')" class="group inline-flex items-center gap-2.5">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[8px] p-[6px] text-white transition-transform duration-200 group-hover:scale-105"
                        style="background: hsl(162 60% 50% / 0.25); border: 1px solid hsl(162 60% 60% / 0.3)"
                    >
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="20,2 23,14 35,14 25,22 28,35 20,28 12,35 15,22 5,14 17,14" fill="currentColor" opacity="0.9" />
                            <circle cx="20" cy="20" r="5" fill="white" opacity="0.7" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-white/70 transition-colors duration-200 group-hover:text-white">Gen Space</span>
                </Link>
            </div>

            <!-- Center: Main decorative content -->
            <div class="relative z-10 -mt-8 flex flex-1 flex-col items-center justify-center px-10">
                <!-- Large Islamic arch ornament -->
                <div class="panel-arch-float relative mb-8">
                    <div
                        class="panel-arch relative h-[260px] w-[200px] overflow-hidden"
                        style="
                            background: hsl(162 60% 50% / 0.12);
                            border: 1px solid hsl(162 60% 60% / 0.25);
                            box-shadow:
                                0 0 60px hsl(162 60% 40% / 0.2),
                                inset 0 1px 0 hsl(162 60% 70% / 0.15);
                        "
                    >
                        <!-- Arch SVG geometric pattern -->
                        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 200 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M30 250 Q30 90 100 40 Q170 90 170 250 Z" fill="white" opacity="0.04" />
                            <path d="M50 250 Q50 110 100 68 Q150 110 150 250 Z" fill="white" opacity="0.04" />
                            <!-- Big star at top -->
                            <g opacity="0.5">
                                <polygon points="100,18 104,32 118,32 107,41 111,55 100,46 89,55 93,41 82,32 96,32" fill="white" />
                            </g>
                            <!-- Lattice lines -->
                            <g stroke="white" stroke-width="0.5" opacity="0.12">
                                <line x1="50" y1="70" x2="150" y2="70" />
                                <line x1="50" y1="100" x2="150" y2="100" />
                                <line x1="50" y1="130" x2="150" y2="130" />
                                <line x1="50" y1="160" x2="150" y2="160" />
                                <line x1="50" y1="190" x2="150" y2="190" />
                                <line x1="50" y1="220" x2="150" y2="220" />
                                <line x1="70" y1="60" x2="70" y2="250" />
                                <line x1="100" y1="50" x2="100" y2="250" />
                                <line x1="130" y1="60" x2="130" y2="250" />
                            </g>
                            <!-- Decorative circles -->
                            <circle cx="100" cy="100" r="22" stroke="white" stroke-width="0.8" fill="none" opacity="0.25" />
                            <circle cx="100" cy="100" r="14" stroke="white" stroke-width="0.8" fill="none" opacity="0.18" />
                            <circle cx="100" cy="100" r="5" fill="white" opacity="0.35" />
                            <!-- Small stars -->
                            <g opacity="0.3" fill="white">
                                <polygon points="68,150 70,156 76,156 71,160 73,166 68,162 63,166 65,160 60,156 66,156" />
                                <polygon points="132,170 134,176 140,176 135,180 137,186 132,182 127,186 129,180 124,176 130,176" />
                                <polygon points="78,200 80,206 86,206 81,210 83,216 78,212 73,216 75,210 70,206 76,206" />
                                <polygon points="122,210 124,216 130,216 125,220 127,226 122,222 117,226 119,220 114,216 120,216" />
                            </g>
                        </svg>
                    </div>
                </div>

                <!-- Heading -->
                <div class="max-w-[280px] space-y-3 text-center">
                    <div class="text-[1.8rem] leading-none text-white/30" style="font-family: 'Amiri', serif">بِسْمِ اللَّهِ</div>
                    <h2 class="text-2xl leading-tight font-bold text-white">Panel Admin<br />Gen Space</h2>
                    <p class="text-sm leading-relaxed text-white/55">Kelola jadwal kajian dan absensi komunitas Generus dengan mudah.</p>
                </div>
            </div>

            <!-- Bottom: Quote -->
            <div class="relative z-10 p-8 pt-0">
                <div class="rounded-2xl p-5" style="background: hsl(162 60% 50% / 0.1); border: 1px solid hsl(162 60% 60% / 0.2)">
                    <p class="text-sm leading-relaxed text-white/70 italic" style="font-family: 'Amiri', serif">
                        "Menuntut ilmu adalah kewajiban setiap Muslim."
                    </p>
                    <p class="mt-2 text-xs text-white/40 not-italic">— HR. Ibn Majah</p>
                </div>
            </div>
        </div>

        <!-- ── Right: Login form panel ── -->
        <div class="relative flex flex-1 flex-col items-center justify-center px-6 py-12">
            <!-- Background subtle gradient -->
            <div
                class="pointer-events-none absolute inset-0"
                style="
                    background:
                        radial-gradient(ellipse 70% 60% at 80% 20%, hsl(162 72% 88% / 0.35) 0%, transparent 60%),
                        radial-gradient(ellipse 50% 40% at 20% 90%, hsl(204 60% 88% / 0.25) 0%, transparent 55%);
                "
            />

            <!-- Mobile-only: back link & logo -->
            <div class="absolute top-6 left-6 flex items-center gap-2.5 lg:hidden">
                <Link :href="route('home')" class="group inline-flex items-center gap-2">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-[8px] p-[5px] text-white"
                        style="background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%))"
                    >
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="20,2 23,14 35,14 25,22 28,35 20,28 12,35 15,22 5,14 17,14" fill="currentColor" opacity="0.9" />
                            <circle cx="20" cy="20" r="5" fill="white" opacity="0.7" />
                        </svg>
                    </div>
                    <span
                        class="text-sm font-semibold"
                        style="
                            background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%));
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;
                            background-clip: text;
                        "
                        >Gen Space</span
                    >
                </Link>
            </div>

            <!-- Form container -->
            <div class="relative w-full max-w-[400px]">
                <!-- Logo + heading (centered) -->
                <div class="mb-8 flex flex-col items-center gap-4">
                    <!-- Logo from AppLogoIcon, wrapped in themed container -->
                    <Link
                        :href="route('home')"
                        class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl transition-transform duration-200 hover:scale-105"
                        style="
                            background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%));
                            box-shadow: 0 6px 20px hsl(162 72% 27% / 0.35);
                        "
                    >
                        <AppLogoIcon class="size-10 fill-current text-white" />
                    </Link>
                    <div class="space-y-1 text-center">
                        <h1 class="text-2xl font-bold tracking-tight text-foreground">{{ title }}</h1>
                        <p class="text-sm text-muted-foreground">{{ description }}</p>
                    </div>
                </div>

                <!-- Form card -->
                <div
                    class="relative rounded-2xl border border-border/60 p-7 backdrop-blur-sm"
                    style="
                        background: hsl(162 35% 96% / 0.85);
                        box-shadow:
                            0 4px 24px hsl(162 72% 27% / 0.08),
                            0 1px 4px hsl(162 72% 27% / 0.05);
                    "
                >
                    <!-- Top accent bar -->
                    <div
                        class="absolute top-0 right-8 left-8 h-[3px] rounded-b-full"
                        style="background: linear-gradient(90deg, hsl(162 72% 27%), hsl(176 60% 38%))"
                    />

                    <slot />
                </div>

                <!-- Back to home link at bottom -->
                <div class="mt-6 text-center">
                    <Link
                        :href="route('home')"
                        class="inline-flex items-center gap-1.5 text-xs text-muted-foreground transition-colors duration-200 hover:text-primary"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path
                                fill-rule="evenodd"
                                d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        Kembali ke beranda
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-page {
    font-family: 'Outfit', 'Instrument Sans', system-ui, sans-serif;
}

/* Mosque arch border-radius trick */
.panel-arch {
    border-radius: 50% 50% 8px 8px / 55% 55% 8px 8px;
}

/* Floating arch animation */
.panel-arch-float {
    animation: archFloat 7s ease-in-out infinite;
}
@keyframes archFloat {
    0%,
    100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-12px);
    }
}

/* Floating Islamic geometric star */
.panel-star {
    background: conic-gradient(
        from 0deg,
        white 0deg 45deg,
        transparent 45deg 90deg,
        white 90deg 135deg,
        transparent 135deg 180deg,
        white 180deg 225deg,
        transparent 225deg 270deg,
        white 270deg 315deg,
        transparent 315deg 360deg
    );
    clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
    animation: starDrift linear infinite;
}
@keyframes starDrift {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.15;
    }
    25% {
        opacity: 0.35;
    }
    50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 0.25;
    }
    75% {
        opacity: 0.35;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.15;
    }
}
</style>
