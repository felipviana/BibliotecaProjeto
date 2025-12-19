<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Novo Empréstimo</title>
</head>
<body>
  <h1>Novo Empréstimo</h1>

  @if($errors->any())
    <ul>
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('emprestimos.store') }}">
    @csrf

    <div>
      <label>Livro</label><br>
      <select name="livro_id" required>
        <option value="">Selecione...</option>
        @foreach($livros as $l)
          <option value="{{ $l->id }}" @selected(old('livro_id') == $l->id)>
            {{ $l->titulo }}
          </option>
        @endforeach
      </select>
    </div>

    <br>

    <div>
      <label>Nome do leitor</label><br>
      <input name="nome_leitor" value="{{ old('nome_leitor') }}" required>
    </div>

    <br>

    <div>
      <label>Telefone do leitor</label><br>
      <input name="telefone_leitor" value="{{ old('telefone_leitor') }}" required>
    </div>

    <br>

    <div>
      <label>Data do empréstimo</label><br>
      <input type="date" name="data_emprestimo" value="{{ old('data_emprestimo', date('Y-m-d')) }}" required>
    </div>

    <br>

    <div>
      <label>Data prevista de devolução</label><br>
      <input type="date" name="data_prevista_devolucao" value="{{ old('data_prevista_devolucao') }}">
    </div>

    <br>

    <button type="submit">Salvar</button>
    <a href="{{ route('emprestimos.index') }}">Voltar</a>
  </form>
</body>
</html>
