<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const currentGreeting = ref('');
const floatingStars = ref<{ x: number; y: number; size: number; delay: number; duration: number }[]>([]);

function getIslamicGreeting() {
    const hour = new Date().getHours();
    if (hour >= 4 && hour < 12) return 'Selamat Pagi 🌅';
    if (hour >= 12 && hour < 15) return 'Selamat Siang ☀️';
    if (hour >= 15 && hour < 18) return 'Selamat Sore 🌤️';
    return 'Selamat Malam 🌙';
}

function generateStars() {
    floatingStars.value = Array.from({ length: 18 }, () => ({
        x: Math.random() * 100,
        y: Math.random() * 100,
        size: 12 + Math.random() * 20,
        delay: Math.random() * 6,
        duration: 5 + Math.random() * 6,
    }));
}

onMounted(() => {
    currentGreeting.value = getIslamicGreeting();
    generateStars();
});

const features = [
    {
        icon: '📅',
        title: 'Jadwal Kajian',
        description: 'Atur dan pantau jadwal kajian, pengajian, dan kegiatan rutin komunitas dengan mudah.',
    },
    {
        icon: '✅',
        title: 'Absensi Digital',
        description: 'Rekam kehadiran anggota secara real-time. Tidak perlu kertas, semua tercatat rapi.',
    },
    {
        icon: '👥',
        title: 'Manajemen Anggota',
        description: 'Kelola data anggota komunitas lengkap dari biodata hingga riwayat kehadiran.',
    },
    {
        icon: '📊',
        title: 'Laporan Progres',
        description: 'Lihat statistik keaktifan anggota dan perkembangan kajian secara menyeluruh.',
    },
    {
        icon: '🗺️',
        title: 'Wilayah Terstruktur',
        description: 'Hierarki Region → Desa → Kelompok untuk manajemen komunitas yang terorganisir.',
    },
    {
        icon: '🔒',
        title: 'Akses Terkontrol',
        description: 'Sistem role berbasis izin memastikan data aman dan hanya diakses yang berwenang.',
    },
];
</script>

<template>
    <Head title="Gen Space — Sistem Manajemen Generus">
        <meta
            name="description"
            content="Gen Space — Platform digital untuk manajemen komunitas Islam, jadwal kajian, dan absensi anggota Generus."
        />
    </Head>

    <div class="gs-page relative min-h-screen overflow-x-hidden bg-background text-foreground">
        <!-- ── Animated Background ── -->
        <div class="pointer-events-none fixed inset-0 z-0">
            <!-- Radial gradient blobs -->
            <div
                class="absolute inset-0"
                style="
                    background:
                        radial-gradient(ellipse 80% 60% at 10% -10%, hsl(162 72% 85%) 0%, transparent 60%),
                        radial-gradient(ellipse 60% 50% at 90% 80%, hsl(204 60% 88%) 0%, transparent 55%),
                        radial-gradient(ellipse 50% 40% at 50% 50%, hsl(176 60% 92%) 0%, transparent 70%);
                "
            />
            <!-- Subtle mesh grid -->
            <div
                class="absolute inset-0"
                style="
                    background-image:
                        linear-gradient(hsl(168 30% 72% / 0.15) 1px, transparent 1px),
                        linear-gradient(90deg, hsl(168 30% 72% / 0.15) 1px, transparent 1px);
                    background-size: 60px 60px;
                "
            />
            <!-- Floating Islamic geometric stars -->
            <div
                v-for="(star, i) in floatingStars"
                :key="i"
                class="float-star absolute opacity-35"
                :style="{
                    left: star.x + '%',
                    top: star.y + '%',
                    width: star.size + 'px',
                    height: star.size + 'px',
                    animationDelay: star.delay + 's',
                    animationDuration: star.duration + 's',
                }"
            />
        </div>

        <!-- ── NAVBAR ── -->
        <nav class="fixed top-0 right-0 left-0 z-[100] border-b border-border/40 bg-background/85 px-6 backdrop-blur-xl">
            <div class="mx-auto flex h-[68px] max-w-[1200px] items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-2.5">
                    <div
                        class="flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-[10px] p-[7px] text-white"
                        style="background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%)); box-shadow: 0 4px 12px hsl(162 72% 27% / 0.3)"
                    >
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="20,2 23,14 35,14 25,22 28,35 20,28 12,35 15,22 5,14 17,14" fill="currentColor" opacity="0.9" />
                            <circle cx="20" cy="20" r="5" fill="white" opacity="0.7" />
                        </svg>
                    </div>
                    <span class="gs-gradient-text text-xl font-bold tracking-tight">Gen Space</span>
                </div>

                <!-- Nav links -->
                <div class="flex items-center gap-6">
                    <!-- Coming soon user login -->
                    <div class="inline-flex cursor-not-allowed" title="Segera hadir — fitur login anggota sedang dalam pengembangan">
                        <button
                            id="nav-user-btn"
                            disabled
                            class="pointer-events-none inline-flex cursor-not-allowed items-center gap-2 rounded-full border-2 border-border bg-card/70 px-4 py-2 text-sm font-medium text-muted-foreground opacity-55 select-none"
                            style="filter: grayscale(0.3)"
                        >
                            <span>👤</span>
                            <span class="hidden md:inline">Login Anggota</span>
                            <span
                                class="rounded-full border border-primary/25 bg-primary/10 px-1.5 py-0.5 text-[0.65rem] leading-snug font-bold tracking-wider text-primary uppercase"
                                >Soon</span
                            >
                        </button>
                    </div>

                    <!-- Admin login -->
                    <Link
                        :href="route('login')"
                        id="nav-login-btn"
                        class="inline-flex items-center gap-2 rounded-full border-2 border-primary/40 bg-transparent px-5 py-2 text-sm font-semibold text-primary transition-all duration-200 hover:-translate-y-px hover:border-primary hover:bg-primary/8"
                    >
                        Masuk sebagai Admin
                    </Link>
                </div>
            </div>
        </nav>

        <!-- ── HERO ── -->
        <section class="relative z-[1] px-6 pt-36 pb-20">
            <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-12 lg:grid-cols-2">
                <!-- Left: Text content -->
                <div class="flex flex-col items-center gap-6 text-center lg:items-start lg:text-left">
                    <!-- Greeting badge -->
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-4 py-1.5 text-xs font-semibold text-primary backdrop-blur-sm"
                    >
                        <span class="h-1.5 w-1.5 shrink-0 animate-pulse rounded-full bg-primary/70" />
                        <span>{{ currentGreeting }} &nbsp;·&nbsp; Bismillahirrahmanirrahim</span>
                    </div>

                    <!-- Arabic accent -->
                    <div class="text-4xl leading-none text-primary/70" style="font-family: 'Amiri', serif">بِسْمِ اللَّهِ</div>

                    <!-- Heading -->
                    <h1 class="m-0 text-[clamp(2.4rem,5vw,3.8rem)] leading-[1.1] font-extrabold tracking-tight">
                        Sistem Manajemen
                        <span class="gs-gradient-text">Generus</span>
                        Digital
                    </h1>

                    <p class="m-0 max-w-[500px] text-[1.1rem] leading-[1.75] text-muted-foreground">
                        Platform modern untuk mengelola jadwal kajian, absensi, dan data anggota komunitas Islam dengan mudah, rapi, dan menyenangkan.
                        ✨
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                        <!-- Admin login -->
                        <Link
                            :href="route('login')"
                            id="hero-admin-btn"
                            class="gs-btn-primary inline-flex items-center gap-2 rounded-full px-7 py-3 text-[0.95rem] font-semibold text-white transition-all duration-200"
                        >
                            <span>🔑</span>
                            <span>Login sebagai Admin</span>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                                class="gs-arrow h-4 w-4 transition-transform duration-200"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </Link>

                        <!-- User login - coming soon -->
                        <div class="inline-flex cursor-not-allowed" title="Segera hadir — fitur login anggota sedang dalam pengembangan 🚧">
                            <button
                                id="hero-user-btn"
                                disabled
                                class="pointer-events-none inline-flex cursor-not-allowed items-center gap-2 rounded-full border-2 border-border bg-card/70 px-6 py-3 text-[0.95rem] font-medium text-muted-foreground opacity-55 select-none"
                                style="filter: grayscale(0.3)"
                            >
                                <span>👤</span>
                                <span>Login sebagai Anggota</span>
                                <span
                                    class="shrink-0 rounded-full border border-primary/25 bg-primary/10 px-2 py-0.5 text-[0.65rem] leading-snug font-bold tracking-wider text-primary uppercase"
                                    >Coming Soon</span
                                >
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right: Arch illustration -->
                <div class="order-first flex items-center justify-center lg:order-last">
                    <div class="arch-float relative h-[380px] w-[280px] lg:h-[440px] lg:w-[320px]">
                        <div
                            class="arch-shape relative h-full w-full overflow-hidden text-primary backdrop-blur-xl"
                            style="
                                background: linear-gradient(170deg, hsl(162 72% 27% / 0.12), hsl(176 60% 38% / 0.1));
                                border: 1px solid hsl(162 72% 27% / 0.25);
                                box-shadow:
                                    0 20px 60px hsl(162 72% 27% / 0.18),
                                    inset 0 1px 0 hsl(162 72% 27% / 0.2);
                            "
                        >
                            <!-- Inner glow -->
                            <div
                                class="absolute inset-0"
                                style="background: radial-gradient(ellipse at top, hsl(162 72% 27% / 0.12) 0%, transparent 65%)"
                            />

                            <!-- SVG geometric pattern -->
                            <svg
                                class="absolute inset-0 h-full w-full text-primary"
                                viewBox="0 0 300 400"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path d="M50 380 Q50 160 150 80 Q250 160 250 380 Z" fill="currentColor" opacity="0.08" />
                                <path d="M70 380 Q70 180 150 110 Q230 180 230 380 Z" fill="currentColor" opacity="0.08" />
                                <g opacity="0.25">
                                    <polygon points="150,40 158,65 185,65 163,80 171,105 150,90 129,105 137,80 115,65 142,65" fill="currentColor" />
                                </g>
                                <g stroke="currentColor" stroke-width="0.8" opacity="0.15">
                                    <line x1="80" y1="120" x2="220" y2="120" />
                                    <line x1="80" y1="160" x2="220" y2="160" />
                                    <line x1="80" y1="200" x2="220" y2="200" />
                                    <line x1="80" y1="240" x2="220" y2="240" />
                                    <line x1="80" y1="280" x2="220" y2="280" />
                                    <line x1="80" y1="320" x2="220" y2="320" />
                                    <line x1="100" y1="100" x2="100" y2="380" />
                                    <line x1="130" y1="90" x2="130" y2="380" />
                                    <line x1="150" y1="85" x2="150" y2="380" />
                                    <line x1="170" y1="90" x2="170" y2="380" />
                                    <line x1="200" y1="100" x2="200" y2="380" />
                                </g>
                                <circle cx="150" cy="160" r="30" stroke="currentColor" stroke-width="1" fill="none" opacity="0.3" />
                                <circle cx="150" cy="160" r="20" stroke="currentColor" stroke-width="1" fill="none" opacity="0.2" />
                                <circle cx="150" cy="160" r="8" fill="currentColor" opacity="0.4" />
                                <g opacity="0.3" fill="currentColor">
                                    <polygon points="110,220 112,226 118,226 113,230 115,236 110,232 105,236 107,230 102,226 108,226" />
                                    <polygon points="190,240 192,246 198,246 193,250 195,256 190,252 185,256 187,250 182,246 188,246" />
                                    <polygon points="120,300 122,306 128,306 123,310 125,316 120,312 115,316 117,310 112,306 118,306" />
                                    <polygon points="180,310 182,316 188,316 183,320 185,326 180,322 175,326 177,320 172,316 178,316" />
                                </g>
                            </svg>

                            <!-- Floating info cards -->
                            <div class="absolute right-0 bottom-10 left-0 flex flex-col gap-3 px-6">
                                <div
                                    class="card-pulse flex items-center gap-3 rounded-[14px] border border-primary/20 bg-background/85 p-3 backdrop-blur-sm"
                                    style="box-shadow: 0 4px 14px hsl(162 72% 27% / 0.12)"
                                >
                                    <span class="shrink-0 text-2xl">📖</span>
                                    <div>
                                        <div class="text-[0.75rem] font-semibold tracking-wider text-muted-foreground uppercase">Kajian Aktif</div>
                                        <div class="text-base font-bold text-primary">Hari Ini</div>
                                    </div>
                                </div>
                                <div
                                    class="card-pulse-alt flex items-center gap-3 rounded-[14px] border border-primary/20 bg-background/85 p-3 backdrop-blur-sm"
                                    style="box-shadow: 0 4px 14px hsl(162 72% 27% / 0.12)"
                                >
                                    <span class="shrink-0 text-2xl">✅</span>
                                    <div>
                                        <div class="text-[0.75rem] font-semibold tracking-wider text-muted-foreground uppercase">Absensi</div>
                                        <div class="text-base font-bold text-primary">Real-time</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── FEATURES ── -->
        <section id="features" class="relative z-[1] border-t border-b border-border bg-card/60 px-6 py-20 backdrop-blur-sm">
            <div class="mx-auto max-w-[1200px]">
                <!-- Section header -->
                <div class="mb-14 text-center">
                    <div class="mb-4 inline-block rounded-full border border-primary/20 bg-primary/10 px-4 py-1.5 text-xs font-semibold text-primary">
                        ✨ Fitur Unggulan
                    </div>
                    <h2 class="m-0 mb-3 text-[clamp(1.8rem,3.5vw,2.6rem)] font-extrabold tracking-tight text-foreground">Semua yang Kamu Butuhkan</h2>
                    <p class="m-0 mx-auto max-w-[560px] text-[1.05rem] leading-[1.7] text-muted-foreground">
                        Dari pendataan anggota hingga laporan kehadiran, Gen Space hadir sebagai teman setia pengelolaan Generus.
                    </p>
                </div>

                <!-- Feature cards grid -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="gs-feature-card relative overflow-hidden rounded-[20px] border border-border/50 bg-background/90 p-7 backdrop-blur-sm transition-all duration-300 hover:-translate-y-1 hover:border-primary/35 hover:shadow-[0_12px_36px_hsl(162_72%_27%_/_0.15)]"
                    >
                        <span class="mb-3 block text-[2.2rem]">{{ feature.icon }}</span>
                        <h3 class="m-0 mb-2 text-[1.05rem] font-bold text-foreground">{{ feature.title }}</h3>
                        <p class="m-0 text-[0.9rem] leading-[1.65] text-muted-foreground">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── QUOTE / ABOUT ── -->
        <section id="about" class="relative z-[1] px-6 py-24">
            <div class="mx-auto max-w-[1200px]">
                <div
                    class="relative mx-auto max-w-[720px] overflow-hidden rounded-[28px] border border-primary/20 p-12 text-center backdrop-blur-xl"
                    style="background: linear-gradient(135deg, hsl(162 72% 27% / 0.08), hsl(176 60% 38% / 0.06))"
                >
                    <!-- Inner glow -->
                    <div
                        class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse at top center, hsl(162 72% 27% / 0.1), transparent 65%)"
                    />

                    <div class="relative -mb-6 text-[5rem] leading-none text-primary/25" style="font-family: 'Amiri', serif">❝</div>
                    <blockquote
                        class="relative m-0 mb-3 text-[clamp(1.3rem,2.5vw,1.7rem)] leading-[1.6] font-bold text-foreground"
                        style="font-family: 'Amiri', serif"
                    >
                        "Menuntut ilmu adalah kewajiban setiap Muslim."
                    </blockquote>
                    <p class="relative m-0 mb-5 text-sm font-semibold text-primary">— HR. Ibn Majah</p>
                    <p class="relative m-0 text-[0.95rem] leading-[1.7] text-muted-foreground">
                        Gen Space hadir untuk membantu komunitas Anda mencatat dan merayakan perjalanan belajar bersama. Karena setiap langkah menuju
                        ilmu adalah ibadah. 🌟
                    </p>
                </div>
            </div>
        </section>

        <!-- ── CTA ── -->
        <section class="relative z-[1] px-6 py-20">
            <div class="mx-auto max-w-[1200px]">
                <div
                    class="relative mx-auto max-w-[640px] overflow-hidden rounded-[32px] px-10 py-14 text-center"
                    style="background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%)); box-shadow: 0 24px 64px hsl(162 72% 27% / 0.35)"
                >
                    <!-- Decorative glow -->
                    <div
                        class="pointer-events-none absolute -top-20 -right-20 h-[300px] w-[300px] rounded-full"
                        style="background: radial-gradient(circle, white 0%, transparent 65%); opacity: 0.08"
                    />

                    <div class="rocket-bounce relative mb-4 text-[2.5rem]">🚀</div>
                    <h2 class="relative m-0 mb-3 text-[2.2rem] font-extrabold tracking-tight text-white">Siap Memulai?</h2>
                    <p class="relative m-0 mb-8 text-[1.05rem] leading-[1.7]" style="color: hsl(162 60% 88%)">
                        Masuk ke panel admin dan mulai kelola Generus Anda sekarang juga.
                    </p>

                    <!-- Button group -->
                    <div class="relative flex flex-col items-center gap-3.5">
                        <!-- Admin login -->
                        <Link
                            :href="route('login')"
                            id="cta-login-btn"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-9 py-3.5 text-[1.05rem] font-semibold text-primary transition-all duration-200 hover:-translate-y-0.5"
                            style="box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2)"
                        >
                            <span>🔑</span>
                            <span>Login sebagai Admin</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path
                                    fill-rule="evenodd"
                                    d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </Link>

                        <!-- User login - coming soon -->
                        <div
                            class="inline-flex w-full cursor-not-allowed justify-center"
                            title="Segera hadir — fitur login anggota sedang dalam pengembangan 🚧"
                        >
                            <button
                                id="cta-user-btn"
                                disabled
                                class="pointer-events-none inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-full border-2 px-9 py-3.5 text-[1.05rem] font-medium opacity-55 select-none"
                                style="
                                    border-color: hsl(162 60% 88% / 0.35);
                                    background: hsl(162 40% 97% / 0.08);
                                    color: hsl(162 60% 88%);
                                    filter: grayscale(0.3);
                                "
                            >
                                <span>👤</span>
                                <span>Login sebagai Anggota</span>
                                <span
                                    class="shrink-0 rounded-full px-2 py-0.5 text-[0.65rem] leading-snug font-bold tracking-wider uppercase"
                                    style="background: hsl(162 60% 88% / 0.15); border: 1px solid hsl(162 60% 88% / 0.35); color: hsl(162 60% 88%)"
                                >
                                    Coming Soon
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── FOOTER ── -->
        <footer class="relative z-[1] border-t border-border bg-card/60 px-6 py-10">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <div
                            class="flex h-[30px] w-[30px] shrink-0 items-center justify-center rounded-[8px] p-[5px] text-white"
                            style="background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%))"
                        >
                            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="20,2 23,14 35,14 25,22 28,35 20,28 12,35 15,22 5,14 17,14" fill="currentColor" opacity="0.9" />
                                <circle cx="20" cy="20" r="5" fill="white" opacity="0.7" />
                            </svg>
                        </div>
                        <span class="gs-gradient-text text-lg font-bold tracking-tight">Gen Space</span>
                    </div>
                    <p class="m-0 text-xs text-muted-foreground">Sistem Manajemen Generus Digital</p>
                </div>

                <p class="m-0 text-xs text-muted-foreground">© {{ new Date().getFullYear() }} Gen Space. Dibuat dengan ❤️ untuk komunitas Islam.</p>
            </div>
        </footer>
    </div>
</template>

<style scoped>
/* Page-level font override */
.gs-page {
    font-family: 'Outfit', 'Instrument Sans', system-ui, sans-serif;
}

/* ── Gradient text (can't be done with Tailwind alone) ── */
.gs-gradient-text {
    background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 75% 58%));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ── Primary CTA button gradient + hover ── */
.gs-btn-primary {
    background: linear-gradient(135deg, hsl(162 72% 27%), hsl(176 60% 38%));
    box-shadow:
        0 4px 20px hsl(162 72% 27% / 0.35),
        0 1px 3px hsl(162 72% 27% / 0.2);
}
.gs-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow:
        0 8px 28px hsl(162 72% 27% / 0.45),
        0 2px 6px hsl(162 72% 27% / 0.3);
    filter: brightness(1.05);
}
.gs-btn-primary:hover .gs-arrow {
    transform: translateX(3px);
}

/* ── Feature card top-border reveal on hover ── */
.gs-feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, hsl(162 72% 27%), hsl(176 60% 38%));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
    border-radius: 20px 20px 0 0;
}
.gs-feature-card:hover::before {
    transform: scaleX(1);
}

/* ── Floating star (Islamic 10-point clip-path + conic gradient) ── */
.float-star {
    background: conic-gradient(
        from 0deg,
        hsl(162 72% 27% / 0.5) 0deg 45deg,
        transparent 45deg 90deg,
        hsl(162 72% 27% / 0.5) 90deg 135deg,
        transparent 135deg 180deg,
        hsl(162 72% 27% / 0.5) 180deg 225deg,
        transparent 225deg 270deg,
        hsl(162 72% 27% / 0.5) 270deg 315deg,
        transparent 315deg 360deg
    );
    clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
    animation: floatStar linear infinite;
}

/* ── Arch shape (border-radius trick for mosque arch silhouette) ── */
.arch-shape {
    border-radius: 50% 50% 10px 10px / 60% 60% 10px 10px;
}

/* ── Keyframe animations ── */
@keyframes floatStar {
    0% {
        transform: translateY(0px) rotate(0deg);
        opacity: 0.15;
    }
    25% {
        opacity: 0.4;
    }
    50% {
        transform: translateY(-24px) rotate(180deg);
        opacity: 0.3;
    }
    75% {
        opacity: 0.4;
    }
    100% {
        transform: translateY(0px) rotate(360deg);
        opacity: 0.15;
    }
}

.arch-float {
    animation: archFloat 6s ease-in-out infinite;
}
@keyframes archFloat {
    0%,
    100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-18px);
    }
}

.card-pulse {
    animation: cardPulse 3s ease-in-out infinite;
}
.card-pulse-alt {
    animation: cardPulse 3s ease-in-out infinite;
    animation-delay: 1.5s;
}
@keyframes cardPulse {
    0%,
    100% {
        transform: scale(1);
        box-shadow: 0 4px 14px hsl(162 72% 27% / 0.12);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 6px 20px hsl(162 72% 27% / 0.2);
    }
}

.rocket-bounce {
    animation: rocketBounce 2s ease-in-out infinite;
}
@keyframes rocketBounce {
    0%,
    100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-8px);
    }
}
</style>
