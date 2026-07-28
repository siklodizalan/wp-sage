<header class="banner flex justify-between px-10 items-center">
  <a class="brand" href="{{ home_url('/') }}">
    <img
      src="{{ esc_url($siteLogo) }}"
      alt="{{ get_bloginfo('name') }}"
      class="h-20 w-auto"
    >
  </a>

  @if (has_nav_menu('primary_navigation'))
    <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
      {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
    </nav>
  @endif
</header>
