@extends('andu.layouts.app')
@section('title',$meta['title'])
@section('content')
<div class="page-heading"><div><a class="crumb" href="{{ route('andu.demo.dashboard') }}">Accueil</a><span class="crumb"> / Gestion</span><h1>{{ $meta['title'] }}</h1><p>{{ $items->total() }} fiche(s) de démonstration</p></div><a class="btn btn-primary" href="{{ route('andu.demo.create',$module) }}"><i class="bi bi-plus-lg me-2"></i>Ajouter</a></div>
<section class="panel">
    <form method="GET" class="filter-grid mb-4">
        <div><label for="q" class="form-label">Rechercher</label><input id="q" name="q" type="search" class="form-control" value="{{ request('q') }}" placeholder="Nom, territoire…"></div>
        @if($module==='femmes')
            <div><label class="form-label" for="region_id">Région</label><select id="region_id" name="region_id" class="form-select"><option value="">Toutes</option>@foreach($data['regions'] as $r)<option value="{{ $r['id'] }}" @selected((string)request('region_id')===(string)$r['id'])>{{ $r['name'] }}</option>@endforeach</select></div>
            <div><label for="statut" class="form-label">Statut</label><select id="statut" name="statut" class="form-select"><option value="">Tous</option>@foreach(['Validée','En attente','À vérifier'] as $s)<option @selected(request('statut')===$s)>{{ $s }}</option>@endforeach</select></div>
        @endif
        <div class="d-flex gap-2 align-items-end"><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Filtrer</button><a class="btn btn-outline-secondary" href="{{ route('andu.demo.index',$module) }}">Effacer</a></div>
    </form>
    @php($columns=$module==='femmes'?['prenom','name','region_id','commune_id','statut']:array_keys($meta['fields']))
    <div class="table-responsive">
        <table class="table align-middle records-table">
            <thead><tr><th>Réf.</th>@foreach($columns as $key)<th>{{ $meta['fields'][$key]['label'] }}</th>@endforeach<th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($items as $row)
                <tr><td><span class="ref">#{{ $row['id'] }}</span></td>@foreach($columns as $key)<td>@include('andu.partials.value',['field'=>$meta['fields'][$key]])</td>@endforeach
                    <td><div class="actions"><a class="btn btn-sm btn-light" href="{{ route('andu.demo.show',[$module,$row['id']]) }}" title="Consulter" aria-label="Consulter"><i class="bi bi-eye"></i></a><a class="btn btn-sm btn-light" href="{{ route('andu.demo.edit',[$module,$row['id']]) }}" title="Modifier" aria-label="Modifier"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('andu.demo.destroy',[$module,$row['id']]) }}" data-confirm="Supprimer cette fiche fictive ?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Supprimer" aria-label="Supprimer"><i class="bi bi-trash"></i></button></form></div></td>
                </tr>
            @empty<tr><td colspan="{{ count($columns)+2 }}" class="text-center py-5 text-secondary">Aucun résultat.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap"><small class="text-secondary">{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} sur {{ $items->total() }}</small>{{ $items->links('pagination::bootstrap-5') }}</div>
</section>
@endsection
