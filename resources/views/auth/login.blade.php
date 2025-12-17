<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>

  @if($errors->any())
    <ul>
      @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  @endif

  <form method="POST" action="/login">
    @csrf

    <div>
      <label>E-mail</label>
      <input type="email" name="email" value="{{ old('email') }}" required>
    </div>

    <div>
      <label>Senha</label>
      <input type="password" name="password" required>
    </div>

    <button type="submit">Entrar</button>
  </form>
</body>
</html>