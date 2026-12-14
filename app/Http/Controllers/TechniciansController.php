<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Technicians;
use App\Models\EscalaTecnica;

class TechniciansController extends Controller
{
    public function technicians(){
        return view('pages.technicians');
    }


    public function store(Request $request){
        $validate = $request -> validate([
            'name'=>'required|string|max:50',
            'surname'=>'required|string|max:50',
            'gender'=>'required|string|max:10',
            'nuit'=>'required|string|max:10',
            'admin_date'=>'required|date',
            'category'=>'required|string|max:240',
            'allocation'=>'required|string',
            'telephone'=>'required|string'
        ]);

        $nuit = $request -> nuit;
        $technic = Technicians::where('nuit', $nuit)->first();
       

        if($technic){
            return redirect()->back()->with('error', 'Este NUIT ja foi registado! ');
        }

        Technicians::create($validate);
        return redirect()->back()->with('success', 'Tecnico registado com sucesso! ');

    }

    
        public function tecnicos_lista(Request $request)
        {
            $filtros = $request->validate([
                'search' => 'nullable|string|max:100',
                'category' => 'nullable|string|max:240',
                'gender' => 'nullable|string|max:10',
                'allocation' => 'nullable|string|max:255',
                'per_page' => 'nullable|in:15,25,50,100',
                'sort' => 'nullable|in:name,admin_date',
                'direction' => 'nullable|in:asc,desc',
            ]);

            $query = Technicians::query();

            // Pesquisa por nome, apelido ou NUIT
            $query->when($request->filled('search'), function ($query) use ($request) {
                $termo = trim($request->input('search'));

                $query->where(function ($q) use ($termo) {
                    $q->where('name', 'ILIKE', "%{$termo}%")
                    ->orWhere('surname', 'ILIKE', "%{$termo}%")
                    ->orWhere('nuit', 'ILIKE', "%{$termo}%");
                });
            });

            // Filtro por categoria
            $query->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            });

            // Filtro por género
            $query->when($request->filled('gender'), function ($query) use ($request) {
                $query->where('gender', $request->gender);
            });

            // Filtro por afectação
            $query->when($request->filled('allocation'), function ($query) use ($request) {
                $query->where('allocation', $request->allocation);
            });

            $sort = $filtros['sort'] ?? 'name';
            $direction = $filtros['direction'] ?? 'asc';
            $perPage = $filtros['per_page'] ?? 15;

            $tecnicos = $query
                ->orderBy($sort, $direction)
                ->orderBy('id', 'asc')
                ->paginate((int) $perPage)
                ->withQueryString();

            // Obter filtros directamente das categorias existentes
            $categorias = Technicians::query()
                ->whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');

            $generos = Technicians::query()
                ->whereNotNull('gender')
                ->distinct()
                ->orderBy('gender')
                ->pluck('gender');

            $afectacoes = Technicians::query()
                ->whereNotNull('allocation')
                ->distinct()
                ->orderBy('allocation')
                ->pluck('allocation');

            return view('ptms.tecnicos_lista', compact(
                'tecnicos',
                'categorias',
                'generos',
                'afectacoes'
            ));
        }

#function to call escala view


public function escala_tecnica()
{
    $tecnicos = Technicians::orderBy('name')->get();

    return view('escala.escala', compact('tecnicos'));
}

public function store_escala(Request $request){
    $validate = $request->validate([
        'technician_id'=>'required',
        'data'=>'required|date',
        'turno'=>'required|string|max:15'
    ]);

    EscalaTecnica::create($validate);
     return redirect()
        ->back()
        ->with('success', 'Escala registada com sucesso!');
}


    // Abrir formulário de edição
public function edit($id)
{
    $tecnico = Technicians::findOrFail($id);

    return view('ptms.editar_tecnico', compact('tecnico'));
}


        // Actualizar registo
        public function update(Request $request, $id)
        {
            $tecnico = Technicians::findOrFail($id);

            $validate = $request->validate([
                'name' => 'required|string|max:50',
                'surname' => 'required|string|max:50',
                'gender' => 'required|string|max:10',

                'nuit' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique($tecnico->getTable(), 'nuit')
                        ->ignore($tecnico->id),
                ],

                'admin_date' => 'required|date',
                'category' => 'required|string|max:240',
                'allocation' => 'required|string',
                'telephone' => 'required|string',
            ]);

            $tecnico->update($validate);

            return redirect()->back()
                ->with('success', 'Registo do técnico actualizado com sucesso!');
        }



}
