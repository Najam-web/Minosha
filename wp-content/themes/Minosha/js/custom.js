var className = "active";
var scrollTrigger = 10;
window.onscroll = function() {
  if (window.scrollY >= scrollTrigger || window.pageYOffset >= scrollTrigger) {
    document.getElementsByClassName("navbar-light")[0].classList.add(className);
  } else {
    document.getElementsByClassName("navbar-light")[0].classList.remove(className);
  }
};
 

var swiper = new Swiper(".mySwiper", {
  slidesPerView: 3,
  spaceBetween: 5,
  slidesPerGroup: 1,
  loop: true,
  loopFillGroupWithBlank: true,
  autoplayDisableOnInteraction: true,

//   autoplay: {
//      delay: 3000,
//      disableOnInteraction: false,
//   },
  // pagination: {
  //   el: ".swiper-pagination",
  //   clickable: true,
  // },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
   320: {
      slidesPerView: 1,
      spaceBetween: 20,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 5,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 15,
    },
  },
});



var swiper01 = new Swiper(".top-slider", {
  loop: true,
  autoplay:true,  
   pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
   
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  
});



var swiper1 = new Swiper(".banner-slider", {
  loop: true,
  autoplay:true,  
   pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  autoplay: {
    delay: 21000,
    disableOnInteraction: false,
  },
   
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  
});

 

$('.swiper-button').click(function() {
  $('.banner-slider').toggleClass('pause');
  if ($('.banner-slider').hasClass('pause')) {
    $('.slider-icon').addClass('fa-play');
    $('.slider-icon').removeClass('fa-pause');
    swiper1.autoplay.stop(); 
 
     
}
  else {
    $('.slider-icon').removeClass('fa-play');
    $('.slider-icon').addClass('fa-pause');
    swiper1.autoplay.start();
      
    
  }
});

function myFunctionadd(x) {
  x.classList.toggle("fa-play");
}



$("#toggle").click(function() {
  var elem = $("#toggle").text();
  if (elem == "Read More") {
    $("#toggle").text("Read Less");
    $("#text").slideDown(110);
  } else {
    $("#toggle").text("Read More");
    $("#text").slideUp(110);
  }
});


$(".location-search").click(function(){
  $(".location-search").toggleClass("shown");
  $("#search-box-div").toggleClass("d-block");
  
 });

var swiper = new Swiper('.solution-slider', {
  loop: true,
  centeredSlides: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },
  spaceBetween: 30,
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  }  
});

// function myFunction() {
//   var x = document.getElementById("search-box-div");
//   if (x.style.display === "block") {
//     x.style.display = "none";
//   } else {
//     x.style.display = "block";
//   }
// }

  $('#select-option').on('change', function() {
      // get change select dropdown value
      var val = $(this).val();
      // each loop for getting all li
      $(".all_listing >div").each(function(index, el) {
          // geting li data-attribute value
          var dropdown = $(this).attr('data-attribute');
          if (dropdown == val) {    //match value with selected value
              $(this).css("display","block");
          }else if(val == ''){        // when u select all display
              $(this).css("display","block");
          }else{    
               $(this).css("display","none");
          }

      });    
  });
  



  
  $('#select-option-address').on('change', function() {
  // get change select dropdown value
  var val = $(this).val();
  // each loop for getting all li
  $(".all_listing_address >p").each(function(index, el) {
      // geting li data-attribute value
      var dropdown = $(this).attr('data-attribute');
      if (dropdown == val) {    //match value with selected value
          $(this).css("display","block");
      }else if(val == ''){        // when u select all display
          $(this).css("display","block");
      }else{    
           $(this).css("display","none");
      }

  });    
});

$(".location-search").click(function () {
    $(this).closest('li').find('#wpas_search_input_1').focus();
});
 

