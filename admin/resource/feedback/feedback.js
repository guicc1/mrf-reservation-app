$(function(e) {
    let details = null;

    $(".feedback .feedback-cont .feed-table table td:last-child span").click(function() {
        details = $(this).data("id");

        if (details) {
            $(".feedback .feed-details[data-id=" + details + "]").css("display", "block");
        }
    });
});

$(document).on("click", function(e) {
    if ($(e.target).is(".feed-details")) {
        $(".feedback .feed-details").css("display", "none");
    }
});
