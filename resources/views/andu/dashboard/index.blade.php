@extends('andu.layouts.app')
@section('title','Tableau de bord')
@section('content')
<div class="hero">
    <div><span class="hero-caption">TABLEAU DE BORD NATIONAL</span><h1>{{ config('andu_demo.name') }}</h1><p>{{ config('andu_demo.slogan') }}</p><a class="btn btn-light mt-2" href="{{ route('andu.demo.create','femmes') }}"><i class="bi bi-person-plus me-2"></i>Nouveau recensement</a></div>
    <div class="hero-art" aria-hidden="true"><i class="bi bi-people-fill"></i><span></span></div>
</div>
<div class="kpi-grid">
    @foreach([['femmes','Femmes recensées','person-heart','blue'],['regions','Régions','geo-alt','teal'],['departements','Départements démo','buildings','gold'],['communes','Communes démo','houses','green'],['arrondissements','Arrondissements démo','diagram-3','blue'],['quartiers','Quartiers / villages démo','house-door','teal'],['organisations','Organisations démo','people','gold'],['utilisateurs','Utilisateurs démo','person-gear','green']] as [$key,$label,$icon,$color])
        <a class="kpi {{ $color }}" href="{{ route('andu.demo.index',$key) }}"><span class="kpi-icon"><i class="bi bi-{{ $icon }}"></i></span><span><small>{{ $label }}</small><strong>{{ number_format(count($data[$key]),0,',',' ') }}</strong></span></a>
    @endforeach
</div>
<div class="dashboard-grid">
    <section class="panel span-2"><div class="panel-head"><div><h2>Répartition par région</h2><p>Effectifs fictifs des fiches enregistrées</p></div><a class="btn btn-sm btn-outline-primary" href="{{ route('andu.demo.reports') }}">Rapport</a></div><div class="chart tall"><canvas id="regionsChart" aria-label="Effectifs fictifs par région" role="img"></canvas></div></section>
    <section class="panel"><div class="panel-head"><div><h2>Statut des fiches</h2><p>Qualité du jeu de données</p></div></div><div class="chart"><canvas id="statusChart" aria-label="Statut des fiches" role="img"></canvas></div><div class="metric-list">@foreach($stats['status'] as $label=>$count)<div><span>{{ $label }}</span><strong>{{ $count }}</strong></div>@endforeach</div></section>
    <section class="panel span-2"><div class="panel-head"><div><h2>Évolution des inscriptions</h2><p>Six derniers mois, données démo</p></div></div><div class="chart"><canvas id="trendChart" aria-label="Évolution mensuelle" role="img"></canvas></div></section>
    <section class="panel"><div class="panel-head"><div><h2>Tranches d’âge</h2><p>Profils de démonstration</p></div></div><div class="chart"><canvas id="ageChart" aria-label="Tranches d’âge" role="img"></canvas></div></section>
    <section class="panel full"><div class="panel-head"><div><h2>Dernières inscriptions</h2><p>Activité de la session</p></div><a class="btn btn-sm btn-outline-primary" href="{{ route('andu.demo.index','femmes') }}">Toutes les fiches</a></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nom</th><th>Région</th><th>Commune</th><th>Statut</th><th></th></tr></thead><tbody>
        @forelse($recent as $row)<tr><td><strong>{{ $row['prenom'] }} {{ $row['name'] }}</strong></td><td>{{ $data['regions'][$row['region_id']]['name']??'—' }}</td><td>{{ $data['communes'][$row['commune_id']]['name']??'—' }}</td><td>@include('andu.partials.value',['key'=>'statut','field'=>[]])</td><td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('andu.demo.show',['femmes',$row['id']]) }}" aria-label="Voir la fiche"><i class="bi bi-eye"></i></a></td></tr>@empty<tr><td colspan="5">Aucune fiche enregistrée.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
@push('scripts')
<script id="andu-stats" type="application/json">@json($stats, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)</script>
@endpush
