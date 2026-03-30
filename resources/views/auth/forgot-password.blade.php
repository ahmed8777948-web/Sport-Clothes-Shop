<x-guest-layout>
<div class="auth-card">
  <div class="auth-brand">
    <h2>SPORT <span>CLOTHES</span></h2>
    <p>Reset Your Password</p>
  </div>
  <x-auth-session-status class="mb-3" :status="session('status')" />
  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-4">
      <label class="sp-label">Email Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}"
        class="sp-input" required autofocus placeholder="your@email.com">
      <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>
    <button type="submit" class="btn-sp-primary w-100" style="justify-content:center;padding:0.8rem;">Send Reset Link</button>
    <p style="text-align:center;margin-top:1rem;color:#555;font-size:0.85rem;">
      <a href="{{ route('login') }}" style="color:var(--red);text-decoration:none;">&#8592; Back to Login</a>
    </p>
  </form>
</div>
</x-guest-layout>

