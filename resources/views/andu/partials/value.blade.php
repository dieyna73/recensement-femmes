@php($value=$row[$key]??null)
@if(isset($field['ref']))
    {{ $data[$field['ref']][$value]['name'] ?? '—' }}
@elseif($key==='statut' && $value)
    <span @class(['state-pill','state-success'=>in_array($value,['Validée','Actif']),'state-warning'=>$value==='En attente','state-neutral'=>!in_array($value,['Validée','Actif','En attente'])])>{{ $value }}</span>
@else
    {{ $value!==null && $value!=='' ? $value : '—' }}
@endif
