@php $about = get_field('about') @endphp

<div class="front-page__about">
  <h2 class="front-page__about-title">{!! $about['about_title'] !!}</h2>
  <div class="front-page__about-content">
    <div class="front-page__about-info">
      <div class="front-page__about-textarea">{!! $about['about_textarea'] !!}</div>
      <div class="front-page__about-gallery">
        @foreach($about['about_gallery'] as $about_gallery_item)
          <div class="front-page__about-gallery_item">
            <img src="{!! $about_gallery_item['about_gallery_image'] !!}" alt="" class="front-page__about-gallery_item-image">
          </div>
        @endforeach
      </div>
    </div>
    <div class="front-page__about-main">
      <div class="front-page__about-image">
        <img src="{!! $about['about_image'] !!}" alt="" class="front-page__about-image-img">
      </div>
      <div class="front-page__about-desc">
        @foreach($about['about_desc'] as $about_desc_item)
          <div class="front-page__about-desc_item">
            <h3 class="front-page__about-desc_item-title">{!! $about_desc_item['about_desc_title'] !!}</h3>
            <div class="front-page__about-desc_item-text">{!! $about_desc_item['about_desc_text'] !!}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
