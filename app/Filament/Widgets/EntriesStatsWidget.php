<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Support\Analytics\DashboardMetrics;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EntriesStatsWidget extends StatsOverviewWidget
{
    use AdminOnly;

    protected static ?int $sort = 1;

    protected ?string $heading = 'Inscrições';

    protected function getStats(): array
    {
        $totals = app(DashboardMetrics::class)->totals();

        return [
            Stat::make('Participantes cadastrados', $totals['participants']),
            Stat::make('Inscrições enviadas', $totals['submitted'])
                ->description("{$totals['approved']} aprovada(s) na triagem, {$totals['disqualified']} desclassificada(s)"),
            Stat::make('Rascunhos', $totals['drafts'])->description('Começadas e ainda não enviadas'),
        ];
    }
}
