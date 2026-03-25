jQuery(document).ready(function () {

    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        });
    }

  if (jQuery("header").length) {
    var scrollTrigger = 100, // px
      activeTop = function () {
        var scrollTop = jQuery(window).scrollTop();
        if (scrollTop > scrollTrigger) {
          jQuery("header").addClass("active");
        } else {
          jQuery("header").removeClass("active");
        }
      };
    activeTop();
    jQuery(window).on("scroll", function () {
      activeTop();
    });
  }

    jQuery(".header-slider").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: true,
        dots: false,
        autoplay: true,
        infinite: true,
        arrows: false,
        autoplaySpeed: 2000,
    });

    jQuery('.header-button a[href^="#"]').on("click", function (e) {
        e.preventDefault();
        var target = this.hash;
        var $target = jQuery(target);
        var offset = (jQuery(window).width() <= 991) ? $target.offset().top - 130 : $target.offset().top - 50;
        jQuery("html, body")
            .stop()
            .animate(
                {
                    scrollTop: offset,
                },
                900,
                "swing",
                function () {
                    // window.location.hash = target;
                }
            );
    });

});