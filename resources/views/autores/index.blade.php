@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Autores</h1>
    <a href="{{ route('autores.create') }}" class="btn btn-primary">Novo autor</a>
  </div>

   @if(session('erro'))
  <div class="alert alert-danger">{{ session('erro') }}</div>
  @endif

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="card">
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead>
          <tr>
            <th style="width:90px;">ID</th>
            <th>Nome</th>
            <th style="width:180px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($autores as $a)
            <tr>
              <td>{{ $a->id }}</td>
              <td>{{ $a->nome }}</td>
              <td>
                <a href="{{ route('autores.edit', $a) }}" class="btn btn-sm btn-warning">Editar</a>

                <form action="{{ route('autores.destroy', $a) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir autor?')">
                    Excluir
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center p-4">Nenhum autor cadastrado.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection