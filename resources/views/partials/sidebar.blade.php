<!-- views/partials/sidebar.blade.php -->
<aside>

<!-- el ul deve de ser 3 capas para el siguiente proyecto -->
    <ul class="menu">
        <li class="menu-item">
            <button class="menu-btn">Roles</button>
            <ul class="submenu">
                <li><a href="{{ route('roles.index') }}">Sistema Roles</a></li>
            </ul>
        </li>

        <li class="menu-item">
            <button class="menu-btn">Usuarios</button>
            <ul class="submenu">
                <li><a href="{{ route('users.index') }}">Sistema Usuarios</a></li>
            </ul>
        </li>

        <li class="menu-item">
            <button class="menu-btn">Clientes</button>
            <ul class="submenu">
                <li><a href="{{ route('clientes.index') }}">Sistema Clientes</a></li>
            </ul>
        </li>

        <li class="menu-item">
            <button class="menu-btn">Almacenes</button>
            <ul class="submenu">
                <li><a href="{{ route('almacenes.index') }}">Sistema Almacen</a></li>
            </ul>
        </li>

    </ul>
</aside>

