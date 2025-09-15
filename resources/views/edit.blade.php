@extends('layouts.app')
@section('title', 'Editar cliente')
@section('content')

    <div class="text-center">
        <h1>Editar cliente</h1>
    </div>
    <br>
    <br>
    <div>
        <form method="POST" action="{{ route('clientes.update', $customer['id']) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nombre_cliente" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre_cliente" value="{{ $customer['name'] }}">
            </div>
            <div class="mb-3">
                <label for="edad" class="form-label">Edad</label>
                <input type="number" class="form-control" name="edad" value="{{ $customer['age'] }}">
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="number" class="form-control" name="telefono" value="{{ $customer['phone'] }}">
            </div>
            <div class="text-end">
                <a type="button" class="btn btn-primary" href="{{ route('clientes.index') }}"><i
                        data-feather="arrow-left-circle" class="me-2"></i>Regresar</a>
                <button type="submit" class="btn btn-success"><i data-feather="save" class="me-2"></i>Registrar</button>
            </div>
        </form>
    </div>

@endsection
