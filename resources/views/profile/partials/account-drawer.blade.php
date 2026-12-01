<div class="account-drawer" id="account-drawer" aria-hidden="false">
    <button class="account-drawer-backdrop" type="button" tabindex="-1" aria-label="Tutup menu akun"></button>
    <aside class="account-sidebar" id="account-drawer-panel" aria-label="Navigasi akun">
        <button class="account-drawer-close" type="button" aria-label="Tutup menu akun">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
        <div class="sidebar-user">
            <div class="sidebar-avatar" aria-hidden="true">{{ strtoupper(substr($user->username, 0, 2)) }}</div>
            <strong>{{ $user->username }}</strong>
            <span>{{ $user->email }}</span>
        </div>

        <nav class="account-nav" aria-label="Navigasi akun">
            <a href="{{ route('home') }}#">
                <i data-lucide="house" aria-hidden="true"></i>
                Beranda
            </a>

            @if ($user->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">
                    <i data-lucide="shield-check" aria-hidden="true"></i>
                    Dashboard admin
                </a>
            @endif

            <a href="{{ route('profile') }}" @if ($activeSection === 'profile') aria-current="page" @endif>
                <i data-lucide="user" aria-hidden="true"></i>
                Profil saya
            </a>

            @if ($user->role === 'customer')
                <a href="{{ route('cart.index') }}" @if (($activeSection ?? null) === 'cart') aria-current="page" @endif>
                    <i data-lucide="shopping-cart" aria-hidden="true"></i>
                    Keranjang
                </a>
                <a href="{{ route('wishlist.index') }}" @if ($activeSection === 'wishlist') aria-current="page" @endif>
                    <i data-lucide="heart" aria-hidden="true"></i>
                    Wishlist
                </a>
            @endif

            <a href="{{ route('home') }}">
                <i data-lucide="shopping-bag" aria-hidden="true"></i>
                Pesanan
            </a>
            @if ($user->role === 'customer')
                <a href="{{ route('addresses.index') }}" @if (($activeSection ?? null) === 'addresses') aria-current="page" @endif>
                    <i data-lucide="map-pin" aria-hidden="true"></i>
                    Alamat Saya
                </a>
            @endif
            <form class="account-nav-form" method="POST" action="{{ route('logout') }}"
                onsubmit="return confirm('Apakah kamu yakin ingin logout?')">
                @csrf
                <button class="account-nav-button" type="submit">
                    <i data-lucide="log-out" aria-hidden="true"></i>
                    Keluar
                </button>
            </form>
        </nav>
    </aside>
</div>
<script>
    const accountDrawer = document.querySelector('#account-drawer');
    const accountDrawerPanel = document.querySelector('#account-drawer-panel');
    const accountDrawerToggle = document.querySelector('.account-drawer-toggle');
    const accountDrawerClose = document.querySelector('.account-drawer-close');
    const accountDrawerBackdrop = document.querySelector('.account-drawer-backdrop');
    const isDesktopAccountSidebar = () => window.matchMedia('(min-width: 901px)').matches;

    if (!isDesktopAccountSidebar()) {
        accountDrawer.setAttribute('aria-hidden', 'true');
    } else {
        accountDrawerToggle.setAttribute('aria-expanded', 'true');
    }

    const closeAccountDrawer = () => {
        accountDrawer.classList.remove('is-open');
        accountDrawer.setAttribute('aria-hidden', 'true');
        accountDrawerPanel.removeAttribute('role');
        accountDrawerPanel.removeAttribute('aria-modal');
        accountDrawerToggle.setAttribute('aria-expanded', 'false');
        accountDrawerToggle.setAttribute('aria-label', 'Buka menu akun');
        accountDrawerToggle.setAttribute('title', 'Buka menu akun');
        document.body.classList.remove('account-drawer-open');
        accountDrawerToggle.focus();
    };

    accountDrawerToggle.addEventListener('click', () => {
        if (isDesktopAccountSidebar()) {
            const isCollapsed = accountDrawer.classList.toggle('is-collapsed');
            accountDrawer.setAttribute('aria-hidden', String(isCollapsed));
            accountDrawerToggle.setAttribute('aria-expanded', String(!isCollapsed));
            accountDrawerToggle.setAttribute('aria-label', isCollapsed ? 'Buka menu akun' : 'Tutup menu akun');
            accountDrawerToggle.setAttribute('title', isCollapsed ? 'Buka menu akun' : 'Tutup menu akun');
            document.body.classList.toggle('account-sidebar-collapsed', isCollapsed);
            return;
        }

        if (accountDrawer.classList.contains('is-open')) {
            closeAccountDrawer();
            return;
        }

        accountDrawer.classList.add('is-open');
        accountDrawer.setAttribute('aria-hidden', 'false');
        accountDrawerPanel.setAttribute('role', 'dialog');
        accountDrawerPanel.setAttribute('aria-modal', 'true');
        accountDrawerToggle.setAttribute('aria-expanded', 'true');
        accountDrawerToggle.setAttribute('aria-label', 'Tutup menu akun');
        accountDrawerToggle.setAttribute('title', 'Tutup menu akun');
        document.body.classList.add('account-drawer-open');
        accountDrawerClose.focus();
    });

    accountDrawerClose.addEventListener('click', closeAccountDrawer);
    accountDrawerBackdrop.addEventListener('click', closeAccountDrawer);

    accountDrawer.addEventListener('click', (event) => {
        if (accountDrawer.classList.contains('is-open') && event.target.closest('.account-nav a')) {
            closeAccountDrawer();
        }
    });

    window.addEventListener('resize', () => {
        if (isDesktopAccountSidebar()) {
            accountDrawer.classList.remove('is-open');
            accountDrawerPanel.removeAttribute('role');
            accountDrawerPanel.removeAttribute('aria-modal');
            const isCollapsed = accountDrawer.classList.contains('is-collapsed');
            accountDrawer.setAttribute('aria-hidden', String(isCollapsed));
            accountDrawerToggle.setAttribute('aria-expanded', String(!isCollapsed));
            accountDrawerToggle.setAttribute('aria-label', isCollapsed ? 'Buka menu akun' : 'Tutup menu akun');
            accountDrawerToggle.setAttribute('title', isCollapsed ? 'Buka menu akun' : 'Tutup menu akun');
            document.body.classList.toggle('account-sidebar-collapsed', isCollapsed);
            document.body.classList.remove('account-drawer-open');
            return;
        }

        accountDrawer.classList.remove('is-collapsed');
        document.body.classList.remove('account-sidebar-collapsed');
        if (!accountDrawer.classList.contains('is-open')) {
            accountDrawer.setAttribute('aria-hidden', 'true');
        }
        accountDrawerToggle.setAttribute('aria-expanded', String(accountDrawer.classList.contains('is-open')));
        accountDrawerToggle.setAttribute(
            'aria-label',
            accountDrawer.classList.contains('is-open') ? 'Tutup menu akun' : 'Buka menu akun'
        );
        accountDrawerToggle.setAttribute(
            'title',
            accountDrawer.classList.contains('is-open') ? 'Tutup menu akun' : 'Buka menu akun'
        );
    });

    document.addEventListener('keydown', (event) => {
        if (!accountDrawer.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeAccountDrawer();
            return;
        }

        if (event.key === 'Tab') {
            const focusableElements = accountDrawerPanel.querySelectorAll(
                'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
            );
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        }
    });
</script>
