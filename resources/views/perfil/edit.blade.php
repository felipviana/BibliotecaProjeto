@extends('layouts.admin-app')

@section('content')
<div class="container-fluid">
  <h1 class="h4 mb-3">Meu Perfil</h1>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  @if(session('erro'))
    <div class="alert alert-danger">{{ session('erro') }}</div>
  @endif

  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header"><strong>Foto de perfil</strong></div>

        <div class="card-body">
          <div class="mb-3">
            <img
              src="{{ auth()->user()->foto_url }}"
              style="height:90px;width:90px;object-fit:cover;border-radius:50%;"
              alt="Foto de perfil"
            >
          </div>

          <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
            {{-- FORM: atualizar foto --}}
            <form action="{{ route('perfil.foto') }}" method="POST" enctype="multipart/form-data"
                  class="d-flex flex-wrap align-items-center" style="gap: 10px;">
              @csrf

              <div class="form-group mb-0">
                <input type="file" name="foto" class="form-control">
                @error('foto')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>

              <button class="btn btn-primary" type="submit">Atualizar foto</button>
            </form>

            <form action="{{ route('perfil.foto.destroy') }}" method="POST"
                  onsubmit="return confirm('Remover sua foto de perfil?')">
              @csrf
              @method('DELETE')

              <button class="btn btn-outline-danger" type="submit">Remover foto</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card">
        <div class="card-header"><strong>Alterar senha</strong></div>

        <div class="card-body">
          <form action="{{ route('perfil.senha') }}" method="POST">
            @csrf

            <div class="form-group">
              <label>Senha atual</label>
              <input type="password" name="senha_atual" class="form-control" required>
              @error('senha_atual')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <div class="form-group mt-2">
              <label>Nova senha</label>
              <input type="password" name="senha" class="form-control" required>
              @error('senha')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <div class="form-group mt-2">
              <label>Confirmar nova senha</label>
              <input type="password" name="senha_confirmation" class="form-control" required>
            </div>

            <button class="btn btn-warning mt-3" type="submit">Alterar senha</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
