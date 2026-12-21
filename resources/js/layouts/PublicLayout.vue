<script setup>
import { Link } from '@inertiajs/vue3';
import { Toaster } from '@/components/ui/sonner';

import { about, contact, home, legal } from '@/routes';
import { index as projectsIndex } from '@/routes/projects';
</script>

<template>
    <div class="portfolio-public min-h-screen bg-background text-foreground">
        <div class="mx-auto flex min-h-screen max-w-6xl flex-col px-5 md:px-8">
            <header
                class="flex flex-col gap-4 border-b border-border py-6 sm:flex-row sm:items-center sm:justify-between"
            >
                <Link
                    :href="home()"
                    class="font-display text-xl font-bold tracking-tight"
                >
                    Cedrick <span class="text-brand">Fotso.</span>
                </Link>

                <nav class="flex flex-wrap gap-6 text-sm font-medium">
                    <Link
                        :href="projectsIndex()"
                        class="transition-colors hover:text-brand"
                    >
                        Projets
                    </Link>

                    <Link
                        :href="about()"
                        class="transition-colors hover:text-brand"
                    >
                        À propos
                    </Link>

                    <Link
                        :href="contact()"
                        class="transition-colors hover:text-brand"
                    >
                        Contact
                    </Link>
                    <a
                        href="/cv/cedrick-fotso.pdf"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-lg border border-brand px-4 py-2 font-medium text-brand transition-colors hover:bg-brand hover:text-slate-950"
                    >
                        Mon CV
                    </a>
                </nav>
            </header>

            <main class="flex-1">
                <slot />
            </main>

            <footer
                class="flex flex-col gap-3 border-t border-border py-8 text-sm text-muted-foreground sm:flex-row sm:justify-between"
            >
                <p>© Cedrick Fotso</p>

                <Link
                    :href="legal()"
                    class="transition-colors hover:text-brand"
                >
                    Mentions légales
                </Link>
            </footer>
        </div>

        <Toaster />
    </div>
</template>
