<nav class="navbar navbar-expand-lg navbar-dark site-bs-nav" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/mushrooms">Mushrooms</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('mushrooms*') ? 'active' : '' }}" @if(request()->is('mushrooms*')) aria-current="page" @endif href="/mushrooms">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('mushroomdle.*') ? 'active' : '' }}" href="{{ route('mushroomdle.index') }}">Mushroomdle</a>
        </li>
        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('mushrooms.createform') ? 'active' : '' }}" href="{{ route('mushrooms.createform') }}">Add mushroom</a>
            </li>
          @endif
        @endauth
      </ul>
      <ul class="navbar-nav align-items-lg-center gap-lg-1">
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="btn btn-sm px-3 site-bs-nav__cta" href="{{ route('register') }}">Register</a></li>
        @else
          <li class="nav-item">
            <span class="nav-link text-white">
              {{ auth()->user()->name }}
              @if (auth()->user()->isAdmin())
                <span class="badge ms-1 text-dark" style="background-color: #d8b48a;">Admin</span>
              @endif
            </span>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-link nav-link">Logout</button>
            </form>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>
