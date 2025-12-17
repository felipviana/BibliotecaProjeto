<!doctype html>
<html>
<head><meta charset="utf-8"><title>Livros</title></head>
<body>
  <h1>Livros</h1>

  @if(session('ok')) <p>{{ session('ok') }}</p> @endif

  <a href="{{ route('livros.create') }}">Novo livro</a>

  <table border="1" cellpadding="6">
    <thead>
      <tr>
        <th>ID</th><th>Título</th><th>Autor</th><th>Estoque</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      @foreach($livros as $l)
        <tr>
          <td>{{ $l->id }}</td>
          <td>{{ $l->titulo }}</td>
          <td>{{ $l->autor?->nome }}</td>
          <td>{{ $l->estoque }}</td>
          <td>
            <a href="{{ route('livros.edit', $l) }}">Editar</a>
            <form action="{{ route('livros.destroy', $l) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" onclick="return confirm('Excluir livro?')">Excluir</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>