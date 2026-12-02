<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Support\Analytics\DashboardMetrics;
use Filament\Widgets\Widget;

class AnalyticsBreakdownWidget extends Widget
{
    use AdminOnly;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.analytics-breakdown';

    protected function getViewData(): array
    {
        $metrics = app(DashboardMetrics::class);

        return [
            'tables' => [
                ['Inscrições por categoria', ['Categoria', 'Enviadas', 'Rascunhos'], array_map(
                    fn (array $row): array => [$row['label'], $row['submitted'], $row['drafts']],
                    $metrics->entriesByCategory(),
                )],
                ['Participantes por tipo', ['Tipo', 'Participantes'], array_map(
                    fn (array $row): array => [$row['label'], $row['total']],
                    $metrics->participantsByType(),
                )],
                ['Páginas mais vistas (30 dias)', ['Página', 'Vistas'], array_map(
                    fn (array $row): array => [$row['label'], $row['total']],
                    $metrics->topPages(),
                )],
                ['De onde vêm as visitas (30 dias)', ['Origem', 'Vistas'], array_map(
                    fn (array $row): array => [$row['label'], $row['total']],
                    $metrics->topSources(),
                )],
            ],
        ];
    }
}
