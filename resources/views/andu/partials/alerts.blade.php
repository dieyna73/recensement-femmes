<div class="demo-notice"><i class="bi bi-info-circle-fill"></i><span><strong>Démonstration.</strong> Ne saisissez aucune donnée personnelle réelle. Les changements restent dans cette session Laravel.</span></div>
@if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger" role="alert"><strong>Veuillez vérifier les informations.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
