<header class="site-header bg-white sticky z-50 top-0">
  <div class="flex justify-end items-center justify-between max-w-7xl mx-auto px-6">
    <a class="brand mr-auto" href="{{ home_url('/') }}">
      <img
        src="{{ esc_url($siteLogo) }}"
        alt="{{ get_bloginfo('name') }}"
        class="h-20 w-auto"
      >
    </a>

    @if (has_nav_menu('primary_navigation'))
      <nav class="nav-primary mr-16" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
        {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
      </nav>
    @endif

    <div class="flex gap-6">
      <x-button type="outline" class="uppercase" :href="$btn_url">
        {{ $btn_label }}
      </x-button>

      <x-button class="uppercase" :href="$btn2_url">
        {{ $btn2_label }}
      </x-button>
    </div>
  </div>
</header>
