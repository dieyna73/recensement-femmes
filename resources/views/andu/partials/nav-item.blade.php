<a href="{{ route('andu.demo.index',$m) }}" @class(['nav-item','active'=>request()->route('module')===$m && !($m==='femmes' && request()->routeIs('andu.demo.create'))])>
    <i class="bi bi-{{ $modules[$m]['icon'] }}"></i> {{ $modules[$m]['title'] }}
</a>
