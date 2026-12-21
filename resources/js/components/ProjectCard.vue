<script setup>
import { Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { show } from '@/routes/projects';

defineProps({
    project: Object,
});
</script>

<template>
    <article
        class="group overflow-hidden rounded-xl border border-border bg-card transition-all duration-300 hover:-translate-y-1 hover:border-brand/50 hover:shadow-xl hover:shadow-black/20"
    >
        <div class="overflow-hidden">
            <img
                v-if="project.cover_url"
                :src="project.cover_url"
                :alt="`Capture d'écran du projet ${project.title}`"
                width="1200"
                height="675"
                loading="lazy"
                class="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
        </div>

        <div class="space-y-3 p-5">
            <h2 class="font-display text-lg font-semibold">
                <Link
                    :href="show(project)"
                    class="inline-block rounded-md bg-blue-700 px-4 py-2 text-white transition-colors duration-200 hover:bg-blue-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400"
                >
                    {{ project.title }}
                </Link>
            </h2>

            <p class="text-sm leading-relaxed text-muted-foreground">
                {{ project.summary }}
            </p>

            <ul v-if="project.tags?.length" class="flex flex-wrap gap-2">
                <li v-for="tag in project.tags" :key="tag">
                    <Badge variant="secondary">{{ tag }}</Badge>
                </li>
            </ul>
        </div>
    </article>
</template>
