@extends('andu.layouts.guest')

@section('content')

<div class="login-shell">

    <section class="login-brand">

        @include('andu.partials.brand')

        <div class="login-visual">
            <i class="bi bi-people-fill"></i>
        </div>

        <h1>ANDU JIGEEN KIIRAY</h1>

        <p>Union, solidarité et engagement des femmes.</p>

    </section>

    <section class="login-side">

        <div class="login-card">

            <h2>Bienvenue</h2>

            <p class="text-secondary">
                Connectez-vous à votre espace de gestion.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">

                @csrf

                <div class="mb-3">

                    <label class="form-label" for="email">
                        Adresse e-mail
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Votre adresse e-mail"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label" for="password">
                        Mot de passe
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Votre mot de passe"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-3">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Se connecter

                </button>

            </form>

        </div>

    </section>

</div>

@endsection