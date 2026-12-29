@extends('andu.layouts.guest')
@section('content')
<div class="login-shell">
    <section class="login-brand">
        @include('andu.partials.brand')
        <div class="login-visual"><i class="bi bi-people-fill"></i><span class="orbit one"></span><span class="orbit two"></span></div>
        <h1>Ensemble, donnons une voix aux femmes.</h1>
        <p>Une plateforme pour le recensement et le suivi territorial des femmes du Sénégal.</p>
    </section>
    <section class="login-side">
        <div class="login-card">
            <span class="demo-tag"><i class="bi bi-info-circle"></i> DÉMONSTRATION</span>
            <h2>Bienvenue</h2><p class="text-secondary">Découvrez votre espace de gestion.</p>
            <form method="POST" action="{{ route('andu.demo.enter') }}">
                @csrf
                <label class="form-label" for="demo-email">Compte de démonstration</label>
                <input class="form-control mb-3" id="demo-email" value="agent@example.test" readonly>
                <div class="demo-notice mb-4"><i class="bi bi-shield-exclamation"></i><span>Aucun mot de passe n’est demandé. Cette page ne fournit pas une authentification réelle.</span></div>
                <button class="btn btn-primary w-100 py-3">Accéder à la démonstration <i class="bi bi-arrow-right ms-2"></i></button>
            </form>
        </div>
    </section>
</div>
@endsection
