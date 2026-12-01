export default {
  init() {
    // JavaScript to be fired on all pages
    this.plusMinusCatalog();
    this.magnificPopupWoo();
    this.relatedProductSlider();
  },

  plusMinusCatalog() {
    $('.plus-cat,.minus-cat').click(function(){
      let counter = $(this).parent().find('.counter-cat');
      if($(this).hasClass('plus-cat')){
        counter.val(parseInt(counter.val())+1)
        counter.attr('value',parseInt(counter.val()))
        $(this).parent().parent().siblings('.product__buttons').find('a.add_to_cart_button').attr('data-quantity',counter.val())
      }else if(counter.val()>1){
        counter.val(parseInt(counter.val())-1)
        counter.attr('value',parseInt(counter.val()))
        $(this).parent().parent().siblings('.product__buttons').find('a.add_to_cart_button').attr('data-quantity',counter.val())
      }
    })
    $('input.counter-cat').change(function(){
      $(this).attr('value',parseInt($(this).val()))
      $(this).parent().parent().siblings('.product__buttons').find('a.add_to_cart_button').attr('data-quantity',parseInt($(this).val()))
    })
  },

  magnificPopupWoo() {
    $('.product__image-item img').magnificPopup({
      type: 'image',
      gallery: {
        enabled: true,
        tCounter: '%curr% из %total%',
      },
      callbacks: {
        elementParse: function (qw) {
          qw.src = qw.el.attr('src');
        },
      },
    });
  },

  relatedProductSlider() {
    /*
    let sliderR = $('.related .products.columns-4');

    sliderR.addClass('owl-carousel')
      .owlCarousel({
        center: false,
        loop: false,
        margin: 10,
        nav: false,
        dots: false,
        items: 3,
        autoplay: false,
        autoplayTimeout: 7500,
        autoplayHoverPause: false,
        autoHeight: false,
        autoplaySpeed: 1000,
        mouseDrag: true,
        touchDrag: true,
        responsive: {
          0: {
            items: 1,
            margin: 0,
          },
          350: {
            items: 2,
            margin: 10,
          },
          559: {
            items: 2,
            margin: 10,
          },
          768: {
            items: 3,
            margin: 10,
          },
          989: {
            items: 3,
            margin: 10,
          },
          1220: {
            items: 3,
            margin: 10,
          },
        },
      });
      */
  },

  finalize() {
    // JavaScript to be fired on all pages, after page specific JS is fired
  },
};
