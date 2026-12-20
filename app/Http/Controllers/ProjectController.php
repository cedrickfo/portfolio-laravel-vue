<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    // Afficher la liste des projets publiés
    public function index(): Response
    {
        $projects = Project::published()
            ->with('tags')
            ->orderBy('position')
            ->get()
            ->map(fn (Project $project) => [
                'title' => $project->title,
                'slug' => $project->slug,
                'summary' => $project->summary,
                'cover_url' => $project->cover_url,
                'tags' => $project->tags->pluck('name'),
            ]);

        return Inertia::render('projects/Index', [
            'projects' => $projects,
        ]);
    }

    // Afficher la fiche d'un projet publié
    public function show(Project $project): Response
    {
        // Empêcher l'accès aux projets non publiés
        abort_if($project->published_at === null, 404);

        // Charger les tags associés au projet
        $project->load('tags');

        return Inertia::render('projects/Show', [
            'project' => [
                ...$project->only(
                    'title',
                    'slug',
                    'summary',
                    'content',
                    'demo_url',
                    'repo_url'
                ),
                'cover_url' => $project->cover_url,
                'tags' => $project->tags->pluck('name'),
            ],
        ])->withViewData([
            'meta' => [
                'title' => $project->title,
                'description' => $project->summary,
                'image' => $project->cover_url,
            ],
        ]);
    }
}
