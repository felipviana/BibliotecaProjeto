@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Novo Empréstimo</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('emprestimos.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Livro</label>
          <select name="livro_id" class="form-control" required>
            <option value="">Selecione...</option>
            @foreach($livros as $l)
              <option value="{{ $l->id }}" @selected(old('livro_id') == $l->id)>{{ $l->titulo }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Nome do leitor</label>
          <input name="nome_leitor" class="form-control" value="{{ old('nome_leitor') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Telefone do leitor</label>
          <input name="telefone_leitor" class="form-control" value="{{ old('telefone_leitor') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Data do empréstimo</label>
          <input type="date" name="data_emprestimo" class="form-control" value="{{ old('data_emprestimo', date('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Data prevista de devolução</label>
          <input type="date" name="data_prevista_devolucao" class="form-control" value="{{ old('data_prevista_devolucao') }}">
        </div>

        <button class="btn btn-primary">Salvar</button>
        <a href="{{ route('emprestimos.index') }}" class="btn btn-secondary">Voltar</a>
      </form>
    </div>
  </div>
</div>
@endsection