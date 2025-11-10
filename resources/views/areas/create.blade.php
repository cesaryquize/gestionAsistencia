@extends('layouts.app')  @push('styles')
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
@endpush

@section('content')

    <div class="form-container">
        <h2>Crear Nueva Área</h2>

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

        <form action="{{ route('areas.store') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="Descripcion">Nombre del Área:</label>
                <input type="text" id="Descripcion" name="Descripcion" value="{{ old('Descripcion') }}" required>
            </div>
            
            <button type="submit" class="btn-submit">Guardar Área</button>
        </form>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/main.js') }}"></script>
@endpush