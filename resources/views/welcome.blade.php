@extends('layouts.app')
@section('title', 'clientes')
@section('content')

    <div class="text-center mt-2">
        <h1>Listado de Clientes</h1>
        <br>
        <br>
        @if (session()->get('sucess'))
            <div class="alert alert-success" role="alert">
                {{ session()->get('sucess') }}
            </div>
        @endif
        <br>
        <br>
        <table class="table">
            <thead>
                <tr class="text-center">
                    <th scope="col">id</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Edad</th>
                    <th scope="col">Teléfono</th>
                    <th scope="col">Fecha de creación</th>
                    <th scope="col">Acciones</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <th scope="row">{{ $customer['id'] }} </th>
                        <td>{{ $customer['name'] }} </td>
                        <td>{{ $customer['age'] }}</td>
                        <td>{{ $customer['phone'] }}</td>
                        <td>{{ $customer['created_at'] }}</td>
                        <td>
                            <div style="display: flex" class="text-end">
                                <a type="button" class="btn btn-warning btn-sm me-2"
                                    href="{{ route('clientes.edit', $customer['id']) }}">
                                    <i data-feather="edit"></i>
                                </a>

                                <form method="POST" action="{{ route('clientes.destroy', $customer['id']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="text-end">
        <a type="button" class="btn btn-success" href="{{ route('clientes.create') }}"><i data-feather="user-plus"
                class="me-2"></i>Agregar nuevo cliente</a>
    </div>
@endsection
