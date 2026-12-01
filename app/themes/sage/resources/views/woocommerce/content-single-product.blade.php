@php
  defined('ABSPATH') || exit();
  global $product;
@endphp

@php
  $product_page = get_field('product_page', get_the_ID());
  $related = get_field('related', get_the_ID());
@endphp

<div class="product-page">
  <div class="product-page__main">
    <div id="product-{{get_the_ID()}}" @php post_class() @endphp>
      {!! woocommerce_show_product_images(); !!}

      <div class="product-page__content">
        @php do_action( 'woocommerce_before_single_product' ) @endphp

        @if (function_exists('yoast_breadcrumb'))
          {!! yoast_breadcrumb('<div class="breadcrumbs">', '</div>'); !!}
        @endif

        <div class="product-page__content-header">
          {!! woocommerce_template_single_title()  !!}

          @php woocommerce_template_loop_price(); @endphp
        </div>

        <div class="product-page__content-info">
          <div class="product-page__content-info-counter">
            <div class="minus-cat">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect y="6.25" width="14" height="1.5" fill="#121212" />
              </svg>
            </div>
            <input type="number" onkeyup="this.value = this.value.replace(/[^\d]/g,'');"
                   class="counter counter-cat" min="1" max="999" value="1">
            <div class="plus-cat">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect y="6.25" width="14" height="1.5" fill="#121212" />
                <rect x="6.25" width="1.5" height="14" fill="#121212" />
              </svg>
            </div>
          </div>
          <a href="#" class="product-page__button">Order now</a>
        </div>

        @if($product_page['product_footer_item'])
          <div class="product-page__content-faqs">
            @foreach( $product_page['product_footer_item'] as $product_page_footer_item)
              <details class="product-page__content-faqs-item">
                <summary class="product-page__content-faqs-item-title">
                  {!! $product_page_footer_item['product_footer_item_title'] !!}
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <g clip-path="url(#clip0_2083_4061)">
                      <use xlink:href="#stroke0_2083_4061" fill="#121212" />
                      <mask id="stroke1_2083_4061" maskUnits="userSpaceOnUse" x="0.0292162" y="-1.59189" width="19.799" height="19.799" fill="black">
                        <rect fill="white" x="0.0292162" y="-1.59189" width="19.799" height="19.799" />
                        <use xlink:href="#stroke0_2083_4061" />
                      </mask>
                      <path d="M10.297 17.1317C10.1993 17.2294 10.0668 17.2843 9.92871 17.2843C9.79058 17.2843 9.65812 17.2294 9.56045 17.1317L5.14126 12.7125C5.04359 12.6149 4.98872 12.4824 4.98872 12.3443C4.98872 12.2062 5.04359 12.0737 5.14126 11.976C5.23893 11.8783 5.3714 11.8235 5.50953 11.8235C5.64765 11.8235 5.78012 11.8783 5.87779 11.976L9.40798 15.5062L9.40725 0.559788C9.40725 0.491308 9.42074 0.423499 9.44694 0.360232C9.47315 0.296965 9.51156 0.23948 9.55998 0.191057C9.6084 0.142635 9.66589 0.104224 9.72916 0.0780181C9.79242 0.0518121 9.86023 0.0383239 9.92871 0.0383239C9.99719 0.0383239 10.065 0.0518121 10.1283 0.0780182C10.1915 0.104224 10.249 0.142635 10.2974 0.191057C10.3459 0.23948 10.3843 0.296965 10.4105 0.360232C10.4367 0.423499 10.4502 0.491308 10.4502 0.559788L10.4494 15.5062L13.9796 11.976C14.0773 11.8783 14.2098 11.8235 14.3479 11.8235C14.486 11.8235 14.6185 11.8783 14.7162 11.976C14.8138 12.0737 14.8687 12.2062 14.8687 12.3443C14.8687 12.4824 14.8138 12.6149 14.7162 12.7125L10.297 17.1317Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2083_4061)" />
                    </g>
                    <defs>
                      <clipPath id="clip0_2083_4061">
                        <rect width="20" height="20" fill="white" transform="translate(20) rotate(90)" />
                      </clipPath>
                      <path id="stroke0_2083_4061" d="M10.297 17.1317C10.1993 17.2294 10.0668 17.2843 9.92871 17.2843C9.79058 17.2843 9.65812 17.2294 9.56045 17.1317L5.14126 12.7125C5.04359 12.6149 4.98872 12.4824 4.98872 12.3443C4.98872 12.2062 5.04359 12.0737 5.14126 11.976C5.23893 11.8783 5.3714 11.8235 5.50953 11.8235C5.64765 11.8235 5.78012 11.8783 5.87779 11.976L9.40798 15.5062L9.40725 0.559788C9.40725 0.491308 9.42074 0.423499 9.44694 0.360232C9.47315 0.296965 9.51156 0.23948 9.55998 0.191057C9.6084 0.142635 9.66589 0.104224 9.72916 0.0780182C9.79242 0.0518121 9.86023 0.0383239 9.92871 0.0383239C9.99719 0.0383239 10.065 0.0518122 10.1283 0.0780182C10.1915 0.104224 10.249 0.142635 10.2974 0.191057C10.3459 0.23948 10.3843 0.296965 10.4105 0.360232C10.4367 0.423499 10.4502 0.491308 10.4502 0.559788L10.4494 15.5062L13.9796 11.976C14.0773 11.8783 14.2098 11.8235 14.3479 11.8235C14.486 11.8235 14.6185 11.8783 14.7162 11.976C14.8138 12.0737 14.8687 12.2062 14.8687 12.3443C14.8687 12.4824 14.8138 12.6149 14.7162 12.7125L10.297 17.1317Z" fill-rule="evenodd" clip-rule="evenodd" />
                    </defs>
                  </svg>
                </summary>
                <div class="product-page__content-faqs-item-text">{!! $product_page_footer_item['product_footer_item_text'] !!}</div>
              </details>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

{!! woocommerce_output_related_products() !!}

@include('partials.booking-form-block')
