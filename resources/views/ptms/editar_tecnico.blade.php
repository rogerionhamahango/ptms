@extends('adminlte::page')

@section('title', 'Editar Técnico')

@section('content_header')
    <h1>Editar Técnico</h1>
@stop

@section('content')

<div class="card card-warning">

    <div class="card-header">
        <h3 class="card-title">
            Actualização dos dados do técnico
        </h3>
    </div>

    <form action="{{ route('tecnico.update', $tecnico->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    Existem erros no formulário. Verifique os campos.
                </div>
            @endif

            <div class="form-group">
                <label>Nome</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $tecnico->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Apelido</label>
                <input type="text"
                       name="surname"
                       class="form-control"
                       value="{{ old('surname', $tecnico->surname) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Género</label>
                <input type="text"
                       name="gender"
                       class="form-control"
                       value="{{ old('gender', $tecnico->gender) }}"
                       required>
            </div>

            <div class="form-group">
                <label>NUIT</label>
                <input type="text"
                       name="nuit"
                       class="form-control @error('nuit') is-invalid @enderror"
                       value="{{ old('nuit', $tecnico->nuit) }}"
                       required>
                @error('nuit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Data de admissão</label>
                <input type="text"
                    name="admin_date"
                    class="form-control js-date"
                    value="{{ old('admin_date', $tecnico->admin_date->format('Y-m-d')) }}"
                    placeholder="dd/mm/aaaa"
                    autocomplete="off"
                    required>
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <input type="text"
                       name="category"
                       class="form-control"
                       value="{{ old('category', $tecnico->category) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Afectação</label>
                <input type="text"
                       name="allocation"
                       class="form-control"
                       value="{{ old('allocation', $tecnico->allocation) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Telefone</label>
                <input type="text"
                       name="telephone"
                       class="form-control"
                       value="{{ old('telephone', $tecnico->telephone) }}"
                       required>
            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i>
                Guardar Alterações
            </button>

            <a href="{{ route('tecnicos_lista') }}"
               class="btn btn-secondary">
                Cancelar
            </a>

        </div>

    </form>

</div>

@stop