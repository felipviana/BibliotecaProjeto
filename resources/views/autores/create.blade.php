@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Novo Autor</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('autores.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input name="nome" class="form-control" value="{{ old('nome') }}" required>
        </div>

        <button class="btn btn-primary">Salvar</button>
        <a href="{{ route('autores.index') }}" class="btn btn-secondary">Voltar</a>
      </form>
    </div>
  </div>
</div>
@endsection