<!doctype html>
<html>
<head><meta charset="utf-8"><title>Autores</title></head>
<body>
  <h1>Autores</h1>

  @if(session('ok'))
    <p>{{ session('ok') }}</p>
  @endif

  <a href="{{ route('autores.create') }}">Novo autor</a>

  <table border="1" cellpadding="6">
    <thead>
      <tr>
        <th>ID</th><th>Nome</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      @foreach($autores as $a)
        <tr>
          <td>{{ $a->id }}</td>
          <td>{{ $a->nome }}</td>
          <td>
            <a href="{{ route('autores.edit', $a) }}">Editar</a>

            <form action="{{ route('autores.destroy', $a) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" onclick="return confirm('Excluir autor?')">Excluir</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <form method="POST" action="{{ route('logout') }}" style="margin-top:16px;">
    @csrf
    <button type="submit">Sair</button>
  </form>
</body>
</html>
