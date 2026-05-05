{{-- Account Sidebar --}}
<div class="acc-side">
    {{-- Avatar & Info --}}
    <div class="acc-user-block">
        <div class="acc-avatar-ring">
            <img src="{{ Auth::user()->avatar
                ? asset('storage/' . Auth::user()->avatar)
                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0041d0&color=fff&bold=true' }}"
                alt="{{ Auth::user()->name }}">
        </div>
        <div class="acc-user-info">
            <strong>{{ Auth::user()->name }}</strong>
            <span>{{ Auth::user()->email }}</span>
            <div class="acc-badge">THÀNH VIÊN</div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="acc-nav">
        <a href="{{ route('account.dashboard') }}" class="{{ request()->routeIs('account.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Bảng điều khiển
        </a>
        <a href="{{ route('account.orders') }}" class="{{ request()->routeIs('account.orders*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Đơn hàng của tôi
        </a>
        <a href="{{ route('account.profile') }}" class="{{ request()->routeIs('account.profile') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Thông tin cá nhân
        </a>
        <a href="{{ route('coupon.index') }}">
            <i class="bi bi-ticket-perforated"></i> Kho Voucher
        </a>
        <div class="acc-nav-divider"></div>
        <form action="{{ route('account.logout') }}" method="POST">
            @csrf
            <button type="submit" class="acc-logout-btn">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </button>
        </form>
    </nav>
</div>

<style>
    /* ─── Sidebar Variables ─── */
    :root { --acc-blue: #0041d0; }

    .acc-side {
        background: #fff;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,.07);
        overflow: hidden;
        position: sticky;
        top: 110px;
    }

    /* User block */
    .acc-user-block {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 28px 24px 22px;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(135deg, #f8faff 0%, #eff6ff 100%);
    }
    .acc-avatar-ring {
        width: 60px; height: 60px;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 3px var(--acc-blue);
        flex-shrink: 0;
    }
    .acc-avatar-ring img {
        width: 100%; height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }
    .acc-user-info { overflow: hidden; }
    .acc-user-info strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        color: #111;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .acc-user-info span {
        display: block;
        font-size: 12px;
        color: #86868b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }
    .acc-badge {
        display: inline-block;
        margin-top: 7px;
        padding: 3px 10px;
        background: var(--acc-blue);
        color: #fff;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    /* Nav */
    .acc-nav {
        padding: 16px 12px 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .acc-nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
        color: #444;
        text-decoration: none;
        transition: .2s;
    }
    .acc-nav a i { font-size: 17px; color: #aaa; transition: .2s; }
    .acc-nav a:hover { background: #f8fafc; color: #111; }
    .acc-nav a:hover i { color: var(--acc-blue); }
    .acc-nav a.active { background: #eff6ff; color: var(--acc-blue); }
    .acc-nav a.active i { color: var(--acc-blue); }

    .acc-nav-divider { height: 1px; background: #f1f5f9; margin: 8px 0; }

    .acc-logout-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 13px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
        color: #ef4444;
        background: none;
        border: none;
        cursor: pointer;
        transition: .2s;
        font-family: inherit;
        text-align: left;
    }
    .acc-logout-btn i { font-size: 17px; }
    .acc-logout-btn:hover { background: #fff1f2; }
</style>
