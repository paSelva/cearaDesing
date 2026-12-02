<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\AdminOnly;
use App\Support\Analytics\DashboardMetrics;
use Filament\Widgets\ChartWidget;

class DailyActivityChartWidget extends ChartWidget
{
    use AdminOnly;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Por dia';

    protected ?string $maxHeight = '320px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Últimos 7 dias', '30' => 'Últimos 30 dias', '90' => 'Últimos 90 dias'];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true, 'position' => 'left', 'ticks' => ['precision' => 0]],
                'y1' => ['beginAtZero' => true, 'position' => 'right', 'ticks' => ['precision' => 0], 'grid' => ['drawOnChartArea' => false]],
            ],
        ];
    }

    protected function getData(): array
    {
        $days = in_array($this->filter, ['7', '30', '90'], true) ? (int) $this->filter : 30;
        $daily = app(DashboardMetrics::class)->daily($days);

        // Visitas na escala da esquerda; cadastros e inscrições (bem menores) na da direita.
        $line = fn (string $label, array $data, string $color, string $axis): array => [
            'label' => $label,
            'data' => $data,
            'borderColor' => $color,
            'backgroundColor' => $color,
            'tension' => 0.25,
            'yAxisID' => $axis,
        ];

        return [
            'labels' => $daily['labels'],
            'datasets' => [
                $line('Páginas vistas', $daily['views'], '#ee7d00', 'y'),
                $line('Novos participantes', $daily['participants'], '#2563eb', 'y1'),
                $line('Inscrições enviadas', $daily['submitted'], '#16a34a', 'y1'),
            ],
        ];
    }
}
