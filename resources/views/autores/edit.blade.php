<!doctype html>
<html>
<head><meta charset="utf-8"><title>Editar Autor</title></head>
<body>
  <h1>Editar Autor</h1>

  @if($errors->any())
    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  @endif

  <form method="POST" action="{{ route('autores.update', $autor) }}">
    @csrf
    @method('PUT')
    <label>Nome</label>
    <input name="nome" value="{{ old('nome', $autor->nome) }}">
    <button type="submit">Atualizar</button>
  </form>

  <a href="{{ route('autores.index') }}">Voltar</a>
</body>
</html>