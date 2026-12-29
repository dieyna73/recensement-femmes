@extends('andu.layouts.app')
@section('title','Rapports')
@section('content')
<div class="page-heading"><div><a class="crumb" href="{{ route('andu.demo.dashboard') }}">Accueil</a><h1>Rapports et statistiques</h1><p>Données agrégées du jeu de démonstration</p></div><div class="d-flex gap-2 flex-wrap"><a class="btn btn-outline-primary" href="{{ route('andu.demo.export',request()->only(['region_id','statut','q'])) }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV</a><button class="btn btn-primary" data-print><i class="bi bi-printer me-1"></i>Imprimer / PDF</button></div></div>
<section class="panel mb-3"><form method="GET" class="filter-grid"><div><label for="region_id" class="form-label">Région</label><select class="form-select" id="region_id" name="region_id"><option value="">Toutes</option>@foreach($data['regions'] as $r)<option value="{{ $r['id'] }}" @selected((string)request('region_id')===(string)$r['id'])>{{ $r['name'] }}</option>@endforeach</select></div><div><label for="statut" class="form-label">Statut des fiches</label><select class="form-select" id="statut" name="statut"><option value="">Tous</option>@foreach(['Validée','En attente','À vérifier'] as $s)<option @selected(request('statut')===$s)>{{ $s }}</option>@endforeach</select></div><div class="d-flex align-items-end gap-2"><button class="btn btn-primary">Appliquer</button><a href="{{ route('andu.demo.reports') }}" class="btn btn-outline-secondary">Effacer</a></div></form></section>
<div class="kpi-grid report-kpis"><div class="kpi blue"><span class="kpi-icon"><i class="bi bi-people"></i></span><span><small>Fiches sélectionnées</small><strong>{{ $total }}</strong></span></div>@foreach($stats['status'] as $label=>$n)<div class="kpi teal"><span><small>{{ $label }}</small><strong>{{ $n }}</strong></span></div>@endforeach</div>
<div class="dashboard-grid">
    <section class="panel span-2"><div class="panel-head"><h2>Répartition régionale</h2></div><div class="chart tall"><canvas id="regionsChart" role="img" aria-label="Répartition régionale"></canvas></div></section>
    <section class="panel"><div class="panel-head"><h2>Statuts</h2></div><div class="chart"><canvas id="statusChart" role="img" aria-label="Statuts"></canvas></div></section>
    <section class="panel full"><div class="panel-head"><h2>Effectifs par région</h2></div><div class="table-responsive"><table class="table"><thead><tr><th>Région</th><th class="text-end">Effectif fictif</th></tr></thead><tbody>@foreach($stats['regions'] as $name=>$count)<tr><td>{{ $name }}</td><td class="text-end">{{ $count }}</td></tr>@endforeach</tbody><tfoot><tr><th>Total</th><th class="text-end">{{ $total }}</th></tr></tfoot></table></div></section>
</div>
<form method="POST" action="{{ route('andu.demo.reset') }}" class="mt-4" data-confirm="Réinitialiser toutes les modifications de cette démonstration ?">@csrf<button class="btn btn-outline-danger btn-sm">Réinitialiser les données démo</button></form>
@endsection
@push('scripts')
<script id="andu-stats" type="application/json">@json($stats, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)</script>
@endpush
