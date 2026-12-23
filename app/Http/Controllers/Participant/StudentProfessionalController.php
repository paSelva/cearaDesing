<?php

declare(strict_types=1);

namespace App\Http\Controllers\Participant;

use App\Actions\Account\EnableStudentProfessional;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class StudentProfessionalController extends Controller
{
    public function __invoke(Request $request, EnableStudentProfessional $action): RedirectResponse
    {
        $action->handle($request->user());

        return redirect()->route('participant.dashboard')
            ->with('status', 'Cadastro atualizado. Agora você pode inscrever projetos em todas as categorias.');
    }
}
