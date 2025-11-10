@extends('layouts.app')  @push('styles')
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
@endpush

@section('content')

    <div class="form-container">
        <h2>Crear Nuevo Cargo</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cargos.store') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="NombreCargo">Nombre del Cargo:</label>
                <input type="text" id="NombreCargo" name="NombreCargo" value="{{ old('NombreCargo') }}" required>
            </div>
            
            <button type="submit" class="btn-submit">Guardar Cargo</button>
        </form>
    </div>

@endsection