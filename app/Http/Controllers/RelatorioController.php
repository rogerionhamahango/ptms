<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\Technicians;
use App\Models\Jornalist;
use App\Models\EscalaTecnica;
use App\Models\EscalaLocutores;
use App\Models\Edicoes;

use Barryvdh\DomPDF\Facade\Pdf;

class RelatorioController extends Controller
{
    /**
     * Página de selecção dos relatórios.
     */
    public function index()
    {
        return view('relatorios.index', [
            'data' => Carbon::today()->format('Y-m-d'),
        ]);
    }

    /**
     * Gerar relatório semanal em PDF.
     */
    public function gerarPdf(Request $request)
    {
        $request->validate([
            'sector' => 'required|in:tecnicos,locutores,editores',
            'data' => 'required|date',
        ]);
        
        // Verificar se o utilizador tem autorização para consultar o sector.
        $permissoesSector = [
            'chefeTecnico' => 'tecnicos',
            'chefeEmissoes' => 'locutores',
            'chefeRedacao' => 'editores',
        ];

        $perfil = auth()->user()->user_role;

        if (!in_array($perfil, ['admin', 'superadmin'])) {
            abort_unless(
                isset($permissoesSector[$perfil]) &&
                $permissoesSector[$perfil] === $request->sector,
                403,
                'Não tem autorização para consultar este relatório.'
            );
}
        $sector = $request->sector;

        $data = Carbon::parse($request->data);

        $inicioSemana = $data->copy()->startOfWeek(Carbon::MONDAY);
        $fimSemana = $inicioSemana->copy()->addDays(6);

        $registos = collect();
        $funcionarios = collect();

        /*
         * RELATÓRIO DE TÉCNICOS
         */
        if ($sector === 'tecnicos') {

            $registos = EscalaTecnica::with('technician')
                ->whereBetween('data', [
                    $inicioSemana->toDateString(),
                    $fimSemana->toDateString(),
                ])
                ->orderBy('data')
                ->orderBy('turno')
                ->get();

            $funcionarios = Technicians::orderBy('name')
                ->orderBy('surname')
                ->get();

            $funcionarios = $funcionarios->map(function ($funcionario) use ($registos) {

                $actividades = $registos->where(
                    'technician_id',
                    $funcionario->id
                );

                return [
                    'funcionario' => $funcionario,
                    'actividades' => $actividades,
                    'total' => $actividades->count(),
                ];
            });
        }

        /*
         * RELATÓRIO DE LOCUTORES
         */
        if ($sector === 'locutores') {

            $registos = EscalaLocutores::with('jornalist')
                ->whereBetween('data', [
                    $inicioSemana->toDateString(),
                    $fimSemana->toDateString(),
                ])
                ->orderBy('data')
                ->orderBy('turno')
                ->get();

            $funcionarios = Jornalist::whereIn('career', [
                'Locutor',
                'Locutor e Jornalista',
            ])
                ->orderBy('name')
                ->orderBy('surname')
                ->get();

            $funcionarios = $funcionarios->map(function ($funcionario) use ($registos) {

                $actividades = $registos->where(
                    'jornalist_id',
                    $funcionario->id
                );

                return [
                    'funcionario' => $funcionario,
                    'actividades' => $actividades,
                    'total' => $actividades->count(),
                ];
            });
        }

        /*
         * RELATÓRIO DE EDITORES
         */
        if ($sector === 'editores') {

            $registos = Edicoes::with([
                'jornalista',
                'horario',
            ])
                ->whereBetween('data', [
                    $inicioSemana->toDateString(),
                    $fimSemana->toDateString(),
                ])
                ->orderBy('data')
                ->orderBy('horarios_id')
                ->get();

            $funcionarios = Jornalist::whereIn('career', [
                'Jornalista',
                'Locutor e Jornalista',
            ])
                ->orderBy('name')
                ->orderBy('surname')
                ->get();

            $funcionarios = $funcionarios->map(function ($funcionario) use ($registos) {

                $actividades = $registos->where(
                    'jornalista_id',
                    $funcionario->id
                );

                return [
                    'funcionario' => $funcionario,
                    'actividades' => $actividades,
                    'total' => $actividades->count(),
                ];
            });
        }

        $totalSector = $registos->count();

        $nomesSectores = [
            'tecnicos' => 'Técnicos',
            'locutores' => 'Locutores',
            'editores' => 'Editores',
        ];

        $nomeSector = $nomesSectores[$sector];

        $pdf = Pdf::loadView('relatorios.pdf', [
            'sector' => $sector,
            'nomeSector' => $nomeSector,
            'inicioSemana' => $inicioSemana,
            'fimSemana' => $fimSemana,
            'funcionarios' => $funcionarios,
            'totalSector' => $totalSector,
            'dataGeracao' => Carbon::now(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        $nomeFicheiro = 'relatorio-' . $sector . '-' .
            $inicioSemana->format('Y-m-d') . '.pdf';

        return $pdf->stream($nomeFicheiro);
    }
}
