@extends('andu.layouts.app')
@section('title',($id?'Modifier':'Ajouter').' — '.$meta['title'])
@section('content')
<div class="page-heading"><div><a class="crumb" href="{{ route('andu.demo.index',$module) }}">{{ $meta['title'] }}</a><h1>{{ $id?'Modifier la fiche':($module==='femmes'?'Nouveau recensement':'Ajouter une fiche') }}</h1><p>{{ $meta['singular'] }} · Champs obligatoires marqués *</p></div><a class="btn btn-outline-secondary" href="{{ route('andu.demo.index',$module) }}"><i class="bi bi-arrow-left me-1"></i>Retour</a></div>
<form class="panel entry-form" method="POST" action="{{ $id?route('andu.demo.update',[$module,$id]):route('andu.demo.store',$module) }}" data-cascade>
    @csrf
    @if($id) @method('PUT') @endif
    @foreach(collect($meta['fields'])->groupBy(fn($f)=>$f['group']??'Informations générales',true) as $group=>$fields)
        <section class="form-section"><h2>{{ $group }}</h2><div class="row g-3">
            @foreach($fields as $key=>$field)
                @php($value=old($key,$row[$key]??''))
                <div @class(['col-12','col-md-6'=>($field['type']??'')!=='textarea'])>
                    <label class="form-label" for="{{ $key }}">{{ $field['label'] }} @if(!empty($field['required']))<span class="required">*</span>@endif</label>
                    @if(isset($field['ref']))
                        <select id="{{ $key }}" name="{{ $key }}" @class(['form-select','is-invalid'=>$errors->has($key)]) @if(!empty($field['required'])) required @endif @if(isset($field['parent'])) data-parent="{{ $field['parent'] }}" @endif>
                            <option value="">Sélectionner</option>
                            @foreach($data[$field['ref']] as $option)
                                <option value="{{ $option['id'] }}" @if(isset($field['parent'])) data-parent-value="{{ $option[$field['parent']]??'' }}" @endif @selected((string)$value===(string)$option['id'])>{{ $option['name'] }}</option>
                            @endforeach
                        </select>
                    @elseif(isset($field['options']))
                        <select id="{{ $key }}" name="{{ $key }}" @class(['form-select','is-invalid'=>$errors->has($key)]) @if(!empty($field['required'])) required @endif><option value="">Sélectionner</option>@foreach($field['options'] as $opt)<option @selected($value===$opt)>{{ $opt }}</option>@endforeach</select>
                    @elseif(($field['type']??'')==='textarea')
                        <textarea id="{{ $key }}" name="{{ $key }}" @class(['form-control','is-invalid'=>$errors->has($key)]) rows="4" maxlength="1000" @if(!empty($field['required'])) required @endif>{{ $value }}</textarea>
                    @else
                        <input id="{{ $key }}" name="{{ $key }}" type="{{ $field['type']??'text' }}" @class(['form-control','is-invalid'=>$errors->has($key)]) value="{{ $value }}" maxlength="180" @if(($field['type']??'')==='date') max="{{ now()->format('Y-m-d') }}" @endif @if(!empty($field['required'])) required @endif>
                    @endif
                    @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div></section>
    @endforeach
    <div class="form-actions"><a class="btn btn-outline-secondary" href="{{ route('andu.demo.index',$module) }}">Annuler</a><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $id?'Enregistrer les modifications':'Enregistrer la fiche' }}</button></div>
</form>
@endsection
