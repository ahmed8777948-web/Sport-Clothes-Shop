<x-guest-layout>
<div class="auth-card">
    <div class="auth-brand">
        <h2>SPORT <span>CLOTHES</span></h2>
        <p>Confirm Your Password</p>
    </div>
    <p style="color:var(--muted);font-size:0.85rem;margin-bottom:1.5rem;text-align:center;">This is a secure area. Please confirm your password before continuing.</p>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="sp-label">Password</label>
            <input id="password" type="password" name="password" class="sp-input" required autocomplete="current-password" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <button type="submit" class="btn-sp-primary w-100" style="justify-content:center;padding:0.8rem;">Confirm</button>
    </form>
</div>
</x-guest-layout>
