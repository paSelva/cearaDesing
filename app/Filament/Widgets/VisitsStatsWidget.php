<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Support\Analytics\DashboardMetrics;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisitsStatsWidget extends StatsOverviewWidget
{
    use AdminOnly;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Visitas ao site';

    protected ?string $description = 'Páginas vistas no site público, sem contar robôs nem acessos da organização e dos jurados.';

    protected function getStats(): array
    {
        $views = app(DashboardMetrics::class)->viewTotals();

        return [
            Stat::make('Hoje', $views['today']),
            Stat::make('Últimos 7 dias', $views['week']),
            Stat::make('Últimos 30 dias', $views['month']),
        ];
    }
}
