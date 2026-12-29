@extends('andu.layouts.app')
@section('title','Fiche individuelle')
@section('content')
<div class="page-heading"><div><a class="crumb" href="{{ route('andu.demo.index',$module) }}">{{ $meta['title'] }}</a><h1>{{ $module==='femmes'?($row['prenom'].' '.$row['name']):$row['name'] }}</h1><p>{{ $meta['singular'] }} · Fiche n°{{ $row['id'] }}</p></div><div class="d-flex gap-2 flex-wrap"><a class="btn btn-outline-secondary" href="{{ route('andu.demo.index',$module) }}">Retour</a><a class="btn btn-primary" href="{{ route('andu.demo.edit',[$module,$row['id']]) }}"><i class="bi bi-pencil me-1"></i>Modifier</a></div></div>
<section class="panel detail-panel">
    <div class="detail-identity"><span class="detail-avatar"><i class="bi bi-{{ $meta['icon'] }}"></i></span><div><h2>{{ $row['name'] }}</h2><span class="text-secondary">Référence #{{ $row['id'] }}</span></div></div>
    @foreach(collect($meta['fields'])->groupBy(fn($f)=>$f['group']??'Informations générales',true) as $group=>$fields)
        <h3 class="detail-title">{{ $group }}</h3><dl class="detail-grid">@foreach($fields as $key=>$field)<div><dt>{{ $field['label'] }}</dt><dd>@include('andu.partials.value')</dd></div>@endforeach</dl>
    @endforeach
    <div class="form-actions"><form method="POST" action="{{ route('andu.demo.destroy',[$module,$row['id']]) }}" data-confirm="Supprimer cette fiche fictive ?">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button></form></div>
</section>
@endsection
