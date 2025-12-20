@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Livros</h1>
    <a href="{{ route('livros.create') }}" class="btn btn-primary">Novo livro</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  @if(session('erro'))
    <div class="alert alert-danger">{{ session('erro') }}</div>
  @endif

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead>
          <tr>
            <th style="width:90px;">ID</th>
            <th>Título</th>
            <th>Autor</th>
            <th style="width:110px;">Estoque</th>
            <th style="width:180px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($livros as $l)
            <tr>
              <td>{{ $l->id }}</td>
              <td>{{ $l->titulo }}</td>
              <td>{{ $l->autor?->nome }}</td>
              <td>{{ $l->estoque }}</td>
              <td>
                <a href="{{ route('livros.edit', $l) }}" class="btn btn-sm btn-warning">Editar</a>

                <form action="{{ route('livros.destroy', $l) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir livro?')">
                    Excluir
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center p-4">Nenhum livro cadastrado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection