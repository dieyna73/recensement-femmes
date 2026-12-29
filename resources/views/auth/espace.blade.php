@extends('andu.layouts.guest')

@section('content')

<div class="container py-5">

    <div class="card shadow-sm border-0">

        <div class="card-body p-5">

            <h2>ANDU JIGEEN KIIRAY</h2>

            <p class="text-secondary">
                Union, solidarité et engagement des femmes.
            </p>

            <hr>

            <h3>
                Bienvenue {{ auth()->user()->name }}
            </h3>

            <div class="alert alert-success mt-3">
                Votre connexion a réussi.
                Votre compte est actif.
            </div>

            <p>
                <strong>Adresse e-mail :</strong>
                {{ auth()->user()->email }}
            </p>

            <p>
    <strong>Rôle :</strong>

    @foreach(auth()->user()->getRoleNames() as $role)
        <span class="badge bg-primary">
            {{ ucfirst(str_replace('-', ' ', $role)) }}
        </span>
    @endforeach
</p>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    Se déconnecter
                </button>

            </form>

        </div>

    </div>

</div>

@endsection