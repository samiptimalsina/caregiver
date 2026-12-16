(function ($) {
    "use strict";


    /*===========================================
        =            Windows Load          =
    =============================================*/
    $(window).on('load', function () {
        preloader();
        wowAnimation();
        aosAnimation();
    });


    /*===========================================
        =            Preloader          =
    =============================================*/
    function preloader() {
        $('#preloader').delay(0).fadeOut();
    };


    /*===========================================
        =    		Mobile Menu			      =
    =============================================*/
    //SubMenu Dropdown Toggle
    if ($('.tgmenu__wrap li.menu-item-has-children ul').length) {
        $('.tgmenu__wrap .navigation li.menu-item-has-children').append('<div class="dropdown-btn"><span class="plus-line"></span></div>');
    }

    //Mobile Nav Hide Show
    if ($('.tgmobile__menu').length) {

        var mobileMenuContent = $('.tgmenu__wrap .tgmenu__main-menu').html();
        $('.tgmobile__menu .tgmobile__menu-box .tgmobile__menu-outer').append(mobileMenuContent);

        //Dropdown Button
        $('.tgmobile__menu li.menu-item-has-children .dropdown-btn').on('click', function () {
            $(this).toggleClass('open');
            $(this).prev('ul').slideToggle(300);
        });
        //Menu Toggle Btn
        $('.mobile-nav-toggler').on('click', function () {
            $('body').addClass('mobile-menu-visible');
        });

        //Menu Toggle Btn
        $('.tgmobile__menu-backdrop, .tgmobile__menu .close-btn').on('click', function () {
            $('body').removeClass('mobile-menu-visible');
        });
    };


    /*===========================================
        =     Menu sticky & Scroll to top      =
    =============================================*/
    $(window).on('scroll', function () {
        var scroll = $(window).scrollTop();
        if (scroll < 245) {
            $("#sticky-header").removeClass("sticky-menu");
            $('.scroll-to-target').removeClass('open');
            $("#header-fixed-height").removeClass("active-height");

        } else {
            $("#sticky-header").addClass("sticky-menu");
            $('.scroll-to-target').addClass('open');
            $("#header-fixed-height").addClass("active-height");
        }
    });


    /*===========================================
        =           Scroll Up  	         =
    =============================================*/
    if ($('.scroll-to-target').length) {
        $(".scroll-to-target").on('click', function () {
            var target = $(this).attr('data-target');
            // animate
            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 0);

        });
    }


    /*===========================================
        =          Data Background    =
    =============================================*/
    $("[data-background]").each(function () {
        $(this).css("background-image", "url(" + $(this).attr("data-background") + ")")
    });

    $("[data-bg-color]").each(function () {
        $(this).css("background-color", $(this).attr("data-bg-color"));
    });


    /*===========================================
        =      Select2 Active      =
    =============================================*/
    $("#course-cat").select2({
        tags: true,
        theme: "bootstrap",
        minimumResultsForSearch: -1,
        dropdownCssClass: "course-category-dropdown",
    });

    /*=============================================
    =          Slider active              =
=============================================*/
    var swiper2 = new Swiper(".slider__active", {
        spaceBetween: 0,
        effect: "fade",
        loop: true,
        autoplay: {
            delay: 6000,
        },
    });
    $('.slider__active').on('focusin', '.slider__search-form', function () {
        swiper2.autoplay.stop();
    }).on('focusout', '.slider__search-form', function (event) {
        if (!this.contains(event.relatedTarget)) {
            swiper2.autoplay.start();
        }
    });


    /*=============================================
        =        Categories Active		      =
    =============================================*/
    var categoriesSwiper = new Swiper('.categories-active', {
        // Optional parameters
        slidesPerView: 6,
        spaceBetween: 44,
        loop: false,
        breakpoints: {
            '1500': {
                slidesPerView: 6,
            },
            '1200': {
                slidesPerView: 5,
            },
            '992': {
                slidesPerView: 4,
                spaceBetween: 30,
            },
            '768': {
                slidesPerView: 3,
                spaceBetween: 25,
            },
            '576': {
                slidesPerView: 2,
            },
            '0': {
                slidesPerView: 2,
                spaceBetween: 20,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".categories-button-next",
            prevEl: ".categories-button-prev",
        },
    });


    /*=============================================
        =        Courses Active		      =
    =============================================*/
    var coursesSwiper = new Swiper('.courses-swiper-active', {
        // Optional parameters
        slidesPerView: 4,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: false,
        breakpoints: {
            '1400': {
                slidesPerView: 4,
            },
            '1200': {
                slidesPerView: 3,
            },
            '992': {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".courses-button-next",
            prevEl: ".courses-button-prev",
        },
    });

    /*=============================================
        =        Courses Active		      =
    =============================================*/
    var coursesSwiperTwo = new Swiper('.courses-swiper-active-two', {
        // Optional parameters
        slidesPerView: 3,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: false,
        breakpoints: {
            '1500': {
                slidesPerView: 3,
            },
            '1200': {
                slidesPerView: 3,
            },
            '992': {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".courses-button-next",
            prevEl: ".courses-button-prev",
        },
    });

    /*=============================================
        =        testimonial Active		      =
    =============================================*/
    var testimonialSwiper = new Swiper('.testimonial-swiper-active', {
        // Optional parameters
        slidesPerView: 3,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 3,
            },
            '1200': {
                slidesPerView: 3,
            },
            '992': {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".testimonial-button-next",
            prevEl: ".testimonial-button-prev",
        },
    });

    /*=============================================
        =        testimonial Active		      =
    =============================================*/
    var isBusinessReviewCarousel = $('.business_testimonial').length > 0;
    var businessReviewSlides = $('.business_testimonial .swiper-slide').length;
    var testimonialSwiper = new Swiper('.testimonial-active-four', {
        // Optional parameters
        slidesPerView: isBusinessReviewCarousel ? 4 : 1,
        spaceBetween: isBusinessReviewCarousel ? 18 : 30,
        observer: true,
        observeParents: true,
        loop: !isBusinessReviewCarousel || businessReviewSlides > 4,
        centeredSlides: isBusinessReviewCarousel,
        autoplay: isBusinessReviewCarousel && businessReviewSlides > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches ? {
            delay: 4500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
            stopOnLastSlide: businessReviewSlides <= 4,
        } : false,
        breakpoints: {
            '1500': {
                slidesPerView: isBusinessReviewCarousel ? 4 : 1,
            },
            '1200': {
                slidesPerView: isBusinessReviewCarousel ? 4 : 1,
            },
            '992': {
                slidesPerView: isBusinessReviewCarousel ? 3 : 1,
                spaceBetween: isBusinessReviewCarousel ? 16 : 24,
            },
            '768': {
                slidesPerView: isBusinessReviewCarousel ? 2 : 1,
                spaceBetween: isBusinessReviewCarousel ? 16 : 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // If we need pagination
        pagination: {
            el: isBusinessReviewCarousel ? '.business-testimonial-pagination' : '.testimonial-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: ".business-testimonial-next",
            prevEl: ".business-testimonial-prev",
        },
    });
    /*=============================================
            =        testimonial Active		      =
        =============================================*/
    var shopSwiper = new Swiper('.shop-active', {
        // Optional parameters
        slidesPerView: 4,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 4,
            },
            '1200': {
                slidesPerView: 4,
            },
            '992': {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 2,
            },
            '0': {
                slidesPerView: 1,
            },
        },
    });
    /*=============================================
        =        testimonial Active		      =
    =============================================*/
    var testimonialSwiper = new Swiper('.testimonial-active-five', {
        // Optional parameters
        slidesPerView: 3,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 3,
            },
            '1200': {
                slidesPerView: 3,
            },
            '992': {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // Navigation arrows
        navigation: {
            nextEl: ".testimonial-button-next",
            prevEl: ".testimonial-button-prev",
        },
    });
    /*=============================================
        =        testimonial Active		      =
    =============================================*/
    var testimonialSwiper = new Swiper('.testimonial-active-three', {
        // Optional parameters
        slidesPerView: 1,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 1,
            },
            '1200': {
                slidesPerView: 1,
            },
            '992': {
                slidesPerView: 1,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 1,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 1,
            },
            '0': {
                slidesPerView: 1,
            },
        },
        // If we need pagination
        pagination: {
            el: '.testimonial-pagination',
            clickable: true,
        },
    });

    /*=============================================
        =          instructor active              =
    =============================================*/
    var instructor = new Swiper(".instructor-nav", {
        spaceBetween: 0,
        slidesPerView: 6,
        loop: true,
        navigation: {
            nextEl: ".instructor-button-next",
            prevEl: ".instructor-button-prev",
        },
    });
    var instructor2 = new Swiper(".instructor-active", {
        spaceBetween: 0,
        thumbs: {
            swiper: instructor,
        },
    });

    /*=============================================
    =        Brand Active		      =
=============================================*/
    var brandSwiper = new Swiper('.brand-swiper-active', {
        // Optional parameters
        slidesPerView: 6,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 6,
            },
            '1200': {
                slidesPerView: 6,
            },
            '992': {
                slidesPerView: 5,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 4,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 3,
            },
            '0': {
                slidesPerView: 2,
            },
        },
    });
    var brandSwiper = new Swiper('.brand-swiper-active-two', {
        // Optional parameters
        slidesPerView: 5,
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        loop: true,
        breakpoints: {
            '1500': {
                slidesPerView: 5,
            },
            '1200': {
                slidesPerView: 4,
            },
            '992': {
                slidesPerView: 4,
                spaceBetween: 24,
            },
            '768': {
                slidesPerView: 4,
                spaceBetween: 24,
            },
            '576': {
                slidesPerView: 3,
            },
            '0': {
                slidesPerView: 2,
            },
        },
    });

    document.querySelectorAll('.premium-brand-swiper').forEach(function (premiumBrandSlider) {
        var premiumBrandCount = Number(premiumBrandSlider.dataset.brandCount);
        var premiumBrandSlidesPerView = Math.max(1, Math.min(premiumBrandCount - 1, 4));
        var premiumBrandOptions = {
            slidesPerView: premiumBrandSlidesPerView,
            spaceBetween: 20,
            speed: 650,
            loop: premiumBrandCount > 4,
            rewind: premiumBrandCount <= 4,
            autoplay: premiumBrandCount > 1 ? {
                delay: 3200,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            } : false,
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 14,
                },
                576: {
                    slidesPerView: Math.min(premiumBrandSlidesPerView, 2),
                    spaceBetween: 16,
                },
                992: {
                    slidesPerView: premiumBrandSlidesPerView,
                    spaceBetween: 20,
                },
            },
        };
        var premiumBrandSection = premiumBrandSlider.closest('.premium-brand-area');
        if (premiumBrandCount > 4 && premiumBrandSection) {
            premiumBrandOptions.navigation = {
                nextEl: premiumBrandSection.querySelector('.premium-brand-next'),
                prevEl: premiumBrandSection.querySelector('.premium-brand-prev'),
            };
        }
        new Swiper(premiumBrandSlider, premiumBrandOptions);
    });

    /*==================================
        SVG Draw
    ====================================*/
    var $svgIconBox = $('.tg-svg');
    $svgIconBox.each(function () {
        var $this = $(this),
            $svgIcon = $this.find('.svg-icon'),
            $id = $svgIcon.attr('id'),
            $icon = $svgIcon.data('svg-icon');
        if ($id) {
            var $vivus = new Vivus($id, {
                duration: 80,
                file: $icon,
            });
            $this.on('mouseenter', function () {
                $vivus.reset().play();
            });
        }
    });



    /*===========================================
        =       TweenMax Active   =
    =============================================*/
    $(".tg-motion-effects").mousemove(function (e) {
        parallaxIt(e, ".tg-motion-effects1", 20);
        parallaxIt(e, ".tg-motion-effects2", 5);
        parallaxIt(e, ".tg-motion-effects3", -10);
        parallaxIt(e, ".tg-motion-effects4", 30);
        parallaxIt(e, ".tg-motion-effects5", -50);
        parallaxIt(e, ".tg-motion-effects6", -20);
    });
    function parallaxIt(e, target_class, movement) {
        var $wrap = $(e.target).parents(".tg-motion-effects");
        if (!$wrap.length) return;
        var $target = $wrap.find(target_class);
        var relX = e.pageX - $wrap.offset().left;
        var relY = e.pageY - $wrap.offset().top;

        TweenMax.to($target, 1, {
            x: ((relX - $wrap.width() / 2) / $wrap.width()) * movement,
            y: ((relY - $wrap.height() / 2) / $wrap.height()) * movement,
        });
    };



    /*===========================================
        =    		 Cart Active  	         =
    =============================================*/
    $(".cart-plus-minus").append('<div class="dec qtybutton">-</div><div class="inc qtybutton">+</div>');
    $(".qtybutton").on("click", function () {
        var $button = $(this);
        var oldValue = $button.parent().find("input").val();
        if ($button.text() == "+") {
            var newVal = parseFloat(oldValue) + 1;
        } else {
            // Don't allow decrementing below zero
            if (oldValue > 0) {
                var newVal = parseFloat(oldValue) - 1;
            } else {
                newVal = 0;
            }
        }
        $button.parent().find("input").val(newVal);
    });

    /*=============================================
        =    		player Active  	       =
    =============================================*/
    const player = new Plyr('#player');

    /*===========================================
          =       Odometer Active    =
    =============================================*/
    $('.odometer').appear(function (e) {
        var odo = $(".odometer");
        odo.each(function () {
            var countNumber = $(this).attr("data-count");
            $(this).html(countNumber);
        });
    });


    /*===========================================
        =        Magnific Popup    =
    =============================================*/
    $('.popup-image').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        }
    });

    /* magnificPopup video view */
    $('.popup-video').magnificPopup({
        type: 'iframe'
    });

    /*===========================================
        =        Wow Active      =
    =============================================*/
    function wowAnimation() {
        var wow = new WOW({
            boxClass: 'wow',
            animateClass: 'animated',
            offset: 0,
            mobile: false,
            live: true
        });
        wow.init();
    }


    /*===========================================
        =           Aos Active       =
    =============================================*/
    function aosAnimation() {
        AOS.init({
            duration: 1000,
            mirror: true,
            once: true,
            disable: 'mobile',
        });
    }

    /*===========================================
        =    		 Cart Active  	         =
    =============================================*/
    $(window).on("load", function () {
        if ($(".curved-circle").length) {
            $(".curved-circle").circleType({
                position: "absolute",
                dir: 1,
                radius: 280,
                forceHeight: true,
                forceWidth: true,
            });
        }
    });


    // Nice select
    $('.select_js').niceSelect();


    // Sidebar filter button
    $(".courses__sidebar_button").on("click", function () {
        $(".courses__sidebar_area").toggleClass("show");
    });

    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    })

    // Sidebar filter button
    $(".wsus__single_massage ").on("click", function () {
        $(".small_content").addClass("show");
    });
    $(".message_back_btn ").on("click", function () {
        $(".small_content").removeClass("show");
    });


})(jQuery);

var text = document.querySelector('.circle');
if (text) {
    text.innerHTML = text.textContent.replace(/\S/g, "<span>$&</span>");
    var element = document.querySelectorAll('.circle span');
    for (let i = 0; i < element.length; i++) {
        element[i].style.transform = "rotate(" + i * 13 + "deg)"
    }
}
