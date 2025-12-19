<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Empréstimos</title>
</head>
<body>
  <h1>Empréstimos</h1>

  @if(session('ok'))
    <p>{{ session('ok') }}</p>
  @endif

  <p>
    <a href="{{ route('emprestimos.create') }}">Novo empréstimo</a>
  </p>

  <table border="1" cellpadding="6">
    <thead>
      <tr>
        <th>ID</th>
        <th>Livro</th>
        <th>Leitor</th>
        <th>Telefone</th>
        <th>Data empréstimo</th>
        <th>Prev. devolução</th>
        <th>Devolvido em</th>
        <th>Registrado por</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      @forelse($emprestimos as $e)
        <tr>
          <td>{{ $e->id }}</td>
          <td>{{ $e->livro?->titulo }}</td>
          <td>{{ $e->nome_leitor }}</td>
          <td>{{ $e->telefone_leitor }}</td>
          <td>{{ optional($e->data_emprestimo)->format('d/m/Y') }}</td>
          <td>{{ $e->data_prevista_devolucao ? $e->data_prevista_devolucao->format('d/m/Y') : '-' }}</td>
          <td>
            @if($e->data_devolucao)
              {{ $e->data_devolucao->format('d/m/Y') }}
            @else
              <strong>Aberto</strong>
            @endif
          </td>
          <td>{{ $e->funcionario?->name ?? '-' }}</td>
          <td>
            <a href="{{ route('emprestimos.edit', $e) }}">Editar</a>

            <form action="{{ route('emprestimos.destroy', $e) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" onclick="return confirm('Excluir empréstimo?')">Excluir</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9">Nenhum empréstimo cadastrado.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <p style="margin-top:16px;">
    <a href="{{ route('autores.index') }}">Ir para Autores</a> |
    <a href="{{ route('livros.index') }}">Ir para Livros</a>
  </p>
</body>
</html>
