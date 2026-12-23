<?php

use App\Actions\Account\EnableStudentProfessional;
use App\Actions\Account\RegisterParticipant;
use App\Enums\ParticipantType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

describe('EnableStudentProfessional (P9)', function () {
    it('amplia a conta existente pela tela, sem mudar documento nem inscrições', function (ParticipantType $type, bool $studentOnly) {
        $edition = openEdition();
        $regular = regularCategory($edition);
        $student = studentCategory($edition);
        $user = participant($type);
        $entry = entryFor($user, $studentOnly ? $student : $regular, 'enviada');
        $document = $user->participantProfile->document;

        $this->actingAs($user)->get('/participante')->assertSee('Sou estudante e profissional');
        // Tipo enviado pelo navegador é ignorado.
        $this->post('/participante/estudante-e-profissional', ['participant_type' => 'osc'])->assertRedirect('/participante');
        $this->post('/participante/inscricoes', ['category_id' => ($studentOnly ? $regular : $student)->id])
            ->assertSessionHasNoErrors();

        $profile = $user->participantProfile()->first();
        expect($profile->participant_type)->toBe(ParticipantType::EstudanteProfissional)
            ->and($profile->document)->toBe($document)
            ->and($entry->fresh()->status)->toBe($entry->status)
            ->and($user->entries()->count())->toBe(2);
    })->with([
        'estudante' => [ParticipantType::Estudante, true],
        'profissional' => [ParticipantType::Profissional, false],
    ]);

    it('recusa os outros tipos', function (ParticipantType $type) {
        $user = participant($type);

        expect(fn () => app(EnableStudentProfessional::class)->handle($user))->toThrow(ValidationException::class)
            ->and($user->participantProfile->fresh()->participant_type)->toBe($type);
    })->with([
        ParticipantType::EscritorioEstudioEquipeColetivo, ParticipantType::Empresa,
        ParticipantType::Instituicao, ParticipantType::Osc, ParticipantType::EstudanteProfissional,
    ]);

    it('recusa quem não é participante e exige login', function () {
        $this->post('/participante/estudante-e-profissional')->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        expect(fn () => app(EnableStudentProfessional::class)->handle($admin))->toThrow(ValidationException::class);
    });

    it('não mostra o botão fora do período de inscrições', function () {
        openEdition();
        $this->travelTo(now()->setDate(2026, 11, 15));

        $this->actingAs(participant())->get('/participante')->assertOk()->assertDontSee('Sou estudante e profissional');
    });

    it('o CPF continua único para estudante e profissional (P74)', function () {
        $user = participant(ParticipantType::EstudanteProfissional);
        $user->participantProfile->update(['document' => '52998224725']);

        try {
            app(RegisterParticipant::class)->handle([
                'name' => 'Pessoa Sintética', 'email' => 'outra@example.com',
                'password' => 'senha-sintetica-1', 'password_confirmation' => 'senha-sintetica-1',
                'person_type' => 'pf', 'document' => '529.982.247-25', 'phone' => '85999990000',
                'city' => 'Fortaleza', 'state' => 'CE', 'participant_type' => 'estudante_profissional',
            ]);
            $this->fail('Esperava erro de documento.');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('document');
        }
    });

    it('a migration não é desfeita enquanto houver contas do novo tipo', function () {
        $user = participant(ParticipantType::EstudanteProfissional);
        $migration = require database_path('migrations/2026_12_23_000001_add_estudante_profissional_participant_type.php');

        expect(fn () => $migration->down())->toThrow(RuntimeException::class)
            ->and(DB::table('participant_profiles')->where('user_id', $user->id)->value('participant_type'))->toBe('estudante_profissional');
    });
});
