<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Editar Empréstimo</title>
</head>
<body>
  <h1>Editar Empréstimo</h1>

  @if($errors->any())
    <ul>
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('emprestimos.update', $emprestimo) }}">
    @csrf
    @method('PUT')

    <div>
      <label>Livro</label><br>
      <select name="livro_id" required>
        @foreach($livros as $l)
          <option value="{{ $l->id }}" @selected(old('livro_id', $emprestimo->livro_id) == $l->id)>
            {{ $l->titulo }}
          </option>
        @endforeach
      </select>
    </div>

    <br>

    <div>
      <label>Nome do leitor</label><br>
      <input name="nome_leitor" value="{{ old('nome_leitor', $emprestimo->nome_leitor) }}" required>
    </div>

    <br>

    <div>
      <label>Telefone do leitor</label><br>
      <input name="telefone_leitor" value="{{ old('telefone_leitor', $emprestimo->telefone_leitor) }}" required>
    </div>

    <br>

    <div>
      <label>Data do empréstimo</label><br>
      <input type="date" name="data_emprestimo"
             value="{{ old('data_emprestimo', optional($emprestimo->data_emprestimo)->format('Y-m-d')) }}"
             required>
    </div>

    <br>

    <div>
      <label>Data prevista de devolução</label><br>
      <input type="date" name="data_prevista_devolucao"
             value="{{ old('data_prevista_devolucao', $emprestimo->data_prevista_devolucao ? $emprestimo->data_prevista_devolucao->format('Y-m-d') : '') }}">
    </div>

    <br>

    <div>
      <label>Data de devolução (marcar devolução)</label><br>
      <input type="date" name="data_devolucao"
             value="{{ old('data_devolucao', $emprestimo->data_devolucao ? $emprestimo->data_devolucao->format('Y-m-d') : '') }}">
      <small>Deixe em branco para manter “em aberto”.</small>
    </div>

    <br>

    <button type="submit">Atualizar</button>
    <a href="{{ route('emprestimos.index') }}">Voltar</a>
  </form>
</body>
</html>
