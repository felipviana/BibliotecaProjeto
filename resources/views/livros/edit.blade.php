@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Editar Livro</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('livros.update', $livro) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Autor</label>
          <select name="autor_id" class="form-control" required>
            @foreach($autores as $a)
              <option value="{{ $a->id }}" @selected(old('autor_id', $livro->autor_id) == $a->id)>{{ $a->nome }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Título</label>
          <input name="titulo" class="form-control" value="{{ old('titulo', $livro->titulo) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Editora</label>
          <input name="editora" class="form-control" value="{{ old('editora', $livro->editora) }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Data de lançamento</label>
          <input type="date" name="data_lancamento" class="form-control"
                 value="{{ old('data_lancamento', optional($livro->data_lancamento)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Estoque</label>
          <input type="number" name="estoque" class="form-control" value="{{ old('estoque', $livro->estoque) }}" min="0" required>
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <a href="{{ route('livros.index') }}" class="btn btn-secondary">Voltar</a>
      </form>
    </div>
  </div>
</div>
@endsection