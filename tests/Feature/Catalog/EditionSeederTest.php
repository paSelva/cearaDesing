<?php

use App\Models\Category;
use App\Models\Criterion;
use App\Models\Edition;
use Database\Seeders\EditionSeeder;

it('semeia uma edição, dez categorias e 40 critérios oficiais', function () {
    $this->seed(EditionSeeder::class);

    expect(Edition::query()->count())->toBe(1)
        ->and(Category::query()->count())->toBe(10)
        ->and(Criterion::query()->count())->toBe(40)
        ->and(Edition::query()->firstOrFail()->results_published_at)->toBeNull()
        ->and(Category::query()->where('is_student_only', true)->pluck('code')->all())->toBe(['3.7']);

    expect(Category::query()->where('code', '3.1')->value('description'))
        ->toContain('Identidades visuais, marcas, embalagens')
        ->toContain('projetos relacionados.');
    expect(Category::query()->orderBy('sort')->pluck('code')->all())
        ->toBe(['3.1', '3.2', '3.3', '3.4', '3.5', '3.6', '3.7', '3.8', '3.9', '3.10']);

    $ambientes = Category::query()->where('code', '3.9')->firstOrFail();
    expect($ambientes->name)->toBe('Design de Ambientes e Expografia')
        ->and($ambientes->description)->toStartWith('Projetos de interiores residenciais')
        ->and($ambientes->criteria->pluck('name')->all())->toBe(['Conceito e criatividade', 'Qualidade do projeto', 'Adequação', 'Relevância'])
        ->and(Category::query()->where('code', '3.10')->firstOrFail()->criteria->pluck('name')->all())
        ->toBe(['Design e diferenciação', 'Qualidade do produto', 'Potencial de mercado', 'Potencial de internacionalização']);
});

it('repete o seed sem duplicar registros nem sobrescrever parâmetros editados', function () {
    $this->seed(EditionSeeder::class);
    $edition = Edition::query()->firstOrFail();
    $edition->update(['name' => 'Nome configurado pela organização', 'band_gold_min' => 55]);

    $this->seed(EditionSeeder::class);

    expect(Edition::query()->count())->toBe(1)
        ->and(Category::query()->count())->toBe(10)
        ->and(Criterion::query()->count())->toBe(40)
        ->and($edition->fresh()->name)->toBe('Nome configurado pela organização')
        ->and($edition->fresh()->band_gold_min)->toBe(55);
});
