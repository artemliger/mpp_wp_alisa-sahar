@php

  defined( 'ABSPATH' ) || exit;

  global $product;

  // Ensure visibility.
  if ( empty( $product ) || ! $product->is_visible() ) {
      return;
  }
@endphp
<li @php wc_product_class( '', $product ); @endphp>
  {{-- все вариации https://businessbloomer.com/woocommerce-easily-get-product-info-title-sku-desc-product-object/ --}}

  {{-- открываем тег ссылки в li --}}
  @php woocommerce_template_loop_product_link_open(); @endphp

  {{-- изображение карточки товара --}}
  @php woocommerce_template_loop_product_thumbnail(); @endphp

  <div class="product__content">
    {{-- title карточки товара --}}
    @php woocommerce_template_loop_product_title(); @endphp
    @php woocommerce_template_loop_price(); @endphp
  </div>

  {{-- закрываем тег ссылки в li --}}
  @php woocommerce_template_loop_product_link_close(); @endphp
</li>
