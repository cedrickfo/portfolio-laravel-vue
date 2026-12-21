<script setup>
import { Head } from '@inertiajs/vue3';
defineProps({
    project: Object,
});
</script>

<template>
    <Head :title="project.title">
        <meta
            head-key="description"
            name="description"
            :content="project.summary"
        />
    </Head>
    <article>
        <h1>{{ project.title }}</h1>
        <p>{{ project.summary }}</p>

        <img
            v-if="project.cover_url"
            :src="project.cover_url"
            alt=""
            width="1200"
            height="675"
            class="aspect-video w-full rounded-lg object-cover"
        />

        <ul class="my-6 flex flex-wrap gap-2">
            <li
                v-for="tag in project.tags"
                :key="tag"
                class="rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700"
            >
                {{ tag }}
            </li>
        </ul>

        <div
            class="prose max-w-none dark:prose-invert prose-a:text-brand"
            v-html="project.content"
        ></div>

        <div class="mt-8 flex flex-wrap gap-4">
            <a
                v-if="project.demo_url"
                :href="project.demo_url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-3 font-medium text-white transition-colors hover:bg-blue-700"
            >
                Voir le site
            </a>

            <a
                v-if="project.repo_url"
                :href="project.repo_url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center rounded-lg border border-blue-600 px-5 py-3 font-medium text-blue-600 transition-colors hover:bg-blue-50"
            >
                Voir sur GitHub
            </a>
        </div>
    </article>
</template>
