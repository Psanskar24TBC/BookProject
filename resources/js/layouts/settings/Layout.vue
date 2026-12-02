<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Settings } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: editProfile(),
    },
    {
        title: 'Security',
        href: editSecurity(),
    },
    {
        title: 'Appearance',
        href: editAppearance(),
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div
            class="relative overflow-hidden rounded-2xl border border-indigo-500/20 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-6 text-white shadow-md"
        >
            <div
                class="pointer-events-none absolute -top-20 -right-20 size-64 rounded-full bg-white/10 blur-3xl"
            />
            <div class="relative flex items-center gap-3.5">
                <div
                    class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/25 backdrop-blur-xs"
                >
                    <Settings class="size-5 text-white" />
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight sm:text-2xl">
                        Account Settings
                    </h1>
                    <p class="mt-0.5 text-sm text-indigo-100/90">
                        Manage your profile details, security credentials, and
                        theme appearance.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">
            <aside class="w-full lg:w-52 shrink-0">
                <nav
                    class="flex flex-col gap-1 rounded-xl border border-border/80 bg-card p-2 shadow-xs"
                    aria-label="Settings"
                >
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        variant="ghost"
                        :class="[
                            'w-full justify-start font-medium',
                            {
                                'bg-accent text-accent-foreground':
                                    isCurrentOrParentUrl(item.href),
                            },
                        ]"
                        as-child
                    >
                        <Link :href="item.href">
                            <component
                                v-if="item.icon"
                                :is="item.icon"
                                class="size-4"
                            />
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="lg:hidden" />

            <Card class="flex-1 border-border/80 shadow-xs md:max-w-2xl">
                <CardContent class="pt-6">
                    <section class="max-w-xl space-y-10">
                        <slot />
                    </section>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
