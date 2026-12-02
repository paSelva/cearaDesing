<?php

declare(strict_types=1);

namespace App\Support\Analytics;

use App\Enums\EntryStatus;
use App\Enums\ParticipantType;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Edition;
use App\Models\Entry;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Números do painel da organização. Só contagens: nenhum nome, e-mail ou título sai daqui.
 * Dias no fuso da aplicação (America/Fortaleza).
 */
final class DashboardMetrics
{
    /** Status que contam como inscrição enviada (passou do rascunho). */
    private const SUBMITTED = [EntryStatus::Enviada, EntryStatus::Aprovada, EntryStatus::Desclassificada];

    /** @return array{participants: int, submitted: int, drafts: int, approved: int, disqualified: int} */
    public function totals(): array
    {
        $byStatus = $this->entries()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $count = fn (EntryStatus $status): int => (int) ($byStatus[$status->value] ?? 0);

        return [
            'participants' => User::query()->where('role', Role::Participante->value)->count(),
            'submitted' => array_sum(array_map($count, self::SUBMITTED)),
            'drafts' => $count(EntryStatus::Rascunho),
            'approved' => $count(EntryStatus::Aprovada),
            'disqualified' => $count(EntryStatus::Desclassificada),
        ];
    }

    /** @return array{today: int, week: int, month: int} */
    public function viewTotals(): array
    {
        $since = fn (int $days): int => (int) DB::table('page_views')
            ->whereBetween('day', [$this->today()->subDays($days - 1)->toDateString(), $this->today()->toDateString()])
            ->sum('views');

        return ['today' => $since(1), 'week' => $since(7), 'month' => $since(30)];
    }

    /**
     * Série diária dos últimos $days dias (hoje incluso).
     *
     * @return array{labels: list<string>, views: list<int>, participants: list<int>, submitted: list<int>}
     */
    public function daily(int $days): array
    {
        $start = $this->today()->subDays($days - 1);
        $keys = [];
        for ($day = $start; $day->lessThanOrEqualTo($this->today()); $day = $day->addDay()) {
            $keys[] = $day->toDateString();
        }

        $views = DB::table('page_views')->whereBetween('day', [$start->toDateString(), $this->today()->toDateString()])
            ->selectRaw('day, sum(views) as total')->groupBy('day')->pluck('total', 'day');
        $participants = User::query()->where('role', Role::Participante->value)
            ->where('created_at', '>=', $start->startOfDay())
            ->selectRaw('date(created_at) as d, count(*) as total')->groupBy('d')->pluck('total', 'd');
        $submitted = $this->entries()->toBase()->whereNotNull('submitted_at')
            ->whereIn('status', array_map(fn (EntryStatus $s) => $s->value, self::SUBMITTED))
            ->where('submitted_at', '>=', $start->startOfDay())
            ->selectRaw('date(submitted_at) as d, count(*) as total')->groupBy('d')->pluck('total', 'd');

        $series = fn ($totals): array => array_map(fn (string $key): int => (int) ($totals[$key] ?? 0), $keys);

        return [
            'labels' => array_map(fn (string $key): string => CarbonImmutable::parse($key)->format('d/m'), $keys),
            'views' => $series($views),
            'participants' => $series($participants),
            'submitted' => $series($submitted),
        ];
    }

    /** @return list<array{label: string, submitted: int, drafts: int}> */
    public function entriesByCategory(): array
    {
        $edition = $this->edition();
        if ($edition === null) {
            return [];
        }

        $rows = $this->entries()->toBase()->selectRaw('category_id, status, count(*) as total')
            ->groupBy('category_id', 'status')->get()->groupBy('category_id');

        return Category::query()->where('edition_id', $edition->id)->orderBy('sort')->get()
            ->map(function (Category $category) use ($rows): array {
                $byStatus = ($rows[$category->id] ?? collect())->pluck('total', 'status');

                return [
                    'label' => trim($category->code.' '.$category->name),
                    'submitted' => (int) collect(self::SUBMITTED)->sum(fn (EntryStatus $s) => $byStatus[$s->value] ?? 0),
                    'drafts' => (int) ($byStatus[EntryStatus::Rascunho->value] ?? 0),
                ];
            })->all();
    }

    /** @return list<array{label: string, total: int}> */
    public function participantsByType(): array
    {
        $totals = DB::table('participant_profiles')
            ->join('users', 'users.id', '=', 'participant_profiles.user_id')
            ->where('users.role', Role::Participante->value)
            ->selectRaw('participant_profiles.participant_type as type, count(*) as total')
            ->groupBy('participant_profiles.participant_type')->pluck('total', 'type');

        return array_map(
            fn (ParticipantType $type): array => ['label' => $type->label(), 'total' => (int) ($totals[$type->value] ?? 0)],
            ParticipantType::cases(),
        );
    }

    /** @return list<array{label: string, total: int}> */
    public function topPages(int $days = 30): array
    {
        return $this->top('route', $days)
            ->map(fn ($row): array => ['label' => PageViews::ROUTES[$row->k] ?? $row->k, 'total' => (int) $row->total])->all();
    }

    /** @return list<array{label: string, total: int}> */
    public function topSources(int $days = 30): array
    {
        return $this->top('source', $days)
            ->map(fn ($row): array => ['label' => $row->k === PageViews::DIRECT ? 'Direto ou sem origem' : $row->k, 'total' => (int) $row->total])->all();
    }

    /** @return Collection<int, object{k: string, total: int|string}> */
    private function top(string $column, int $days): Collection
    {
        return DB::table('page_views')
            ->whereBetween('day', [$this->today()->subDays($days - 1)->toDateString(), $this->today()->toDateString()])
            ->selectRaw("{$column} as k, sum(views) as total")->groupBy($column)
            ->orderByDesc('total')->orderBy('k')->limit(10)->get();
    }

    /** @return Builder<Entry> */
    private function entries(): Builder
    {
        $edition = $this->edition();

        return Entry::query()->where('edition_id', $edition?->id ?? 0);
    }

    private function edition(): ?Edition
    {
        return Edition::query()->where('year', Edition::YEAR)->first();
    }

    private function today(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOfDay();
    }
}
