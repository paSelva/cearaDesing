<?php

use App\Models\Category;
use App\Models\Criterion;
use Database\Seeders\EditionSeeder;
use Illuminate\Database\Migrations\Migration;

function ambientesMigration(): Migration
{
    return require database_path('migrations/2026_12_02_000001_add_ambientes_expografia_category.php');
}

it('em produção (catálogo antigo), cria a 3.9 Ambientes antes da especial, que vira 3.10', function () {
    $this->seed(EditionSeeder::class);
    ambientesMigration()->down(); // volta ao catálogo publicado antes de 02/12/2026
    $export = Category::query()->where('slug', 'produto-potencial-exportacao')->firstOrFail();
    expect([$export->code, $export->sort, Category::query()->count()])->toBe(['3.9', 9, 9]);
    $entry = entryFor(participant(), $export, 'enviada');

    ambientesMigration()->up();
    ambientesMigration()->up(); // segunda vez não duplica

    expect(Category::query()->orderBy('sort')->pluck('code')->all())
        ->toBe(['3.1', '3.2', '3.3', '3.4', '3.5', '3.6', '3.7', '3.8', '3.9', '3.10'])
        ->and(Category::query()->where('code', '3.9')->value('name'))->toBe('Design de Ambientes e Expografia')
        ->and(Criterion::query()->count())->toBe(40)
        ->and($entry->fresh()->category->code)->toBe('3.10');
});

it('não remove a 3.9 se ela já tiver inscrições', function () {
    $this->seed(EditionSeeder::class);
    entryFor(participant(), Category::query()->where('code', '3.9')->firstOrFail(), 'rascunho');

    expect(fn () => ambientesMigration()->down())->toThrow(RuntimeException::class);
});

it('a capa lista a nova categoria antes da especial e mantém os critérios da especial', function () {
    $this->seed(EditionSeeder::class);
    $this->travelTo(now()->setDate(2026, 12, 2));

    $this->get('/')->assertOk()
        ->assertSeeInOrder(['3.8', 'Organizações e Instituições', '3.9', 'Design de Ambientes e Expografia', '3.10', 'Produto com Potencial de Exportação'])
        ->assertSee('design e diferenciação, qualidade do produto, potencial de mercado e potencial de internacionalização');
});
