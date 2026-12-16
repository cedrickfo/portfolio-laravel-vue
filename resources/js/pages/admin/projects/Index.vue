<script setup>
import ProjectController from '@/actions/App/Http/Controllers/Admin/ProjectController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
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
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { create, edit, index } from '@/routes/admin/projects';
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp } from '@lucide/vue';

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
                    <TableHead>Ordre</TableHead>
                    <TableHead>Titre</TableHead>
                    <TableHead>État</TableHead>
                    <TableHead>Adresse</TableHead>
                    <TableHead>Actions</TableHead>
                </TableRow>
            </TableHeader>

            <TableBody>
                <TableRow
                    v-for="(project, position) in projects"
                    :key="project.id"
                >
                    <!-- Monter et descendre -->
                    <TableCell>
                        <div class="flex items-center gap-1">
                            <Form
                                v-bind="ProjectController.moveUp.form(project)"
                            >
                                <Button
                                    type="submit"
                                    variant="ghost"
                                    size="icon-sm"
                                    aria-label="Monter"
                                    :disabled="position === 0"
                                >
                                    <ArrowUp />
                                </Button>
                            </Form>

                            <Form
                                v-bind="
                                    ProjectController.moveDown.form(project)
                                "
                            >
                                <Button
                                    type="submit"
                                    variant="ghost"
                                    size="icon-sm"
                                    aria-label="Descendre"
                                    :disabled="position === projects.length - 1"
                                >
                                    <ArrowDown />
                                </Button>
                            </Form>
                        </div>
                    </TableCell>

                    <!-- Titre -->
                    <TableCell class="font-medium">
                        {{ project.title }}
                    </TableCell>

                    <!-- État -->
                    <TableCell>
                        <Badge v-if="project.published_at"> Publié </Badge>
                        <Badge v-else variant="secondary"> Brouillon </Badge>
                    </TableCell>

                    <!-- Adresse -->
                    <TableCell> /projets/{{ project.slug }} </TableCell>

                    <!-- Actions -->
                    <TableCell>
                        <div class="flex items-center gap-2">
                            <!-- Publier ou dépublier -->
                            <Form
                                v-bind="
                                    ProjectController.togglePublished.form(
                                        project,
                                    )
                                "
                                v-slot="{ processing }"
                                class="inline"
                            >
                                <Button
                                    type="submit"
                                    variant="outline"
                                    size="sm"
                                    :disabled="processing"
                                >
                                    {{
                                        project.published_at
                                            ? 'Dépublier'
                                            : 'Publier'
                                    }}
                                </Button>
                            </Form>

                            <!-- Modifier -->
                            <Button as-child variant="outline" size="sm">
                                <Link :href="edit(project)"> Modifier </Link>
                            </Button>

                            <!-- Supprimer avec confirmation -->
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
