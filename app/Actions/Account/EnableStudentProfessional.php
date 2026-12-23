<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Enums\ParticipantType;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Quem já tem conta como estudante ou profissional passa a "Estudante e profissional",
 * no mesmo cadastro (P9, P74). Só amplia as categorias: nenhuma inscrição existente é afetada.
 */
final class EnableStudentProfessional
{
    public function handle(User $participant): void
    {
        $profile = $participant->participantProfile;

        if ($participant->role !== Role::Participante || $profile === null
            || ! $profile->participant_type->canBecomeStudentProfessional()) {
            throw ValidationException::withMessages([
                'participant_type' => 'Só contas de estudante ou de profissional de design podem mudar para "Estudante e profissional".',
            ]);
        }

        // O destino é fixo no servidor; nunca vem da requisição.
        $profile->update(['participant_type' => ParticipantType::EstudanteProfissional]);
    }
}
