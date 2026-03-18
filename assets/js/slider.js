jQuery(document).ready(function($){

    $('.events-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000
    });

});


jQuery(document).ready(function ($) {

$("#events-hero-search").on("submit", function (e) {

e.preventDefault();

var search = $("#hero_event_search").val();

$.ajax({
url: events_ajax.ajax_url,
type: "POST",
data: {
action: "events_ajax_search",
search: search
},
success: function (response) {

$("#events-results").html(response);

}
});

});

});