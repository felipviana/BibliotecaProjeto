@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Editar Funcionário</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('funcionarios.update', $funcionario) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input name="name" class="form-control" value="{{ old('name', $funcionario->name) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $funcionario->email) }}" required>
        </div>

        <hr>

        <div class="mb-3">
          <label class="form-label">Nova senha (opcional)</label>
          <input type="password" name="password" class="form-control">
          <small class="text-muted">Se deixar em branco, mantém a senha atual.</small>
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <a href="{{ route('funcionarios.index') }}" class="btn btn-secondary">Voltar</a>
      </form>
    </div>
  </div>
</div>
@endsection
