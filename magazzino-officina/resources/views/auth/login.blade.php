<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accedi — MECNA Magazzino</title>
<link rel="stylesheet" href="{{ asset('css/mecna.css') }}">
<style>
.login-wrap {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg);
  padding: 20px;
}
.login-card {
  background: var(--surface1);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 40px;
  width: 100%;
  max-width: 400px;
  box-shadow: var(--shadow-lg);
}
.login-logo { text-align: center; margin-bottom: 32px; }
.login-logo .logo {
  font-size: 2rem;
  font-weight: 900;
  font-family: var(--font-mono);
  color: var(--accent);
  letter-spacing: 0.15em;
}
.login-logo .sub {
  font-size: 0.75rem;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.12em;
  margin-top: 4px;
}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo">MECNA</div>
      <div class="sub">Gestione Magazzino</div>
    </div>

    @if (session('status'))
    <div class="flash info" style="margin-bottom:16px;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="form-group" style="margin-bottom:16px;">
        <label class="form-label" for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control"
               value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <div class="form-group" style="margin-bottom:20px;">
        <label class="form-label" for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control"
               required autocomplete="current-password">
        @error('password') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:0.85rem;color:var(--text-muted);">
          <input type="checkbox" name="remember" style="accent-color:var(--accent);">
          Ricordami
        </label>
        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" style="font-size:0.82rem;color:var(--text-muted);">Password dimenticata?</a>
        @endif
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
        Accedi →
      </button>
    </form>
  </div>
</div>
</body>
</html>
