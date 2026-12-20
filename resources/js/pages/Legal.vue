<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Mentions légales">
        <meta
            head-key="description"
            name="description"
            content="Informations légales, hébergement et données personnelles du portfolio de Cedrick Fotso."
        />
    </Head>

    <article class="prose max-w-none py-8 dark:prose-invert">
        <h1 class="font-display">Mentions légales</h1>

        <h2>Éditeur du site</h2>

        <p>
            Ce portfolio est édité par Cedrick Fotso, étudiant en BES
            Webdeveloper à l'IFOSUP de Wavre.
        </p>

        <p>
            Vous pouvez me contacter à l'aide du formulaire disponible sur la
            page Contact.
        </p>

        <h2>Hébergement</h2>

        <p>
            Ce site est actuellement en développement local. Les informations
            relatives à son hébergeur seront complétées avant sa mise en ligne.
        </p>

        <h2>Données personnelles</h2>

        <p>
            Le formulaire de contact collecte votre nom, votre adresse e-mail et
            votre message afin de permettre le traitement de votre demande et de
            vous répondre.
        </p>

        <p>
            Ces informations sont enregistrées dans la base de données du site.
            Vous pouvez demander leur suppression en utilisant le formulaire de
            contact.
        </p>

        <h2>Cookies</h2>

        <p>
            Le site utilise des cookies techniques nécessaires à son
            fonctionnement, notamment pour la gestion des sessions et la
            protection des formulaires.
        </p>
    </article>
</template>
