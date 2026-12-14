
@extends('adminlte::page')

@section('title', 'Jornalistas e Locutores')

@section('content_header')
    <h1>Lista de Jornalistas e Locutores</h1>
@stop

@section('content')

@php
    $podeEditar = auth()->check() &&
        in_array(auth()->user()->user_role, ['admin', 'superadmin']);

    $colspan = $podeEditar ? 8 : 7;
@endphp

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Funcionários cadastrados</h3>
    </div>

    <div class="card-body">

        {{-- Pesquisa e filtros --}}
        <form method="GET" action="{{ route('jornalista.ver') }}">

            <div class="row">

                <div class="col-md-4">
                    <label>Pesquisar funcionário</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Nome, apelido ou NUIT"
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-2">
                    <label>Carreira</label>
                    <select name="career" class="form-control">
                        <option value="">Todas</option>
                        <option value="Locutor"
                            @selected(request('career') == 'Locutor')>
                            Locutor
                        </option>
                        <option value="Jornalista"
                            @selected(request('career') == 'Jornalista')>
                            Jornalista
                        </option>
                        <option value="Locutor e Jornalista"
                            @selected(request('career') == 'Locutor e Jornalista')>
                            Locutor e Jornalista
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Género</label>
                    <select name="gender" class="form-control">
                        <option value="">Todos</option>
                        <option value="Femenino"
                            @selected(request('gender') == 'Femenino')>
                            Feminino
                        </option>
                        <option value="Masculino"
                            @selected(request('gender') == 'Masculino')>
                            Masculino
                        </option>
                        <option value="Outro"
                            @selected(request('gender') == 'Outro')>
                            Outro
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Afectação</label>
                    <select name="allocation" class="form-control">
                        <option value="">Todas</option>

                        @foreach([
                            'Antena Nacional', 'EPM', 'MCR', 'EPG',
                            'EPI', 'EPS', 'EPZ', 'EPCD', 'EPN',
                            'EPT', 'Radio Cidade'
                        ] as $afectacao)
                            <option value="{{ $afectacao }}"
                                @selected(request('allocation') == $afectacao)>
                                {{ $afectacao }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-2">
                    <label>Registos por página</label>
                    <select name="per_page" class="form-control">
                        @foreach([15, 25, 50, 100] as $quantidade)
                            <option value="{{ $quantidade }}"
                                @selected(request('per_page', 15) == $quantidade)>
                                {{ $quantidade }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-3">
                    <label>Ordenar por</label>
                    <select name="sort" class="form-control">
                        <option value="name"
                            @selected(request('sort', 'name') == 'name')>
                            Nome
                        </option>
                        <option value="admin_date"
                            @selected(request('sort') == 'admin_date')>
                            Data de admissão
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Ordem</label>
                    <select name="direction" class="form-control">
                        <option value="asc"
                            @selected(request('direction', 'asc') == 'asc')>
                            Crescente
                        </option>
                        <option value="desc"
                            @selected(request('direction') == 'desc')>
                            Decrescente
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button type="submit" class="btn btn-danger mr-2">
                        <i class="fas fa-search"></i> Pesquisar
                    </button>

                    <a href="{{ route('jornalista.ver') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-eraser"></i> Limpar
                    </a>

                </div>

            </div>

        </form>

        <hr>

        {{-- Tabela de resultados --}}
        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Função</th>
                        <th>Género</th>
                        <th>NUIT</th>
                        <th>Data de admissão</th>
                        <th>Afectação</th>
                        <th>Telefone</th>

                        @if($podeEditar)
                            <th>Acções</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($jornalista as $jornalist)

                        <tr>
                            <td>
                                {{ $jornalist->name }}
                                {{ $jornalist->surname }}
                            </td>

                            <td>{{ $jornalist->career }}</td>
                            <td>{{ $jornalist->gender }}</td>
                            <td>{{ $jornalist->nuit }}</td>

                            <td>
                                {{ $jornalist->admin_date->format('d/m/Y') }}
                            </td>

                            <td>{{ $jornalist->allocation }}</td>
                            <td>{{ $jornalist->telephone }}</td>

                            @if($podeEditar)
                                <td>
                                    <a href="{{ route('jornalist.edit', $jornalist->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                        Editar
                                    </a>
                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ $colspan }}"
                                class="text-center">
                                Nenhum funcionário encontrado.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Informação e paginação --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div class="mb-2">
                <small class="text-muted">
                    A mostrar {{ $jornalista->firstItem() ?? 0 }}
                    até {{ $jornalista->lastItem() ?? 0 }}
                    de {{ $jornalista->total() }} funcionários.
                </small>
            </div>

            <div>
                {{ $jornalista->links('pagination::bootstrap-4') }}
            </div>

        </div>

    </div>
</div>

@stop
