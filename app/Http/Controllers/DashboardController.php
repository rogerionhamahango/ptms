<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $estatisticas = [
            'Locutor' => ['Masculino' => 0, 'Feminino' => 0],
            'Locutor e Jornalista' => ['Masculino' => 0, 'Feminino' => 0],
            'Jornalista' => ['Masculino' => 0, 'Feminino' => 0],
            'Técnicos' => ['Masculino' => 0, 'Feminino' => 0],
        ];

        $jornalistas = DB::table('jornalists')
            ->select('career', 'gender', DB::raw('COUNT(*) as total'))
            ->groupBy('career', 'gender')
            ->get();

        foreach ($jornalistas as $registo) {
            if (isset($estatisticas[$registo->career][$registo->gender])) {
                $estatisticas[$registo->career][$registo->gender] = $registo->total;
            }
        }

        $tecnicos = DB::table('technicians')
            ->select('gender', DB::raw('COUNT(*) as total'))
            ->groupBy('gender')
            ->get();

        foreach ($tecnicos as $registo) {
            if (isset($estatisticas['Técnicos'][$registo->gender])) {
                $estatisticas['Técnicos'][$registo->gender] = $registo->total;
            }
        }

        $chartLabels = array_keys($estatisticas);

        $chartHomens = array_column($estatisticas, 'Masculino');

        $chartMulheres = array_column($estatisticas, 'Feminino');

        return view('pages.dashboard', compact(
            'chartLabels',
            'chartHomens',
            'chartMulheres'
        ));
    }
}