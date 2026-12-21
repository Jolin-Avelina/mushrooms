<style>
    .site-nav {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: #141929;
        border-bottom: 1px solid #2c3554;
        font-family: Arial, Helvetica, sans-serif;
    }

    .site-nav__inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        width: min(1016px, 100%);
        margin: 0 auto;
        padding: 10px 18px;
    }

    .site-nav__left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .site-nav__brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #eef2ff;
        text-decoration: none;
        font-weight: 800;
        font-size: 0.95rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .site-nav__dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background: #5b6cff;
        box-shadow: 0 0 10px #5b6cff;
        flex: 0 0 auto;
    }

    .site-nav__links,
    .site-nav__auth {
        display: flex;
        align-items: center;
        gap: 6px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .site-nav__link {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 8px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
        background: transparent;
        cursor: pointer;
    }

    .site-nav__link:hover,
    .site-nav__link.is-active {
        color: #ffffff;
        background: #222a44;
    }

    .site-nav__btn {
        border-color: #2c3554;
        color: #eef2ff;
    }

    .site-nav__btn--primary {
        border-color: #5b6cff;
        background: #5b6cff;
        color: #ffffff;
    }

    .site-nav__btn--primary:hover {
        background: #4757e6;
        border-color: #4757e6;
    }

    .site-nav__user {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        color: #eef2ff;
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .site-nav__badge {
        padding: 2px 7px;
        border-radius: 999px;
        background: #5b6cff;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .site-nav__toggle {
        display: none;
        padding: 6px 10px;
        border: 1px solid #2c3554;
        border-radius: 8px;
        background: #1a2033;
        color: #eef2ff;
        font-size: 0.9rem;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .site-nav__inner {
            flex-wrap: wrap;
        }

        .site-nav__toggle {
            display: inline-flex;
            align-items: center;
        }

        .site-nav__menu {
            display: none;
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            padding-top: 8px;
            border-top: 1px solid #2c3554;
        }

        .site-nav__menu.is-open {
            display: flex;
        }

        .site-nav__left,
        .site-nav__links,
        .site-nav__auth {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>

<header class="site-nav">
    <div class="site-nav__inner">
        <div class="site-nav__left">
            <a class="site-nav__brand" href="/mushrooms">
                <span class="site-nav__dot" aria-hidden="true"></span>
                <span>Mushrooms</span>
            </a>

            <button
                type="button"
                class="site-nav__toggle"
                aria-expanded="false"
                aria-controls="site-nav-menu"
                onclick="const m = document.getElementById('site-nav-menu'); const open = m.classList.toggle('is-open'); this.setAttribute('aria-expanded', open);"
            >
                Menu
            </button>

            <nav id="site-nav-menu" class="site-nav__menu" aria-label="Primary">
                <ul class="site-nav__links">
                    <li>
                        <a class="site-nav__link {{ request()->is('mushrooms*') ? 'is-active' : '' }}" href="/mushrooms">Home</a>
                    </li>
                    <li>
                        <a class="site-nav__link {{ request()->routeIs('mushroomdle.*') ? 'is-active' : '' }}" href="{{ route('mushroomdle.index') }}">Mushroomdle</a>
                    </li>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li>
                                <a class="site-nav__link {{ request()->routeIs('mushrooms.createform') ? 'is-active' : '' }}" href="{{ route('mushrooms.createform') }}">Add mushroom</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>
        </div>

        <div class="site-nav__auth">
            @guest
                <a class="site-nav__link site-nav__btn" href="{{ route('login') }}">Login</a>
                <a class="site-nav__link site-nav__btn site-nav__btn--primary" href="{{ route('register') }}">Register</a>
            @else
                <span class="site-nav__user">
                    {{ auth()->user()->name }}
                    @if (auth()->user()->isAdmin())
                        <span class="site-nav__badge">Admin</span>
                    @endif
                </span>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="site-nav__link site-nav__btn">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</header>
