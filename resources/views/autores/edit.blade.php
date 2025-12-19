@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Editar Autor</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('autores.update', $autor) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input name="nome" class="form-control" value="{{ old('nome', $autor->nome) }}" required>
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">Voltar</a>
      </form>
    </div>
  </div>
</div>
@endsection