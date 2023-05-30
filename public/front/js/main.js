(function ($) {

  "use strict";


  /*=========================== preloader ===========================*/
  // Wait for window load
  $(window).on('load', function() {
     $(".se-pre-con").fadeOut("slow");;
  });

  /*=========================== preloader ===========================*/

  /*=========================== meanmenu active ===========================*/
  
  $('.mean-menu').meanmenu({
      meanScreenWidth: "992"
   });
/*=========================== meanmenu close ===========================*/


/*=========================== click to top ===========================*/
  // ===== Scroll to Top ==== 
  $(window).scroll(function() {
    if ($(this).scrollTop() >= 100) {        // If page is scrolled more than 100px
        $('#return-to-top').fadeIn(100);    // Fade in the arrow
    } else {
        $('#return-to-top').fadeOut(100);   // Else fade out the arrow
    }
});
$('#return-to-top').on('click',function() {      // When arrow is clicked
    $('body,html').animate({
        scrollTop : 0                       // Scroll to top of body
    }, 50);
});

/*=========================== click to top ===========================*/

/*=========================== poup search ===========================*/ 
$('a[href="#search"]').on('click', function(event) {
        event.preventDefault();
        $('#search').addClass('open');
        $('#search > form > input[type="search"]').focus();
    });
    
    $('#search, #search button.close').on('click keyup', function(event) {
        if (event.target == this || event.target.className == 'close' || event.keyCode == 27) {
            $(this).removeClass('open');
        }
    });
    
/*=========================== poup search ===========================*/

/*=========================== country flag  active ===========================*/
  //country flag
  $('#options').flagStrap({
    countries: {
        "AU": "Australia",
        "FR": "France",
        "US": "English"
    },
    buttonSize: "btn-sm",
    buttonType: "btn-info",
    labelMargin: "10px",
    scrollable: false,
    scrollableHeight: "350px"
  });
/*=========================== close country flag  active ===========================*/


/*=========================== magnificPopup  active ===========================*/
/* magnificPopup img view */
$(".image-popups").magnificPopup({
      type: "image",
      gallery: {
        enabled: true,
      },
    });
/* magnificPopup gallery view */
    $('.popup-gallery').magnificPopup({
      delegate: 'a.gl',
      type: 'image',
      tLoading: 'Loading image #%curr%...',
      mainClass: 'mfp-img-mobile',
      gallery: {
        enabled: true,
        navigateByImgClick: true,
        preload: [0,1] // Will preload 0 - before current, and 1 after the current image
      },
      image: {
        tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
        titleSrc: function(item) {
          return "<h4 class='text-white'>" + item.el.attr('title') + "</h4>" +  "<h5 class='text-white'>" +item.el.attr('data-sub') + "</h5>";
        }
      }
    });
    
    /* magnificPopup video view */
    $(".video-popup").magnificPopup({
      type: "iframe",
    });
/*=========================== magnificPopup  active ===========================*/
    

/*=========================== odometer active ===========================*/
jQuery(".odometer").appear(function (e) {
      var odo = jQuery(".odometer");
      odo.each(function () {
          var countNumber = jQuery(this).attr("data-count");
          jQuery(this).html(countNumber);
      });
  });
  
/*=========================== odometer active ===========================*/


/*=========================== similar slider ===========================*/
$('.testimonial-slider-slick').slick({
  slidesToShow: 2,
  slidesToScroll: 1,
  arrows: false,
  focusOnSelect: true,
  dots:true,
  autoplay: false,
  autoplaySpeed: 5000,
  infinite: false,
  responsive: [{
    breakpoint: 992,
    settings: {
      slidesToShow: 2,
    }
  },
  {
    breakpoint: 768,
    settings: {
      slidesToShow: 1,
  }
}, {
    breakpoint: 420,
    settings: {
      slidesToShow: 1,
  }
}
]
});

/*=========================== close similar slider ===========================*/

$('#datepicker').datepicker({ calendarWeeks: true, uiLibrary: 'bootstrap5' });
 // ------------------------------- AOS Animation 
        AOS.init({
          duration: 1000,
          mirror: false,
          disable: function() {
            var maxWidth = 1100;
            return window.innerWidth < maxWidth;
          }
        
        });



})(jQuery);

