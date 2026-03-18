jQuery(document).ready(function ($) {

        $("#events-hero-search").on("submit", function (e) {

        e.preventDefault();

        var city = $("#event_city").val();
        var country = $("#event_country").val();
        var speaker = $("#event_speaker").val();

        $.ajax({
        url: events_ajax.ajax_url,
        type: "POST",
        data: {
        action: "events_ajax_search",
        city: city,
        country: country,
        speaker: speaker
        },
        beforeSend: function(){
        $("#events-results").html("<p>Loading events...</p>");
        },
        success: function (response) {

        $("#events-results").html(response);

        }
        });

    });
jQuery(document).ready(function ($) {

$("#events-hero-search").on("submit", function (e) {

    e.preventDefault();

    var city = $("#event_city").val();
    var country = $("#event_country").val();
    var speaker = $("#event_speaker").val();

    $.ajax({
    url: events_ajax.ajax_url,
    type: "POST",
    data: {
    action: "events_ajax_search",
    city: city,
    country: country,
    speaker: speaker
    },
    beforeSend: function(){
    $("#events-results").html("<p>Loading events...</p>");
    },
    success: function (response) {
    $("#events-results").html(response);
    }
    });

    });

});
});






jQuery(document).ready(function($){
    var loader = $('#events-loader');
    var grid = $('#events-grid');

    function loadEvents(keyword, event_cat){
        grid.empty();     
        loader.show();    

        $.ajax({
            url: events_ajax.ajax_url, 
            type: 'POST',
            data: {
                action: 'load_events',
                keyword: keyword,
                event_cat: event_cat
            },
            success: function(response){
                grid.html(response);      
                loader.hide();          
            },
            error: function(){
                grid.html('<p>Error loading events.</p>');
                loader.hide();
            }
        });
    }

    // AJAX search form
    $('#events-search-form').on('submit', function(e){
        e.preventDefault();  // prevent page reload
        var keyword = $('input[name="keyword"]').val();
        var event_cat = $('select[name="event_cat"]').val();
        loadEvents(keyword, event_cat);
    });
});

// ================= NOTIFY POPUP =================
document.addEventListener("DOMContentLoaded", function () {

    const notifyBtn = document.getElementById("notifyBtn");
    const popup = document.getElementById("notifyPopup");
    const closePopup = document.querySelector(".close-popup");

    const form = document.getElementById("notifyForm");
    const toast = document.getElementById("successToast");
    const toastClose = document.querySelector(".toast-close");

    // OPEN POPUP
    if (notifyBtn) {
        notifyBtn.addEventListener("click", () => {
            popup.style.display = "flex";
        });
    }

    // CLOSE POPUP
    if (closePopup) {
        closePopup.addEventListener("click", () => {
            popup.style.display = "none";
        });
    }

    // SUBMIT FORM (AJAX)
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append("action", "save_notify_user");

            fetch(events_ajax.ajax_url, {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {

                popup.style.display = "none";

                if (data.success) {
                    showToast(data.data); // "Saved" or "Already registered"
                } else {
                    showToast("Something went wrong");
                }

                form.reset();
            })
            .catch(() => {
                showToast("Error sending request");
            });
        });
    }

    function showToast(message) {
        document.getElementById("toastMessage").innerText = message;
        toast.style.display = "flex";

        setTimeout(() => {
            toast.style.display = "none";
        }, 3000);
    }

    if (toastClose) {
        toastClose.addEventListener("click", () => {
            toast.style.display = "none";
        });
    }

});