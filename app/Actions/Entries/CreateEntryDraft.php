<?php

declare(strict_types=1);

namespace App\Actions\Entries;

use App\Enums\EntryStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Entry;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

/** Cria a inscrição em rascunho numa categoria (docs/07, SPEC-003). */
final class CreateEntryDraft
{
    public function __construct(private readonly EntryGuard $guard) {}

    public function handle(User $participant, Category $category): Entry
    {
        if ($participant->role !== Role::Participante || $participant->participantProfile === null) {
            throw ValidationException::withMessages(['category' => 'Somente participantes podem inscrever projetos.']);
        }

        $edition = $category->edition;
        $this->guard->ensureRegistrationOpen($edition);

        $this->ensureStudentRule($participant, $category);

        if ($participant->entries()->where('category_id', $category->id)->exists()) {
            throw ValidationException::withMessages(['category' => 'Você já tem uma inscrição nesta categoria.']);
        }

        try {
            $entry = new Entry;
            $entry->edition_id = $edition->id;
            $entry->category_id = $category->id;
            $entry->user_id = $participant->id;
            $entry->status = EntryStatus::Rascunho;
            $entry->save();

            return $entry;
        } catch (UniqueConstraintViolationException) {
            // Corrida entre requisições: o índice único decide (§4).
            throw ValidationException::withMessages(['category' => 'Você já tem uma inscrição nesta categoria.']);
        }
    }

    /** Quem pode concorrer em cada categoria (P9): regra em ParticipantType::canEnter(). */
    private function ensureStudentRule(User $participant, Category $category): void
    {
        if ($participant->participantProfile->participant_type->canEnter($category)) {
            return;
        }

        throw ValidationException::withMessages(['category' => $category->is_student_only
            ? 'Esta categoria é exclusiva para estudantes.'
            : 'Quem se cadastrou só como estudante concorre somente na categoria exclusiva para estudantes.',
        ]);
    }
}
