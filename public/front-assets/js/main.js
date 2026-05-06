// $(window).load(function(){
//   $('.loader').fadeOut(3000);
// });
$(window).on('load', function(){
  $('.loader').fadeOut(3000);
});

$(function () {
    $('.header-slider').slick({
      autoplay: true,
      autoplaySpeed: 0,
      speed: 5000,
      arrows: false,
      swipe: false,
      slidesToShow: 3,
      cssEase: 'linear',
      pauseOnFocus: false,
      pauseOnHover: true,
      responsive: [
        {
          breakpoint: 991,
          settings: {
            slidesToShow: 2,
          }
        },
        {
          breakpoint: 767,
          settings: {
            slidesToShow: 1,
          }
        }
      ], 
    });
  });
  // $(document).ready(function () {
    $("#slider").owlCarousel(
      {
    
          items: 4,
          nav: false,
          dots: false,
          loop: true,
          autoplay: false,
          autoplayTimeout: 2000, //2000ms = 2s;
          autoplayHoverPause: true,
          responsive: {
              0: {
                  items: 1,
                  stagePadding:20
                  
    
              },
    
              980: {
                  items: 3
              },
    
              1024: {
                  items: 4
              },
    
              1366: {
                  items: 4
              }
    
          }
    
      });
  // });
  $(document)
	.mousemove(function(e) {
	$('.cursor')
		.show()
		.eq(0)
		.css({
		"left": e.pageX,
		"top": e.pageY - $(window).scrollTop()
	});
});

$("a").mouseenter(function(){
	$('.cursor').addClass('hover');
})
.mouseleave(function(){
	$('.cursor').removeClass('hover');
});

