<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    BookOpen,
    LayoutGrid,
    ShieldCheck,
    Sparkles,
} from '@lucide/vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard, login, register } from '@/routes';
import { index as booksIndex } from '@/routes/books';
</script>

<template>
    <Head title="Welcome" />

    <div
        class="relative flex min-h-screen flex-col bg-background text-foreground"
    >
        <!-- Top Navigation -->
        <header
            class="sticky top-0 z-20 border-b border-border/70 bg-background/80 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6"
            >
                <div class="flex items-center gap-2.5">
                    <div
                        class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-xs"
                    >
                        <AppLogoIcon class="size-5 text-white" />
                    </div>
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-tight"
                            >BookShelf</span
                        >
                        <span class="block text-[11px] text-muted-foreground"
                            >Library Hub</span
                        >
                    </div>
                </div>

                <nav class="flex items-center gap-3">
                    <template v-if="$page.props.auth.user">
                        <Button variant="ghost" as-child>
                            <Link :href="booksIndex()">
                                <BookOpen class="size-4" />
                                Books
                            </Link>
                        </Button>
                        <Button as-child>
                            <Link :href="dashboard()">
                                <LayoutGrid class="size-4" />
                                Dashboard
                            </Link>
                        </Button>
                    </template>
                    <template v-else>
                        <Button variant="ghost" as-child>
                            <Link :href="login()">Log in</Link>
                        </Button>
                        <Button as-child>
                            <Link :href="register()">
                                Get Started
                                <ArrowRight class="size-4" />
                            </Link>
                        </Button>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Main Hero & Feature Cards -->
        <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-10 px-6 py-12 md:py-16">
            <!-- Hero Banner -->
            <section
                class="relative overflow-hidden rounded-3xl border border-indigo-500/20 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-8 text-white shadow-lg md:p-14"
            >
                <div
                    class="pointer-events-none absolute -top-28 -right-28 size-96 rounded-full bg-white/10 blur-3xl"
                />
                <div
                    class="pointer-events-none absolute -bottom-28 left-1/4 size-80 rounded-full bg-violet-400/20 blur-3xl"
                />

                <div class="relative max-w-2xl space-y-6">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3.5 py-1 text-xs font-medium text-indigo-50 ring-1 ring-white/25"
                    >
                        <Sparkles class="size-3.5" />
                        Modern Book Catalog & Library Management
                    </span>

                    <h1
                        class="text-3xl font-bold tracking-tight sm:text-5xl sm:leading-[1.12]"
                    >
                        Organize, discover, and manage every book in one place.
                    </h1>

                    <p
                        class="text-base leading-relaxed text-indigo-100/90 sm:text-lg"
                    >
                        BookShelf gives administrators complete catalog control
                        while giving readers instant access to curated titles,
                        genres, pricing, and live library analytics.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <template v-if="$page.props.auth.user">
                            <Button
                                size="lg"
                                as-child
                                class="bg-white font-semibold text-indigo-700 shadow-sm hover:bg-indigo-50"
                            >
                                <Link :href="dashboard()">
                                    Open Dashboard
                                    <ArrowRight class="size-4" />
                                </Link>
                            </Button>
                            <Button
                                size="lg"
                                variant="outline"
                                as-child
                                class="border-white/30 bg-white/10 text-white hover:bg-white/20 hover:text-white"
                            >
                                <Link :href="booksIndex()">
                                    Browse Books
                                </Link>
                            </Button>
                        </template>
                        <template v-else>
                            <Button
                                size="lg"
                                as-child
                                class="bg-white font-semibold text-indigo-700 shadow-sm hover:bg-indigo-50"
                            >
                                <Link :href="login()">
                                    Sign In to Library
                                    <ArrowRight class="size-4" />
                                </Link>
                            </Button>
                            <Button
                                size="lg"
                                variant="outline"
                                as-child
                                class="border-white/30 bg-white/10 text-white hover:bg-white/20 hover:text-white"
                            >
                                <Link :href="register()">
                                    Create an Account
                                </Link>
                            </Button>
                        </template>
                    </div>
                </div>
            </section>

            <!-- Feature Cards -->
            <section class="grid gap-6 md:grid-cols-3">
                <Card
                    class="border-border/80 shadow-xs transition-shadow hover:shadow-sm"
                >
                    <CardHeader class="space-y-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400"
                        >
                            <BookOpen class="size-5" />
                        </div>
                        <CardTitle>Complete Book Catalog</CardTitle>
                        <CardDescription>
                            Track titles, authors, ISBN numbers, genres,
                            publication years, and pricing backed by MySQL.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="text-xs text-muted-foreground">
                        Instant CRUD workflows with inline validation and dialog
                        modals.
                    </CardContent>
                </Card>

                <Card
                    class="border-border/80 shadow-xs transition-shadow hover:shadow-sm"
                >
                    <CardHeader class="space-y-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-xl bg-violet-500/10 text-violet-600 dark:bg-violet-500/20 dark:text-violet-400"
                        >
                            <ShieldCheck class="size-5" />
                        </div>
                        <CardTitle>Role-Based Access</CardTitle>
                        <CardDescription>
                            Dedicated Admin and User roles ensure safe catalog
                            curation while keeping browsing seamless for
                            readers.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="text-xs text-muted-foreground">
                        Protected by Laravel Policies and clean single-step
                        sign-in.
                    </CardContent>
                </Card>

                <Card
                    class="border-border/80 shadow-xs transition-shadow hover:shadow-sm"
                >
                    <CardHeader class="space-y-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400"
                        >
                            <BarChart3 class="size-5" />
                        </div>
                        <CardTitle>Live Library Insights</CardTitle>
                        <CardDescription>
                            Real-time dashboard metrics for total inventory,
                            average book pricing, recent additions, and genre
                            splits.
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="text-xs text-muted-foreground">
                        Powered by Inertia v3, Vue 3, and Tailwind CSS v4.
                    </CardContent>
                </Card>
            </section>
        </main>

        <footer
            class="border-t border-border/70 py-6 text-center text-xs text-muted-foreground"
        >
            BookShelf Library Hub &bull; Built with Laravel &amp; Vue
        </footer>
    </div>
</template>
