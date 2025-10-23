<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">UTS PWEB</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="navMenu" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard', request()->only('username')) }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('pengelolaan', request()->only('username')) }}">Pengelolaan</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('profile', request()->only('username')) }}">Profile</a></li>
      </ul>
    </div>
  </div>
</nav>
