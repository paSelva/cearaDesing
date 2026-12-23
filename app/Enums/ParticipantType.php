<?php

declare(strict_types=1);

namespace App\Enums;

use App\Models\Category;

/** Tipos de participante do §2 do edital (P4), mais o tipo combinado pedido pela organização (P9). */
enum ParticipantType: string
{
    case Profissional = 'profissional';
    case EscritorioEstudioEquipeColetivo = 'escritorio_estudio_equipe_coletivo';
    case Estudante = 'estudante';
    case EstudanteProfissional = 'estudante_profissional';
    case Empresa = 'empresa';
    case Instituicao = 'instituicao';
    case Osc = 'osc';

    public function label(): string
    {
        return match ($this) {
            self::Profissional => 'Profissional de design',
            self::EscritorioEstudioEquipeColetivo => 'Escritório, estúdio, equipe ou coletivo',
            self::Estudante => 'Estudante',
            self::EstudanteProfissional => 'Estudante e profissional de design',
            self::Empresa => 'Empresa',
            self::Instituicao => 'Instituição pública ou privada',
            self::Osc => 'Organização da sociedade civil',
        };
    }

    /** P9: a 3.7 é só de estudantes; quem é só estudante concorre apenas nela; quem é os dois, em todas. */
    public function canEnter(Category $category): bool
    {
        return match ($this) {
            self::EstudanteProfissional => true,
            self::Estudante => $category->is_student_only,
            default => ! $category->is_student_only,
        };
    }

    public function canBecomeStudentProfessional(): bool
    {
        return $this === self::Estudante || $this === self::Profissional;
    }
}
