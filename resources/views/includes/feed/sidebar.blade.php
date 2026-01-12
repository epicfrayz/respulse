<!-- Sidebar Menu -->
<nav class="navigation">
    <a href="{{ route('dashboard.news.index') }}" class="{{ Request::routeIs('dashboard.news.index') ? 'active' : '' }}">Новости</a>
    <a href="{{ route('dashboard.timer.index') }}" class="{{ Request::routeIs('dashboard.timer.index') ? 'active' : '' }}">Таймеры</a>
</nav>
<!-- /.sidebar-menu -->