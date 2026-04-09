jQuery(document).ready(function($) {
    $('.testimonial-slider-init').slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        speed: 500,
        autoplay: its_settings.autoplay,
        autoplaySpeed: parseInt(its_settings.speed),
        dots: its_settings.dots,
        arrows: its_settings.arrows,
        prevArrow: '<button type="button" class="slick-prev">Previous</button>',
        nextArrow: '<button type="button" class="slick-next">Next</button>',
        responsive: [
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});