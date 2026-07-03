<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/dashboard') }}">EL&nbsp;Portal</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                @if (Route::has('entities.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('entities.*') ? 'active' : '' }}" href="{{ route('entities.index') }}">
                            <i class="bi bi-building"></i> Entities
                        </a>
                    </li>
                @endif
                @if (Route::has('persons.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('persons.*') ? 'active' : '' }}" href="{{ route('persons.index') }}">
                            <i class="bi bi-people"></i> People
                        </a>
                    </li>
                @endif
                @if (Route::has('products.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-box-seam"></i> Products
                        </a>
                    </li>
                @endif
                @if (Route::has('amc.tracker'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('amc.*') ? 'active' : '' }}" href="{{ route('amc.tracker') }}">
                            <i class="bi bi-calendar-check"></i> AMC Tracker
                        </a>
                    </li>
                @endif
            </ul>

            @if (Route::has('search'))
                <div id="global-search-wrapper" class="me-lg-3 my-2 my-lg-0" style="min-width: 260px;">
                    <input type="text" id="global-search" class="form-control" autocomplete="off"
                           placeholder="Search customers, people, phone...">
                    <div id="global-search-results" class="list-group search-dropdown shadow d-none"></div>
                </div>
            @endif

            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()?->name }}
                        <span class="badge bg-secondary ms-1">{{ Auth::user()?->getRoleNames()->first() ?? 'No role' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Log Out</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if (Route::has('search'))
    @push('scripts')
    <script>
        (function () {
            const input = document.getElementById('global-search');
            const box = document.getElementById('global-search-results');
            if (!input || !box) return;

            const searchUrl = @json(route('search'));
            let timer = null;
            let activeIndex = -1;

            const typeColor = { Entity: 'bg-primary', Person: 'bg-success', Branch: 'bg-info text-dark' };

            function hide() { box.classList.add('d-none'); box.innerHTML = ''; activeIndex = -1; }

            function render(items) {
                if (!items.length) {
                    box.innerHTML = '<div class="list-group-item text-muted small">No matches found.</div>';
                    box.classList.remove('d-none');
                    return;
                }
                box.innerHTML = items.map(function (r) {
                    const badge = typeColor[r.type] || 'bg-secondary';
                    return '<a href="' + r.url + '" class="list-group-item list-group-item-action">'
                        + '<div class="d-flex justify-content-between align-items-center">'
                        + '<span class="fw-semibold">' + escapeHtml(r.label) + '</span>'
                        + '<span class="badge ' + badge + '">' + r.type + '</span></div>'
                        + (r.sub ? '<small class="text-muted">' + escapeHtml(r.sub) + '</small>' : '')
                        + '</a>';
                }).join('');
                box.classList.remove('d-none');
                activeIndex = -1;
            }

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                });
            }

            input.addEventListener('input', function () {
                const q = input.value.trim();
                clearTimeout(timer);
                if (q.length < 2) { hide(); return; }
                timer = setTimeout(function () {
                    fetch(searchUrl + '?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (r) { return r.json(); })
                        .then(render)
                        .catch(hide);
                }, 300);
            });

            input.addEventListener('keydown', function (e) {
                const items = box.querySelectorAll('a.list-group-item');
                if (!items.length) return;
                if (e.key === 'ArrowDown') { e.preventDefault(); activeIndex = (activeIndex + 1) % items.length; }
                else if (e.key === 'ArrowUp') { e.preventDefault(); activeIndex = (activeIndex - 1 + items.length) % items.length; }
                else if (e.key === 'Enter') { if (activeIndex >= 0) { e.preventDefault(); window.location = items[activeIndex].href; } return; }
                else if (e.key === 'Escape') { hide(); return; }
                items.forEach(function (el, i) { el.classList.toggle('active', i === activeIndex); });
            });

            document.addEventListener('click', function (e) {
                if (!document.getElementById('global-search-wrapper').contains(e.target)) hide();
            });
        })();
    </script>
    @endpush
@endif
