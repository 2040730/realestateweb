
AOS.init({
  duration: 1200,
})

$(function () {
  $('.categ-slider').slick({
    autoplay: true,
    autoplaySpeed: 0,
    speed: 3000,
    arrows: false,
    swipe: false,
    slidesToShow: 5,
    cssEase: 'linear',
    pauseOnFocus: false,
    pauseOnHover: false,
  });
});

  $("#loader").slideUp(1000);
$('#test-slider').owlCarousel({
  loop: true,
  margin: 10,
  nav: false,
  center: true,
  dots:false,
  info: true,
  autoplay:true,
      autoplayTimeout: 2000,
  smartSpeed: 1000,

  responsive: {
    0: {
      items: 1
    },
    700: {
      items: 1
    },
    1000: {
      items: 3
    }
  }
});



$(document).ready(function (){
	//Fade in delay for the background overlay (control timing here)
	$("#bkgOverlay").delay(9800).fadeIn(400);
  //Fade in delay for the popup (control timing here)
	$("#delayedPopup").delay(10000).fadeIn(400);
	
	//Hide dialouge and background when the user clicks the close button
	$("#btnClose").click(function (e) 
	{
		HideDialog();
		e.preventDefault();
	});
});
//Controls how the modal popup is closed with the close button
function HideDialog()
{
	$("#bkgOverlay").fadeOut(400);
	$("#delayedPopup").fadeOut(300);
}

var mouse_is_inside = false;

$(document).ready(function(){
  $('.form_content').hover(function(){ 
    mouse_is_inside=true; 
}, function(){ 
    mouse_is_inside=false; 
});

$("#bkgOverlay").mouseup(function(){ 
  if(! mouse_is_inside) $('#delayedPopup').hide();
});
});



var owl = $('.screenshot_slider').owlCarousel({
  loop: true,
  responsiveClass: true,
  nav: true,
  dots: false,
  margin: 0,    
  autoplayTimeout: 4000,
  smartSpeed: 400,
  center: true,
  navText: ['&#8592;', '&#8594;'],
  responsive: {
      0: {
          items: 2,
      },
      600: {
          items: 3
      },
      1200: {
          items: 3
      }
  }
});

/****************************/

jQuery(document.documentElement).keydown(function (event) {    

  // var owl = jQuery("#carousel");

  // handle cursor keys
  if (event.keyCode == 37) {
     // go left
    owl.trigger('prev.owl.carousel', [400]);
    //owl.trigger('owl.prev');
  } else if (event.keyCode == 39) {
     // go right
      owl.trigger('next.owl.carousel', [400]);
     //owl.trigger('owl.next');
  }

});



// product home slider mobile

$(function() {
  $('#product-slider').owlCarousel({
    margin: 10,
    loop: true,
    items: 1,
    dots: false,
    nav: true,
    navText: [
        '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>',
        '<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>'
    ],
    stagePadding: 50
  });
});




// testimonials mobile slider

$('#test-slider').owlCarousel( {
  
  loop: true,

   items: 1,

   margin: 15,

   autoplay: false,

   dots: true,

   nav:false,

   autoplayTimeout: 4000,

   smartSpeed: 550,

   navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],

   responsive: {

	 0: {

	   items: 1

	 },

	 768: {

	   items: 1

	 },

	 1170: {

	   items: 1

	 }

   }

 });

 // home decor product slider mobile

$(function() {
  $('#home-slider').owlCarousel({
    margin: 10,
    loop: true,
    items: 1.5,
    nav: true,
        navText: [
        '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>',
        '<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>'
    ],
    // stagePadding: 50
  });
});







$(window).scroll(function(){
  if ($(this).scrollTop() > 100) {
     $('#nav').addClass('desk-sticky');
  } else {
     $('#nav').removeClass('desk-sticky');
  }
});


// counter run only once when visible in screen

const observer = new IntersectionObserver(
  (entries) => {
      entries.forEach((entry) => {
          if (entry.isIntersecting) {
              const counter = entry.target;
              let endValue = counter.textContent;
              let startValue = 0;
              let updating = setInterval(() => {
                  startValue += endValue / 200;
                  counter.textContent = startValue.toFixed(0);
                  if (startValue > endValue) {
                      counter.textContent = endValue;
                      clearInterval(updating);
                      observer.unobserve(counter);
                  }
              }, 10);
          }
      });
  },
  { threshold: 1 }
);
document
  .querySelectorAll(".counter")
  .forEach((counter) => observer.observe(counter));






// owl carousal 





$(document).ready(function(){
  $('.carousel').slick({
  
     nav: true,
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 2,
    autoplay: true,
    autoplaySpeed: 1000,
    dots:true,
    centerMode: true,
    responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 2,
        // centerMode: true,

      }

    }, {
      breakpoint: 800,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        dots: true,
        infinite: true,

      }
    },  {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        dots: true,
        infinite: true,
        autoplay: true,
        autoplaySpeed: 2000,
      }
    }]
  });
});


  // testimonials mobile slider

$('#test-slider1').owlCarousel( {
  
  loop: true,

   items: 1,

   margin: 15,

   autoplay: false,

   dots: true,

   nav:false,

   autoplayTimeout: 4000,

   smartSpeed: 550,

   navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],

   responsive: {

	 0: {

	   items: 1

	 },

	 768: {

	   items: 1

	 },

	 1170: {

	   items: 1

	 }

   }

 });

$(document).ready(function(){

  $('#developer').owlCarousel({
    loop: true,
    margin: 10,
    dots: false,
    
    nav: false,
    navText: [
      "<i class='fa fa-caret-left'></i>",
      "<i class='fa fa-caret-right'></i>"
    ],
    autoplay: true,
    autoplaySpeed:1000,
    autoplayHoverPause: true,
    responsive: {
      0: {
        items: 2
      },
      600: {
        items: 3
      },
      1000: {
        items: 5,
        stagePadding:50
        
      }
    }
  });
  });



// developer section





















