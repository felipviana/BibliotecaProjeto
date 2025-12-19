@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 m-0">Funcionários</h1>
    <a href="{{ route('funcionarios.create') }}" class="btn btn-primary">Novo funcionário</a>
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
            <th>Nome</th>
            <th>E-mail</th>
            <th style="width:160px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($funcionarios as $f)
            <tr>
              <td>{{ $f->id }}</td>
              <td>{{ $f->name }}</td>
              <td>{{ $f->email }}</td>
              <td>
                <a href="{{ route('funcionarios.edit', $f) }}" class="btn btn-sm btn-warning">Editar</a>

                <form action="{{ route('funcionarios.destroy', $f) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir funcionário?')">
                    Excluir
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center p-4">Nenhum funcionário cadastrado.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
