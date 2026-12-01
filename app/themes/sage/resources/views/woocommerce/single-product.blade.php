@extends('layouts.app')

@section('content')
  @while(have_posts())
    @php
      the_post();
      do_action('woocommerce_shop_loop');
      wc_get_template_part('content', 'single-product');
    @endphp
  @endwhile
@endsection
