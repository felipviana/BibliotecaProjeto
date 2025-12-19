@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Empréstimos</h1>
    <a href="{{ route('emprestimos.create') }}" class="btn btn-primary">Novo empréstimo</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead>
          <tr>
            <th style="width:70px;">ID</th>
            <th>Livro</th>
            <th>Leitor</th>
            <th>Telefone</th>
            <th>Empréstimo</th>
            <th>Prev. devolução</th>
            <th>Devolução</th>
            <th>Funcionário</th>
            <th style="width:190px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($emprestimos as $e)
            <tr>
              <td>{{ $e->id }}</td>
              <td>{{ $e->livro?->titulo }}</td>
              <td>{{ $e->nome_leitor }}</td>
              <td>{{ $e->telefone_leitor }}</td>
              <td>{{ $e->data_emprestimo ? $e->data_emprestimo->format('d/m/Y') : '-' }}</td>
              <td>{{ $e->data_prevista_devolucao ? $e->data_prevista_devolucao->format('d/m/Y') : '-' }}</td>
              <td>
                @if($e->data_devolucao)
                  {{ $e->data_devolucao->format('d/m/Y') }}
                @else
                  <span class="badge badge-warning">Aberto</span>
                @endif
              </td>
              <td>{{ $e->funcionario?->name ?? '-' }}</td>
              <td>
                <a href="{{ route('emprestimos.edit', $e) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('emprestimos.destroy', $e) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir empréstimo?')">
                    Excluir
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="text-center p-4">Nenhum empréstimo cadastrado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
