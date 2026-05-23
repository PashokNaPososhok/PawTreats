<aside class="admin-sidebar">
    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">📊 Статистика</a>
    <a class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}">🦴 Товары</a>
    <a class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">📁 Категории</a>
    <a class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}">🧾 Заказы</a>
    <a class="{{ request()->routeIs('admin.articles*') ? 'active' : '' }}" href="{{ route('admin.articles') }}">📝 Статьи</a>
    <a class="{{ request()->routeIs('admin.promotions*') ? 'active' : '' }}" href="{{ route('admin.promotions') }}">🔥 Акции</a>
    <a class="{{ request()->routeIs('admin.reviews*') ? 'active' : '' }}" href="{{ route('admin.reviews') }}">⭐ Отзывы</a>
    <a class="{{ request()->routeIs('admin.faq*') ? 'active' : '' }}" href="{{ route('admin.faq') }}">❔ FAQ</a>
    <a class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">⚙️ Настройки</a>
</aside>
