@extends('layouts.app')

@section('content')
  @php $archive_id = get_option('woocommerce_shop_page_id') @endphp

  @if(!is_shop())
    @php
      /** Подключение для страниц категорий ACF*/
      $term_id = get_queried_object()->term_id;
      $post_id = 'product_cat_'.$term_id;
    @endphp
  @endif

  @if(is_shop() || is_product_category())

    <div class="shop-page">
      <div class="shop-page__header">
        @if(get_field('custom_h1', $archive_id))
          <h1 class="shop-page__header-heading">{!! get_field('custom_h1', $archive_id) !!}</h1>
        @else
          <h1 class="shop-page__header-heading">{!! woocommerce_page_title(false) !!}</h1>
        @endif
      </div>

      <div class="shop-page__main">
        <div class="shop-page__loop">
          @if(woocommerce_product_loop())
            @php
              woocommerce_product_loop_start();
            @endphp

            @if(wc_get_loop_prop('total'))
              @while(have_posts())
                @php
                  the_post();
                  do_action('woocommerce_shop_loop');
                  wc_get_template_part('content', 'product');
                @endphp
              @endwhile
            @endif

            @php
              woocommerce_product_loop_end();
              do_action('woocommerce_after_shop_loop');
            @endphp
          @else
            @php
              do_action('woocommerce_no_products_found');
            @endphp
          @endif
        </div>
      </div>
    </div>

    @include('partials.booking-form-block')
  @endif

@endsection
