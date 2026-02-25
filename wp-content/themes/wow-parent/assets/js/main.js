"use strict";
// makes sure the whole site is loaded
jQuery(window).load(function () {
// will first fade out the loading animation
    jQuery(".loaded").fadeOut();
    // will fade out the whole DIV that covers the website.
    jQuery(".preloader").delay(1000).fadeOut("slow");
});




jQuery(document).ready(function ($) {



    /*---------------------------------------------*
     * STICKY TRANSPARENT NAVIGATION 
     ---------------------------------------------*/


    var windowWidth = $(window).width();

    if (windowWidth > 767) {
        $(".navbar-1").addClass('custom-nav');
// fade in .sticky_navigation
        $(window).scroll(function () {
            if ($(this).scrollTop() > 100) {
                $('.navbar-1').addClass('scroll-nav animated fadeIn');
                $('.navbar-1').removeClass('custom-nav');
            } else {
                $('.navbar-1').addClass('custom-nav');
                $('.navbar-1').removeClass('scroll-nav animated fadeIn');
            }
        });
    }


    /*---------------------------------------------*
     *  HIDE NAVIGATION 
     ---------------------------------------------*/

//    var windowWidth = $(window).width();
//    if (windowWidth > 767) {
// hide navigation
    $(".hide-nav").hide();
    //}
    /*---------------------------------------------*
     * STICKY HIDE NAVIGATION 
     ---------------------------------------------*/

    var windowWidth = $(window).width();
    if (windowWidth > 767) {
// hide .sticky_navigation first
        $(".hide-scroll-nav").hide();
// fade in .sticky_navigation
        $(window).scroll(function () {
            if ($(this).scrollTop() > 100) {
                $('.hide-scroll-nav').fadeIn(500);
            } else {
                $('.hide-scroll-nav').fadeOut(500);
            }
        });

    }




    /*---------------------------------------------*
     * LOCAL SCROLL
     ---------------------------------------------*/

    $('#main-navbar').localScroll();
    $('.anchor').localScroll();




    /*---------------------------------------------*
     * WOW
     ---------------------------------------------*/
    var wow = new WOW({
        mobile: false // trigger animations on mobile devices (default is true)
    });
    wow.init();




    /* ------------------------------------------------=
     ---=  MAILCHIMP                 ------
     ---------------------------------------------------= */
    //Replace this with your own mailchimp post URL. Don't remove the "". Just paste the url inside "".  
    $('#mailchimp-body').ajaxChimp({
        callback: mailchimpCallback,
        url: MailChimpUrl

    });
    $('#mailchimp-body2').ajaxChimp({
        callback: mailchimpCallback,
        url: MailChimpUrl

    });
    $('#mailchimp-home').ajaxChimp({
        callback: mailchimpCallback,
        url: MailChimpUrl

    });
    
    $('#mailchimp').ajaxChimp({
        callback: mailchimpCallback,
        url: MailChimpUrl //Replace this with your own mailchimp post URL. Don't remove the "". Just paste the url inside "".  
    });
    function mailchimpCallback(resp) {
        if (resp.result === 'success') {
            $('.subscription-success').html('<h4><i class="fa fa-check"></i> ' + resp.msg + '</h4>').fadeIn(1000);
            $('.subscription-error').fadeOut(500);
        } else if (resp.result === 'error') {
            $('.subscription-error').html('<h4><i class="fa fa-times-circle"></i> ' + resp.msg + '</h4>').fadeIn(1000);
        }
    }




    /* ------------------------------------------------=
     ---=  ACCORDIAN                 ------
     ---------------------------------------------------= */

//    function toggleChevron(e) {
//        $(e.target)
//                .prev('.panel-heading')
//                .find("i.indicator")
//                .toggleClass('glyphicon-plus-sign glyphicon-minus-sign');
//    }
//    $('#accordion').on('hidden.bs.collapse', toggleChevron);
//    $('#accordion').on('shown.bs.collapse', toggleChevron);
//    $('#accordion2').on('hidden.bs.collapse', toggleChevron);
//    $('#accordion2').on('shown.bs.collapse', toggleChevron);
//
//

    /* ------------------------------------------------=
     ---=  FITVIDS              ------
     ---------------------------------------------------= */


    // Target your .container, .wrapper, .post, etc.
//    $('.describe-video').fitVids();





    /* ------------------------------------------------=
     ---=  COUNTER                 ------
     ---------------------------------------------------= */

    $('.countdown').each(function () {
        $(this).countdown({
            until: new Date($(this).attr('data-date'))
        });
    });

    /* ---------------------------------------------------------------------
     NIVO LIGHT BOX
     ---------------------------------------------------------------------= */


    $('.screenshots a').nivoLightbox({
        effect: 'fadeScale'
    });


    $('.portfolio a').nivoLightbox({
        effect: 'fadeScale',
        theme: 'default'
    });


    /* ---------------------------------------------------------------------
     Carousel
     ---------------------------------------------------------------------= */


    

    jQuery('.screenshots').owlCarousel({
        responsiveClass: true,
        autoplay: true,
        items: 4,
        loop: true,
        margin: 20,
        dots: true,
        autoplayHoverPause: true,
        responsive: {
            // breakpoint from 0 up
            // breakpoint from 480 up
            0: {
                items: 1
            },
            480: {
                items: 2
            },
            // breakpoint from 768 up
            768: {
                items: 2
            },
            980: {
                items: 4
            }
        }
    });

    jQuery('.statistic-counter').counterUp({
        delay: 10,
        time: 2000
    });



    /* ------------------------------------------------=
     ---=  Video Player                ------
     ---------------------------------------------------= */


    $(".player").YTPlayer();



    /* ------------------------------------------------=
     ---=  Skills                ------
     ---------------------------------------------------= */

    $('.chart').appear();
    $('.chart').on('appear', loadCharts);
    function loadCharts() {
        $('.chart').easyPieChart({
            easing: 'easeOutBounce',
            animate: 2000,
            scaleColor: false,
            lineWidth: 12,
            lineCap: 'square',
            size: 150,
            trackColor: '#EDEDED',
            barColor: BarColor,
            onStep: function (from, to, percent) {
                $(this.el).find('.percent').text(Math.round(percent));
            }
        });

    }


    /* ------------------------------------------------=
     ---=  Slider for WP                ------
     ---------------------------------------------------= */

    jQuery('.carousel-inner').find('.item:first').addClass('active');


    /* ------------------------------------------------=
     ---=  Twitter                ------
     ---------------------------------------------------= */





    //var formSelector = ;

    fwForm.initAjaxSubmit({
        //selector: 'form[some-custom-attribute].or-some-class'
        selector: 'form[data-fw-form-id="fw_form"]'
    });


//Share
    $('#share').share({
        networks: ['facebook', 'pinterest', 'googleplus', 'twitter', 'linkedin', ]
    });

});



