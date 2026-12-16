
<?php

use App\Models\Project;

test('a project page has Open Graph tags in the HTML', function () {
    Project::factory()->create([
        'title' => 'La Table du Terroir',
        'slug' => 'la-table-du-terroir',
        'summary' => 'Site vitrine de restaurant réalisé en HTML et CSS.',
        'cover_path' => 'images/table-du-terroir.jpg',
        'published_at' => now(),
    ]);

    $this->get('/projets/la-table-du-terroir')
        ->assertOk()
        ->assertSee('<meta property="og:title" content="La Table du Terroir">', false)
        ->assertSee(
            '<meta property="og:description" content="Site vitrine de restaurant réalisé en HTML et CSS.">',
            false
        )
        ->assertSee('/storage/images/table-du-terroir.jpg', false);
});
