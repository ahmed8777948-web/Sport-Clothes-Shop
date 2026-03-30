<x-guest-layout>
<div class="auth-card">
  <div class="auth-brand">
    <h2>SPORT <span>CLOTHES</span></h2>
    <p>Create Your Account</p>
  </div>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
      <label class="sp-label">Full Name</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}"
        class="sp-input" required autofocus placeholder="Your name">
      <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>
    <div class="mb-3">
      <label class="sp-label">Email Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}"
        class="sp-input" required placeholder="your@email.com">
      <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>
    <div class="mb-3">
      <label class="sp-label">Password</label>
      <input id="password" type="password" name="password"
        class="sp-input" required placeholder="••••••••">
      <x-input-error :messages="$errors->get('password')" class="mt-1" />
    </div>
    <div class="mb-4">
      <label class="sp-label">Confirm Password</label>
      <input id="password_confirmation" type="password" name="password_confirmation"
        class="sp-input" required placeholder="••••••••">
      <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
    </div>
    <button type="submit" class="btn-sp-primary w-100" style="justify-content:center;padding:0.8rem;">Create Account</button>
    <p style="text-align:center;margin-top:1rem;color:#555;font-size:0.85rem;">
      Already registered? <a href="{{ route('login') }}" style="color:var(--red);text-decoration:none;">Sign In</a>
    </p>
  </form>
</div>
</x-guest-layout>

