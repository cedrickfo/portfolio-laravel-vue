<script setup>
import ProjectController from '@/actions/App/Http/Controllers/Admin/ProjectController';

import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

import { Form, Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { create, edit, index } from '@/routes/admin/projects';
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Projets', href: index() }],
    },
});

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="Projets" />

    <div class="space-y-4 p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Projets</h1>
            <Button as-child>
                <Link :href="create()">Nouveau projet</Link>
            </Button>
        </div>

        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead>Titre</TableHead>
                    <TableHead>Adresse</TableHead>
                    <TableHead>Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="project in projects" :key="project.id">
                    <TableCell class="font-medium">
                        {{ project.title }}
                    </TableCell>

                    <TableCell> /projets/{{ project.slug }} </TableCell>

                    <TableCell>
                        <div class="flex items-center gap-2">
                            <Button as-child variant="outline" size="sm">
                                <Link :href="edit(project)">Modifier</Link>
                            </Button>

                            <Dialog>
                                <DialogTrigger as-child>
                                    <Button variant="destructive" size="sm">
                                        Supprimer
                                    </Button>
                                </DialogTrigger>

                                <DialogContent>
                                    <DialogHeader>
                                        <DialogTitle>
                                            Supprimer « {{ project.title }} » ?
                                        </DialogTitle>

                                        <DialogDescription>
                                            Cette action est irréversible. Le
                                            projet sera définitivement supprimé.
                                        </DialogDescription>
                                    </DialogHeader>

                                    <Form
                                        v-bind="
                                            ProjectController.destroy.form(
                                                project,
                                            )
                                        "
                                        v-slot="{ processing }"
                                    >
                                        <DialogFooter>
                                            <DialogClose as-child>
                                                <Button
                                                    variant="outline"
                                                    type="button"
                                                >
                                                    Annuler
                                                </Button>
                                            </DialogClose>

                                            <Button
                                                type="submit"
                                                variant="destructive"
                                                :disabled="processing"
                                            >
                                                Supprimer
                                            </Button>
                                        </DialogFooter>
                                    </Form>
                                </DialogContent>
                            </Dialog>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
