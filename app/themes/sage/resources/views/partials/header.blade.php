@php $header = get_field('header', 'options') @endphp

<header class="banner">
  <div class="banner__header">
    <a class="banner__header-logo" href="{{ home_url('/') }}">
      <div class="banner__header-logo-title">{!! get_field('logo_title', 'options') !!}</div>
    </a>

    <nav class="banner__header-navigation">
      @if (has_nav_menu('primary_navigation'))
        {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'banner__header-navigation-list']) !!}
      @endif
    </nav>

    <div class="banner__header-info">
      <div class="banner__header-languages">

      </div>
      <a href="{!! get_field('booking', 'options') !!}" class="button-link banner__header-button" target="_blank" rel="noopener">
        Booking
      </a>
    </div>
  </div>
</header>
