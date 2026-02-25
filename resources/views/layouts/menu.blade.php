
<li class="nav-item">
    <a href="{{ route('menus.index') }}" class="nav-link {{ Request::is('menus*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Menus</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('modificadors.index') }}" class="nav-link {{ Request::is('modificadors*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Modificadors</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('detalleOrdens.index') }}" class="nav-link {{ Request::is('detalleOrdens*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Detalle Ordens</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('mesas.index') }}" class="nav-link {{ Request::is('mesas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Mesas</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('ordens.index') }}" class="nav-link {{ Request::is('ordens*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Ordens</p>
    </a>
</li>
