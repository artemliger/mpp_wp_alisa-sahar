@php $footer = get_field('footer', 'options') @endphp
@php $social = get_field('social', 'options') @endphp

<footer class="footer">
  <div class="footer__main">
    <div class="footer__main-info">
      <a class="footer__main-logo" href="{{ home_url('/') }}">
        <div class="footer__main-logo-title">{!! get_field('logo_title', 'options') !!}</div>
      </a>
      <div class="footer__main-social">
        @foreach($social['social_item'] as $social_item)
          <a href="{!! $social_item['social_item_link'] !!}" class="footer__main-social-el" target="_blank" rel="nofollow noopener noreferrer">
            {!! $social_item['social_item_el'] !!}
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
              <use xlink:href="#stroke0_2001_2641" fill="#121212" />
              <mask id="stroke1_2001_2641" maskUnits="userSpaceOnUse" x="1" y="3" width="12" height="12" fill="black">
                <rect fill="white" x="1" y="3" width="12" height="12" />
                <use xlink:href="#stroke0_2001_2641" />
              </mask>
              <path d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41664V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" stroke-width="0.6" stroke="#121212" mask="url(#stroke1_2001_2641)" />
              <defs>
                <path id="stroke0_2001_2641" d="M11.5834 4C11.6939 4 11.7998 4.0439 11.878 4.12203C11.9561 4.20017 12 4.30614 12 4.41665V9.41638C12 9.52688 11.9561 9.63286 11.878 9.71099C11.7998 9.78913 11.6939 9.83303 11.5834 9.83303C11.4729 9.83303 11.3669 9.78913 11.2887 9.71099C11.2106 9.63286 11.1667 9.52688 11.1667 9.41638V5.42243L2.71216 13.8778C2.67342 13.9166 2.62743 13.9473 2.57682 13.9682C2.5262 13.9892 2.47196 14 2.41717 14C2.36239 14 2.30814 13.9892 2.25753 13.9682C2.20691 13.9473 2.16093 13.9166 2.12219 13.8778C2.08345 13.8391 2.05272 13.7931 2.03176 13.7425C2.01079 13.6919 2 13.6376 2 13.5828C2 13.528 2.01079 13.4738 2.03176 13.4232C2.05272 13.3726 2.08345 13.3266 2.12219 13.2878L10.5776 4.83329L6.58362 4.83329C6.47312 4.83329 6.36714 4.78939 6.28901 4.71126C6.21087 4.63312 6.16697 4.52715 6.16697 4.41665C6.16697 4.30614 6.21087 4.20017 6.28901 4.12203C6.36714 4.0439 6.47312 4 6.58362 4L11.5834 4Z" fill-rule="evenodd" clip-rule="evenodd" />
              </defs>
            </svg>
          </a>
        @endforeach
      </div>
    </div>
    <div class="footer__main-navigation">
      @if (has_nav_menu('footer_navigation'))
        {!! wp_nav_menu(['theme_location' => 'footer_navigation', 'menu_class' => 'footer__main-navigation_list']) !!}
      @endif
    </div>
  </div>
  <hr>
  <div class="footer__bottom">
    <div class="footer__bottom-copyright">
      ©&nbsp;<script>document.write(new Date().getFullYear())</script>&nbsp;Alisa Sahar.&nbsp;All Rights Reserved
    </div>
    <div class="footer__bottom-privacy">
      <a href="/datenschutzerklarung" class="footer__bottom-link">Datenschutzerklärung</a>
      <a href="/impressum" class="footer__bottom-link">Impressum</a>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="/app/themes/sage/other/js/swiper-bundle.min.js"></script>
<script src="/app/themes/sage/other/js/swiper-theme.js"></script>

<section class="modal__wrapper">
  <div class="modal__block">
    <span class="modal__block-close-modal"></span>
    {!! do_shortcode('') !!}
  </div>
</section>

<script async>
  jQuery(document).ready(function() {
    function details() {
      const details = document.querySelectorAll('details');

      // добавить к каждому клику события клика
      [...details].forEach((targetDetail) => {
        targetDetail.addEventListener('click', _ => {
          // закрываем всех кроме нажатого
          details.forEach((detail) => {
            if (detail !== targetDetail) {
              detail.removeAttribute('open');
            }
          });
        });
      });
    }

    details()
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {

    function initShowMore(btnSelector, itemsSelector, itemsToShow = 9) {
      const btn = document.querySelector(btnSelector);
      const items = document.querySelectorAll(itemsSelector);

      if (!btn || items.length === 0) return;

      let shown = 0;

      // Если карточек 6 или меньше — показываем все и скрываем кнопку
      if (items.length <= itemsToShow) {
        items.forEach(item => item.classList.add("show"));
        btn.style.display = "none";
        return;
      }

      // Показываем первые элементы
      for (let i = 0; i < itemsToShow; i++) {
        if (items[i]) {
          items[i].classList.add("show");
          shown++;
        }
      }

      // Клик по кнопке
      btn.addEventListener("click", function() {
        const next = shown + itemsToShow;

        for (let i = shown; i < next; i++) {
          if (items[i]) {
            items[i].classList.add("show");
          }
        }

        shown = next;

        // Если всё показано — убираем кнопку
        if (shown >= items.length) {
          btn.style.display = "none";
        }
      });
    }

    // Инициализация блоков
    initShowMore("#showMoreBtnGallery", ".gallery-single-page__main-item.item", 9);
    initShowMore("#showMoreBtnCollaborationsGallery", ".collaborations-page__main-item.item", 3);
  });
</script>
