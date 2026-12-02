<?php

declare(strict_types=1);

namespace App\Support\Analytics;

use Illuminate\Support\Facades\DB;

/** Totais de visitas por dia, página e origem (tabela page_views). */
final class PageViews
{
    public const DIRECT = 'direto';

    /** Páginas contadas, com o nome mostrado no painel. */
    public const ROUTES = [
        'home' => 'Página inicial',
        'gallery.index' => 'Galeria',
        'gallery.show' => 'Galeria: projeto',
        'results.index' => 'Premiados',
        'login' => 'Entrar',
        'register' => 'Cadastro',
    ];

    public function record(string $route, string $source): void
    {
        DB::table('page_views')->upsert(
            [['day' => now()->toDateString(), 'route' => $route, 'source' => $source, 'views' => 1]],
            ['day', 'route', 'source'],
            ['views' => DB::raw('views + 1')],
        );
    }
}
