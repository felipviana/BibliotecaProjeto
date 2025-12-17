<!doctype html>
<html>
<head><meta charset="utf-8"><title>Novo Autor</title></head>
<body>
  <h1>Novo Autor</h1>

  @if($errors->any())
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif

  <form method="POST" action="{{ route('autores.store') }}">
    @csrf
    <label>Nome</label>
    <input name="nome" value="{{ old('nome') }}">
    <button type="submit">Salvar</button>
  </form>

  <a href="{{ route('autores.index') }}">Voltar</a>
</body>
</html>