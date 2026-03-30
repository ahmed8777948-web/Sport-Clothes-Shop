<x-guest-layout>
<div class="auth-card">
  <div class="auth-brand">
    <h2>SPORT <span>CLOTHES</span></h2>
    <p>Official Club Sportswear</p>
  </div>
  <x-auth-session-status class="mb-3" :status="session('status')" />
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
      <label class="sp-label">Email Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}"
        class="sp-input" required autofocus placeholder="your@email.com">
      <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>
    <div class="mb-3">
      <label class="sp-label">Password</label>
      <input id="password" type="password" name="password"
        class="sp-input" required placeholder="••••••••">
      <x-input-error :messages="$errors->get('password')" class="mt-1" />
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <label style="color:#666;font-size:0.85rem;cursor:pointer;display:flex;align-items:center;gap:6px;">
        <input type="checkbox" name="remember" style="accent-color:var(--red);"> Remember me
      </label>
      @if (Route::has('password.request'))
      <a href="{{ route('password.request') }}" style="color:var(--red);font-size:0.85rem;text-decoration:none;">Forgot password?</a>
      @endif
    </div>
    <button type="submit" class="btn-sp-primary w-100" style="justify-content:center;padding:0.8rem;">Sign In</button>
    <p style="text-align:center;margin-top:1rem;color:#555;font-size:0.85rem;">
      No account? <a href="{{ route('register') }}" style="color:var(--red);text-decoration:none;">Register</a>
    </p>
  </form>
</div>
</x-guest-layout>

