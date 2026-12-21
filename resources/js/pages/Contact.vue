<script setup>
import { Form, Head } from '@inertiajs/vue3';
import ContactController from '@/actions/App/Http/Controllers/ContactController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Textarea } from '@/components/ui/textarea';
</script>

<template>
    <Head title="Contact">
        <meta
            head-key="description"
            name="description"
            content="Contactez Cedrick Fotso pour échanger sur un projet web, une collaboration ou une opportunité de stage en développement web."
        />
    </Head>

    <section class="py-8 md:py-12">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <!-- Colonne gauche : formulaire -->
            <div class="space-y-6">
                <h1 class="font-display text-3xl font-bold md:text-4xl">
                    Contact
                </h1>

                <Form
                    v-bind="ContactController.store.form()"
                    :reset-on-success="['name', 'email', 'message']"
                    v-slot="{ errors, processing }"
                    class="space-y-6"
                >
                    <div class="grid gap-2">
                        <Label for="name">Nom</Label>
                        <Input id="name" name="name" autocomplete="name" />
                        <InputError :message="errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Adresse e-mail</Label>
                        <Input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="message">Message</Label>
                        <Textarea id="message" name="message" rows="6" />
                        <InputError :message="errors.message" />
                    </div>

                    <Button type="submit" :disabled="processing">
                        <Spinner v-if="processing" />
                        Envoyer
                    </Button>
                </Form>
            </div>

            <!-- Colonne droite : votre photo -->
            <div class="flex justify-center lg:justify-end">
                <img
                    src="/storage/images/cedrick.webp"
                    alt="Cedrick Fotso travaillant sur son ordinateur portable"
                    width="900"
                    height="771"
                    class="w-full max-w-sm rounded-2xl border border-blue-400/30 object-cover shadow-xl"
                />
            </div>
        </div>
    </section>
</template>
