<header class="topbar">

    <div class="d-flex align-items-center gap-3">

        <button class="btn btn-outline-secondary d-lg-none"
                id="sidebarToggle"
                aria-label="Ouvrir le menu"
                aria-controls="sidebar"
                aria-expanded="false">

            <i class="bi bi-list"></i>

        </button>

        <span class="flag">
            <i></i>
            <i>★</i>
            <i></i>
        </span>

        <div class="top-title">

            <strong>ANDU JIGEEN KIIRAY</strong>

            <small>
                Union, solidarité et engagement des femmes.
            </small>

        </div>

    </div>

    <div class="d-flex align-items-center gap-3">

        <span class="top-date d-none d-md-inline">
            <i class="bi bi-calendar3"></i>
            {{ now()->format('d/m/Y') }}
        </span>

        <span class="avatar">
            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
        </span>

        <div class="dropdown">

            <button class="btn btn-light dropdown-toggle"
                    data-bs-toggle="dropdown">

                {{ auth()->user()->name }}

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li class="px-3 py-2">

                    <strong>{{ auth()->user()->name }}</strong>

                    @foreach(auth()->user()->getRoleNames() as $role)

                        <small class="d-block text-secondary">
                            {{ ucfirst(str_replace('-', ' ', $role)) }}
                        </small>

                    @endforeach

                </li>

                <li><hr class="dropdown-divider"></li>

                <li>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="dropdown-item text-danger">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Se déconnecter

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>

</header>