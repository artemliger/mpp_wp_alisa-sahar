@php
  defined( 'ABSPATH' ) || exit;

  global $product;

  if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
  return;
  }
@endphp
<div class="product__image">
  <div class="product__image-item">{!! $product->get_image('full') !!}</div>
</div>
