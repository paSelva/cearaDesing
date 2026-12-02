<?php

use App\Enums\ParticipantType;
use App\Filament\Widgets\AnalyticsBreakdownWidget;
use App\Filament\Widgets\DailyActivityChartWidget;
use App\Filament\Widgets\EntriesStatsWidget;
use App\Filament\Widgets\VisitsStatsWidget;
use App\Models\Category;
use App\Models\User;
use App\Support\Analytics\DashboardMetrics;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

/** Edição com 3 participantes, 1 rascunho, 2 enviadas (1 aprovada) e visitas em dois dias. */
function analyticsSetup(): array
{
    $edition = openEdition(); // "hoje" = 01/10/2026
    $grafico = Category::factory()->for($edition)->create(['code' => '3.1', 'name' => 'Design Gráfico', 'sort' => 1]);
    $produto = Category::factory()->for($edition)->create(['code' => '3.2', 'name' => 'Design de Produto', 'sort' => 2]);

    $sent = entryFor(participant(), $grafico, 'enviada');
    $sent->forceFill(['submitted_at' => '2026-09-30 10:00:00'])->save();
    $approved = entryFor(participant(ParticipantType::Estudante), $grafico, 'aprovada');
    $approved->forceFill(['submitted_at' => '2026-10-01 09:00:00'])->save();
    entryFor(participant(), $produto, 'rascunho');
    User::factory()->admin()->create();

    DB::table('page_views')->insert([
        ['day' => '2026-09-30', 'route' => 'home', 'source' => 'direto', 'views' => 5],
        ['day' => '2026-10-01', 'route' => 'home', 'source' => 'instagram.com', 'views' => 7],
        ['day' => '2026-10-01', 'route' => 'register', 'source' => 'direto', 'views' => 2],
        ['day' => '2026-08-01', 'route' => 'home', 'source' => 'direto', 'views' => 100],
    ]);

    return [$edition, $grafico, $produto];
}

describe('números do painel da organização', function () {
    it('totais de participantes, inscrições e visitas', function () {
        analyticsSetup();
        $metrics = app(DashboardMetrics::class);

        expect($metrics->totals())->toBe(['participants' => 3, 'submitted' => 2, 'drafts' => 1, 'approved' => 1, 'disqualified' => 0])
            ->and($metrics->viewTotals())->toBe(['today' => 9, 'week' => 14, 'month' => 14]);
    });

    it('série diária no fuso de Fortaleza', function () {
        analyticsSetup();

        $daily = app(DashboardMetrics::class)->daily(2);

        expect($daily)->toBe([
            'labels' => ['30/09', '01/10'],
            'views' => [5, 9],
            'participants' => [0, 3],
            'submitted' => [1, 1],
        ]);
    });

    it('por categoria, por tipo de participante, páginas e origens', function () {
        analyticsSetup();
        $metrics = app(DashboardMetrics::class);

        expect($metrics->entriesByCategory())->toBe([
            ['label' => '3.1 Design Gráfico', 'submitted' => 2, 'drafts' => 0],
            ['label' => '3.2 Design de Produto', 'submitted' => 0, 'drafts' => 1],
        ])
            ->and(collect($metrics->participantsByType())->pluck('total', 'label')->filter()->all())
            ->toBe(['Profissional de design' => 2, 'Estudante' => 1])
            ->and($metrics->topPages())->toBe([['label' => 'Página inicial', 'total' => 12], ['label' => 'Cadastro', 'total' => 2]])
            ->and($metrics->topSources())->toBe([['label' => 'Direto ou sem origem', 'total' => 7], ['label' => 'instagram.com', 'total' => 7]]);
    });

    it('o painel do admin mostra os números e não expõe nomes nem e-mails', function () {
        analyticsSetup();
        $participant = User::query()->where('role', 'participante')->first();
        $this->actingAs(User::query()->where('role', 'admin')->first());

        $this->get('/admin')->assertOk();
        Livewire::test(EntriesStatsWidget::class)->assertSee('Participantes cadastrados')->assertSee('Rascunhos');
        Livewire::test(VisitsStatsWidget::class)->assertSee('Últimos 30 dias');
        Livewire::test(DailyActivityChartWidget::class)->assertOk();
        Livewire::test(AnalyticsBreakdownWidget::class)
            ->assertSee('3.1 Design Gráfico')
            ->assertSee('Estudante')
            ->assertSee('instagram.com')
            ->assertDontSee($participant->email)
            ->assertDontSee($participant->name);
    });

    it('só o admin vê os widgets; o jurado não entra no /admin', function () {
        analyticsSetup();

        $this->actingAs(User::factory()->jurado()->create());
        expect(EntriesStatsWidget::canView())->toBeFalse()
            ->and(AnalyticsBreakdownWidget::canView())->toBeFalse();
        $this->get('/admin')->assertForbidden();
    });
});
