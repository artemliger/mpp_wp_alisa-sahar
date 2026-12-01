@php $manifest_form = get_field('manifest_form', 'options') @endphp

<div class="form-block">
  <div class="form-block__main">
    @if($manifest_form['manifest_form_tag'])<div class="form-block__main-tag">{!! $manifest_form['manifest_form_tag'] !!}</div>@endif
    <h2 class="form-block__main-heading">{!! $manifest_form['manifest_form_title'] !!}</h2>
    <div class="form-block__main-text">{!! $manifest_form['manifest_form_text'] !!}</div>
  </div>
</div>
