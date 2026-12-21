<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="À propos">
        <meta
            head-key="description"
            name="description"
            content="Découvrez le parcours, les compétences techniques et les projets de Cedrick Fotso, étudiant en BES Webdeveloper à l'IFOSUP de Wavre."
        />
    </Head>

    <article class="space-y-12 py-8 md:py-12">
        <!-- PRÉSENTATION ET PHOTO -->
        <section class="grid items-center gap-8 md:grid-cols-2">
            <div class="space-y-4">
                <p class="font-medium text-brand">À propos de moi</p>

                <h1 class="font-display text-3xl font-bold md:text-5xl">
                    Cedrick Fotso
                </h1>

                <p class="leading-7 text-muted-foreground">
                    Je suis étudiant en BES Webdeveloper à l'IFOSUP de Wavre, en
                    Belgique.
                </p>

                <p class="leading-7 text-muted-foreground">
                    Passionné par l'informatique et le développement web, je
                    conçois des sites internet et des applications web en
                    utilisant des technologies frontend et backend.
                </p>

                <p class="leading-7 text-muted-foreground">
                    Mon parcours me permet de développer des compétences en
                    programmation, conception d'applications, gestion de bases
                    de données et résolution de problèmes techniques.
                </p>
            </div>

            <div class="flex justify-center md:justify-end">
                <img
                    src="/storage/images/cedrick-photo.webp"
                    alt="Cedrick Fotso travaillant devant son ordinateur"
                    loading="lazy"
                    class="w-full max-w-sm rounded-2xl border border-blue-400/30 object-cover shadow-xl"
                />
            </div>
        </section>

        <!-- TECHNOLOGIES ET OUTILS -->
        <section class="space-y-6 border-t border-border pt-10">
            <h2 class="font-display text-2xl font-bold text-brand">
                Mes technologies et outils
            </h2>

            <div class="grid gap-5 md:grid-cols-2">
                <!-- FRONTEND -->
                <section class="rounded-xl border border-border bg-card p-6">
                    <h3 class="mb-4 font-display text-xl font-semibold">
                        Développement frontend
                    </h3>

                    <ul class="space-y-2 text-muted-foreground">
                        <li>HTML5 et CSS3</li>
                        <li>JavaScript</li>
                        <li>Vue.js</li>
                        <li>Tailwind CSS</li>
                        <li>Responsive Design</li>
                    </ul>
                </section>

                <!-- BACKEND -->
                <section class="rounded-xl border border-border bg-card p-6">
                    <h3 class="mb-4 font-display text-xl font-semibold">
                        Développement backend
                    </h3>

                    <ul class="space-y-2 text-muted-foreground">
                        <li>PHP</li>
                        <li>Laravel</li>
                        <li>Inertia.js</li>
                        <li>Blade</li>
                        <li>
                            Création et utilisation de routes et contrôleurs
                        </li>
                        <li>Authentification et gestion des autorisations</li>
                    </ul>
                </section>

                <!-- BASES DE DONNÉES -->
                <section class="rounded-xl border border-border bg-card p-6">
                    <h3 class="mb-4 font-display text-xl font-semibold">
                        Bases de données
                    </h3>

                    <ul class="space-y-2 text-muted-foreground">
                        <li>MySQL et SQLite</li>
                        <li>Modélisation des données et relations</li>
                        <li>Migrations, seeders et factories Laravel</li>
                        <li>Eloquent ORM</li>
                    </ul>
                </section>

                <!-- OUTILS -->
                <section class="rounded-xl border border-border bg-card p-6">
                    <h3 class="mb-4 font-display text-xl font-semibold">
                        Outils et qualité du code
                    </h3>

                    <ul class="space-y-2 text-muted-foreground">
                        <li>Git et GitHub</li>
                        <li>Visual Studio Code</li>
                        <li>Laravel Pint</li>
                        <li>Tests automatisés avec Pest</li>
                        <li>Vite et npm</li>
                        <li>WordPress</li>
                        <li>UI/UX avec Affinity</li>
                    </ul>
                </section>
            </div>
        </section>

        <!-- DOMAINES DE COMPÉTENCES -->
        <section class="space-y-6 border-t border-border pt-10">
            <h2 class="font-display text-2xl font-bold text-brand">
                Mes domaines de compétences
            </h2>

            <ul class="grid gap-3 md:grid-cols-2">
                <li
                    v-for="competence in [
                        'Création de sites web et d\'applications dynamiques',
                        'Développement frontend et backend',
                        'Applications CRUD et gestion de données',
                        'Analyse des besoins et rédaction de cahiers des charges',
                        'Modélisation UML et conception de bases de données',
                        'Authentification et gestion des rôles',
                        'Conception d\'interfaces responsive',
                        'Tests fonctionnels et correction des erreurs',
                        'Utilisation de Git pour le suivi des versions',
                        'Déploiement et amélioration continue d\'applications web',
                    ]"
                    :key="competence"
                    class="flex items-start gap-3 rounded-lg border border-border bg-card p-4"
                >
                    <span class="font-bold text-brand" aria-hidden="true">
                        ✓
                    </span>
                    <span class="text-sm leading-6">
                        {{ competence }}
                    </span>
                </li>
            </ul>
        </section>

        <!-- MA DÉMARCHE -->
        <section class="space-y-5 border-t border-border pt-10">
            <h2 class="font-display text-2xl font-bold text-brand">
                Ma démarche
            </h2>

            <div class="space-y-4 rounded-xl border border-border bg-card p-6">
                <p class="leading-7 text-muted-foreground">
                    J'accorde une importance particulière à la qualité du code,
                    à la clarté des interfaces, à la sécurité et à la
                    maintenabilité des applications.
                </p>

                <p class="leading-7 text-muted-foreground">
                    Je privilégie une approche progressive : comprendre les
                    besoins, concevoir une solution, la développer, la tester et
                    l'améliorer.
                </p>
            </div>
        </section>

        <!-- MON OBJECTIF PROFESSIONNEL -->
        <section class="space-y-5 border-t border-border pt-10">
            <h2 class="font-display text-2xl font-bold text-brand">
                Mon objectif professionnel
            </h2>

            <div class="space-y-4 rounded-xl border border-border bg-card p-6">
                <p class="leading-7 text-muted-foreground">
                    Je souhaite continuer à développer mes compétences,
                    collaborer sur des projets concrets et évoluer dans le
                    domaine du développement web.
                </p>

                <p class="leading-7 text-muted-foreground">
                    À plus long terme, je souhaite concevoir et mettre en
                    production mes propres applications web, utiles et
                    accessibles à différents publics.
                </p>
            </div>
        </section>
    </article>
</template>
