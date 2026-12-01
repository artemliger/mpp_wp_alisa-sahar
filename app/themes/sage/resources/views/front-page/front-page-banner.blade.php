@php $banner = get_field('banner') @endphp

<div class="front-page__banner" style="background: url({!! $banner['banner_image'] !!}) no-repeat center center / cover">
  <div class="front-page__banner-content">
    <div class="front-page__banner-textarea">{!! $banner['banner_textarea'] !!}</div>
    <h2 class="front-page__banner-title">{!! $banner['banner_title'] !!}</h2>
    @if($banner['banner_tag'])<div class="front-page__banner-tag">{!! $banner['banner_tag'] !!}</div>@endif
  </div>
</div>
