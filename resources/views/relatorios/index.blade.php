
@extends('adminlte::page')

@section('title', 'Relatórios Semanais')

@section('content_header')
    <h1>Relatórios Semanais</h1>
@stop

@section('content')

@php
    $perfil = auth()->user()->user_role;

    $sectores = [
        'chefeTecnico' => [
            'tecnicos' => 'Técnicos',
        ],
        'chefeEmissoes' => [
            'locutores' => 'Locutores',
        ],
        'chefeRedacao' => [
            'editores' => 'Editores',
        ],
        'admin' => [
            'tecnicos' => 'Técnicos',
            'locutores' => 'Locutores',
            'editores' => 'Editores',
        ],
        'superadmin' => [
            'tecnicos' => 'Técnicos',
            'locutores' => 'Locutores',
            'editores' => 'Editores',
        ],
    ];

    $sectoresDisponiveis = $sectores[$perfil] ?? [];
@endphp

<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-file-pdf"></i>
            Gerar Relatório de Escalas
        </h3>
    </div>

    <form action="{{ route('relatorios.pdf') }}" method="POST">
        @csrf

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="sector">Seleccionar sector</label>

                <select name="sector" id="sector"
                        class="form-control" required>

                    <option value="">-- Seleccione o sector --</option>

                    @foreach ($sectoresDisponiveis as $valor => $nome)
                        <option value="{{ $valor }}">
                            {{ $nome }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="data">Seleccionar uma data da semana</label>

                <input type="date"
                       name="data"
                       id="data"
                       class="form-control"
                       value="{{ $data }}"
                       required>

                <small class="form-text text-muted">
                    O relatório abrangerá a semana completa,
                    de segunda-feira a domingo, incluindo a data seleccionada.
                </small>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i>
                Gerar PDF
            </button>
        </div>
    </form>
</div>

@stop
