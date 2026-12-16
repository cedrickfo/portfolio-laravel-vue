<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { show } from '@/routes/projects';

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
    <h1>Mes projets</h1>

    <ul>
        <li v-for="project in projects" :key="project.slug">
            <img
                v-if="project.cover_url"
                :src="project.cover_url"
                alt=""
                width="300"
            />
            <h2>{{ project.title }}</h2>
            <p>{{ project.summary }}</p>
            <Link :href="show(project)">Voir le projet</Link>
        </li>
    </ul>
</template>
