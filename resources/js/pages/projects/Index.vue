<script setup>
import { Head } from '@inertiajs/vue3';
import ProjectCard from '@/components/ProjectCard.vue';

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="Projets">
        <meta
            head-key="description"
            name="description"
            content="Découvrez les projets web de Cedrick Fotso, réalisés avec HTML, CSS, JavaScript, PHP, Laravel et Vue.js."
        />
    </Head>

    <section class="space-y-10 py-10 md:py-16">
        <!-- Introduction -->
        <header class="space-y-4">
            <p class="font-medium tracking-wider text-brand uppercase">
                Portfolio / Réalisations
            </p>

            <h1 class="font-display text-4xl font-bold md:text-5xl">
                Mes projets
            </h1>

            <p class="max-w-2xl text-lg leading-relaxed text-muted-foreground">
                Découvrez mes réalisations en développement web, des sites
                vitrines aux applications dynamiques.
            </p>
        </header>

        <!-- Liste des projets -->
        <div class="grid gap-8 md:grid-cols-2">
            <ProjectCard
                v-for="project in projects"
                :key="project.slug"
                :project="project"
            />
        </div>

        <!-- Message si aucun projet publié -->
        <p
            v-if="!projects.length"
            class="rounded-xl border border-border bg-card p-8 text-center text-muted-foreground"
        >
            Aucun projet publié pour le moment.
        </p>
    </section>
</template>
