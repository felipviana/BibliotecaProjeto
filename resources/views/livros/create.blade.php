<!doctype html>
<html>
<head><meta charset="utf-8"><title>Novo Livro</title></head>
<body>
  <h1>Novo Livro</h1>

  @if($errors->any())
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif

  <form method="POST" action="{{ route('livros.store') }}">
    @csrf

    <div>
      <label>Autor</label>
      <select name="autor_id" required>
        <option value="">Selecione...</option>
        @foreach($autores as $a)
          <option value="{{ $a->id }}" @selected(old('autor_id') == $a->id)>
            {{ $a->nome }}
          </option>
        @endforeach
      </select>
    </div>

    <div><label>Título</label><input name="titulo" value="{{ old('titulo') }}"></div>
    <div><label>Editora</label><input name="editora" value="{{ old('editora') }}"></div>
    <div><label>Data lançamento</label><input type="date" name="data_lancamento" value="{{ old('data_lancamento') }}"></div>
    <div><label>Estoque</label><input type="number" name="estoque" value="{{ old('estoque', 0) }}"></div>

    <button type="submit">Salvar</button>
    <a href="{{ route('livros.index') }}">Voltar</a>
  </form>
</body>
</html>