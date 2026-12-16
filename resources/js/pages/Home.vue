<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ProjectCard from '@/components/ProjectCard.vue';
import { Button } from '@/components/ui/button';
import { contact } from '@/routes';
import { index as projectsIndex } from '@/routes/projects';

defineProps({
    author: String,
    projects: Array,
});
</script>

<template>
    <Head title="Accueil">
        <meta
            head-key="description"
            name="description"
            content="Portfolio de Cedrick Fotso, développeur web en formation à l'IFOSUP de Wavre. Découvrez mes projets réalisés avec Laravel, Vue.js, PHP et JavaScript."
        />
    </Head>

    <!-- Présentation -->
    <section class="space-y-4 py-12 md:py-20">
        <p class="font-medium text-brand">Développeur web</p>

        <h1 class="font-display text-4xl font-bold md:text-6xl">
            Bonjour, je suis {{ author }}
        </h1>

        <p class="max-w-prose text-lg text-muted-foreground">
            Je développe des sites web et des applications avec Laravel, Vue.js
            et JavaScript. Découvrez mes projets et mon parcours.
        </p>
    </section>

    <!-- Projets récents -->
    <section class="space-y-6">
        <h2 class="font-display text-2xl font-bold">Projets récents</h2>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <ProjectCard
                v-for="project in projects"
                :key="project.slug"
                :project="project"
            />
        </div>

        <Link :href="projectsIndex()" class="inline-block text-brand underline">
            Voir tous mes projets
        </Link>
    </section>

    <!-- Contact -->
    <section class="my-16 rounded-lg bg-brand p-8 text-white">
        <h2 class="font-display text-2xl font-bold">
            Un projet ou une collaboration en tête ?
        </h2>

        <p class="mt-2">N'hésitez pas à me contacter pour échanger.</p>

        <Button as-child variant="secondary" class="mt-4">
            <Link :href="contact()"> Me contacter </Link>
        </Button>
    </section>
</template>
