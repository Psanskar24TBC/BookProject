<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    DollarSign,
    Layers,
    ShieldCheck,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard } from '@/routes';
import { index as booksIndex } from '@/routes/books';

interface Book {
    id: number;
    title: string;
    author: string;
    isbn: string;
    genre: string;
    published_year: number;
    price: string;
}

interface GenreStat {
    genre: string;
    count: number;
}

interface DashboardStats {
    totalBooks: number;
    totalGenres: number;
    averagePrice: number;
    totalValue: number;
    totalUsers: number;
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    stats: DashboardStats;
    recentBooks: Book[];
    genreBreakdown: GenreStat[];
    canManageBooks: boolean;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);

function genrePercentage(count: number): number {
    if (props.stats.totalBooks === 0) {
        return 0;
    }

    return Math.round((count / props.stats.totalBooks) * 100);
}
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <Head title="Dashboard" />

        <!-- Hero Banner -->
        <div
            class="relative overflow-hidden rounded-2xl border border-indigo-500/20 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-6 text-white shadow-md md:p-8"
        >
            <div
                class="pointer-events-none absolute -top-24 -right-24 size-72 rounded-full bg-white/10 blur-3xl"
            />
            <div
                class="pointer-events-none absolute -bottom-24 left-1/3 size-64 rounded-full bg-violet-400/20 blur-3xl"
            />

            <div
                class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center"
            >
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div
                            class="flex size-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25 backdrop-blur-xs"
                        >
                            <AppLogoIcon class="size-5 text-white" />
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-indigo-50 ring-1 ring-white/20"
                        >
                            <Sparkles class="size-3.5" />
                            BookShelf Library Hub
                        </span>
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-400/20 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-100 ring-1 ring-emerald-300/30"
                        >
                            <ShieldCheck class="size-3.5" />
                            {{ user.role }}
                        </span>
                    </div>

                    <div>
                        <h1
                            class="text-2xl font-bold tracking-tight sm:text-3xl"
                        >
                            Welcome back, {{ user.name }}!
                        </h1>
                        <p
                            class="mt-1.5 max-w-2xl text-sm leading-relaxed text-indigo-100/90 sm:text-base"
                        >
                            {{
                                canManageBooks
                                    ? 'Monitor your library metrics, explore genre distributions, and manage your entire book collection from one unified workspace.'
                                    : 'Explore the curated library catalog, track newly added titles, and browse books across genres.'
                            }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <Button
                        as-child
                        size="lg"
                        class="bg-white font-semibold text-indigo-700 shadow-sm hover:bg-indigo-50"
                    >
                        <Link :href="booksIndex()">
                            <BookOpen class="size-4" />
                            {{
                                canManageBooks
                                    ? 'Manage Books'
                                    : 'Browse Catalog'
                            }}
                            <ArrowRight class="size-4" />
                        </Link>
                    </Button>
                </div>
            </div>
        </div>

        <!-- KPI Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Card class="border-border/80 shadow-xs transition-shadow hover:shadow-sm">
                <CardContent class="flex items-start justify-between pt-6">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-muted-foreground">
                            Total Books
                        </p>
                        <p class="text-3xl font-bold tracking-tight tabular-nums">
                            {{ stats.totalBooks }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Catalog value: ${{ stats.totalValue.toFixed(2) }}
                        </p>
                    </div>
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400"
                    >
                        <BookOpen class="size-5" />
                    </div>
                </CardContent>
            </Card>

            <Card class="border-border/80 shadow-xs transition-shadow hover:shadow-sm">
                <CardContent class="flex items-start justify-between pt-6">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-muted-foreground">
                            Book Genres
                        </p>
                        <p class="text-3xl font-bold tracking-tight tabular-nums">
                            {{ stats.totalGenres }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{
                                genreBreakdown[0]
                                    ? `Top: ${genreBreakdown[0].genre}`
                                    : 'No genres yet'
                            }}
                        </p>
                    </div>
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/10 text-violet-600 dark:bg-violet-500/20 dark:text-violet-400"
                    >
                        <Layers class="size-5" />
                    </div>
                </CardContent>
            </Card>

            <Card class="border-border/80 shadow-xs transition-shadow hover:shadow-sm">
                <CardContent class="flex items-start justify-between pt-6">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-muted-foreground">
                            Average Price
                        </p>
                        <p class="text-3xl font-bold tracking-tight tabular-nums">
                            ${{ stats.averagePrice.toFixed(2) }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Across all listed titles
                        </p>
                    </div>
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400"
                    >
                        <DollarSign class="size-5" />
                    </div>
                </CardContent>
            </Card>

            <Card class="border-border/80 shadow-xs transition-shadow hover:shadow-sm">
                <CardContent class="flex items-start justify-between pt-6">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-muted-foreground">
                            Registered Users
                        </p>
                        <p class="text-3xl font-bold tracking-tight tabular-nums">
                            {{ stats.totalUsers }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Signed in as
                            <span class="font-medium capitalize text-foreground">{{
                                user.role
                            }}</span>
                        </p>
                    </div>
                    <div
                        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400"
                    >
                        <Users class="size-5" />
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Lower Content Grid -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Recent Books Card -->
            <Card class="border-border/80 shadow-xs lg:col-span-2">
                <CardHeader
                    class="flex flex-row items-center justify-between gap-4"
                >
                    <div class="space-y-1">
                        <CardTitle>Recently Added Books</CardTitle>
                        <CardDescription>
                            Latest titles added to the BookShelf database.
                        </CardDescription>
                    </div>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="booksIndex()">
                            View All
                            <ArrowRight class="size-3.5" />
                        </Link>
                    </Button>
                </CardHeader>
                <CardContent>
                    <div
                        class="overflow-x-auto rounded-xl border border-border"
                    >
                        <table class="w-full text-left text-sm">
                            <thead
                                class="border-b border-border bg-muted/50 text-xs font-medium uppercase text-muted-foreground"
                            >
                                <tr>
                                    <th class="px-4 py-3">Title & Author</th>
                                    <th class="px-4 py-3">Genre</th>
                                    <th class="px-4 py-3">Year</th>
                                    <th class="px-4 py-3 text-right">Price</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <tr
                                    v-for="book in recentBooks"
                                    :key="book.id"
                                    class="transition-colors hover:bg-muted/40"
                                >
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-foreground">
                                            {{ book.title }}
                                        </div>
                                        <div
                                            class="text-xs text-muted-foreground"
                                        >
                                            {{ book.author }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <Badge variant="secondary">
                                            {{ book.genre }}
                                        </Badge>
                                    </td>
                                    <td
                                        class="px-4 py-3 tabular-nums text-muted-foreground"
                                    >
                                        {{ book.published_year }}
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right font-semibold tabular-nums"
                                    >
                                        ${{ Number(book.price).toFixed(2) }}
                                    </td>
                                </tr>
                                <tr v-if="recentBooks.length === 0">
                                    <td
                                        colspan="4"
                                        class="px-4 py-8 text-center text-muted-foreground"
                                    >
                                        No books in the catalog yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <!-- Genre Distribution Card -->
            <Card class="border-border/80 shadow-xs">
                <CardHeader>
                    <CardTitle>Catalog by Genre</CardTitle>
                    <CardDescription>
                        Distribution of books across top categories.
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-5">
                    <div
                        v-for="item in genreBreakdown"
                        :key="item.genre"
                        class="space-y-2"
                    >
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-foreground">{{
                                item.genre
                            }}</span>
                            <span class="text-xs text-muted-foreground tabular-nums">
                                {{ item.count }}
                                {{ item.count === 1 ? 'book' : 'books' }} ({{
                                    genrePercentage(item.count)
                                }}%)
                            </span>
                        </div>
                        <div
                            class="h-2 w-full overflow-hidden rounded-full bg-muted"
                        >
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-violet-500 transition-all duration-500"
                                :style="{
                                    width: `${Math.max(genrePercentage(item.count), 6)}%`,
                                }"
                            />
                        </div>
                    </div>

                    <p
                        v-if="genreBreakdown.length === 0"
                        class="py-6 text-center text-sm text-muted-foreground"
                    >
                        Add books to view genre analytics.
                    </p>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
