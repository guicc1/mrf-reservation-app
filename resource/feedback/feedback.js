$(function(){

    var rate = $("input#rate");

    $(".feed-type .feed-selected").click( function(){
        var rotate = $(".feed-type .feed-drop img").css("rotate");

        if(rotate === "0deg"){
            $(".feed-type .feed-drop img").css("rotate", "180deg");
            $(".feed-type .feed-opt").css("display", "block");
        }else{
            $(".feed-type .feed-drop img").css("rotate", "0deg");
            $(".feed-type .feed-opt").css("display", "none");
        }
    });

    $(".feed-facility .feed-selected").click( function(){
        var rotate = $(".feed-facility .feed-drop img").css("rotate");

        if(rotate === "0deg"){
            $(".feed-facility .feed-drop img").css("rotate", "180deg");
            $(".feed-facility .feed-opt").css("display", "block");
        }else{
            $(".feed-facility .feed-drop img").css("rotate", "0deg");
            $(".feed-facility .feed-opt").css("display", "none");
        }
    });

    $(".rating span:nth-child(2)").click( function(){
        $(".rating span:not(span:first-child)").removeClass("rate1");
        $(".rating span:not(span:first-child)").removeClass("rate2");
        $(".rating span:not(span:first-child)").removeClass("rate3");
        $(".rating span:not(span:first-child)").removeClass("rate4");
        $(".rating span:not(span:first-child)").removeClass("rate5");

        $(".rating span:nth-child(2)").addClass("rate1");

        rate.val(1);
    });

    $(".rating span:nth-child(3)").click( function(){
        $(".rating span:not(span:first-child)").removeClass("rate1");
        $(".rating span:not(span:first-child)").removeClass("rate2");
        $(".rating span:not(span:first-child)").removeClass("rate3");
        $(".rating span:not(span:first-child)").removeClass("rate4");
        $(".rating span:not(span:first-child)").removeClass("rate5");

        $(".rating span:nth-child(2)").addClass("rate2");
        $(".rating span:nth-child(3)").addClass("rate2");

        rate.val(2);
    });

    $(".rating span:nth-child(4)").click( function(){
        $(".rating span:not(span:first-child)").removeClass("rate1");
        $(".rating span:not(span:first-child)").removeClass("rate2");
        $(".rating span:not(span:first-child)").removeClass("rate3");
        $(".rating span:not(span:first-child)").removeClass("rate4");
        $(".rating span:not(span:first-child)").removeClass("rate5");

        $(".rating span:nth-child(2)").addClass("rate3");
        $(".rating span:nth-child(3)").addClass("rate3");
        $(".rating span:nth-child(4)").addClass("rate3");

        rate.val(3);
    });

    $(".rating span:nth-child(5)").click( function(){
        $(".rating span:not(span:first-child)").removeClass("rate1");
        $(".rating span:not(span:first-child)").removeClass("rate2");
        $(".rating span:not(span:first-child)").removeClass("rate3");
        $(".rating span:not(span:first-child)").removeClass("rate4");
        $(".rating span:not(span:first-child)").removeClass("rate5");

        $(".rating span:nth-child(2)").addClass("rate4");
        $(".rating span:nth-child(3)").addClass("rate4");
        $(".rating span:nth-child(4)").addClass("rate4");
        $(".rating span:nth-child(5)").addClass("rate4");

        rate.val(4);
    });

    $(".rating span:nth-child(6)").click( function(){
        $(".rating span:not(span:first-child)").removeClass("rate1");
        $(".rating span:not(span:first-child)").removeClass("rate2");
        $(".rating span:not(span:first-child)").removeClass("rate3");
        $(".rating span:not(span:first-child)").removeClass("rate4");
        $(".rating span:not(span:first-child)").removeClass("rate5");

        $(".rating span:nth-child(2)").addClass("rate5");
        $(".rating span:nth-child(3)").addClass("rate5");
        $(".rating span:nth-child(4)").addClass("rate5");
        $(".rating span:nth-child(5)").addClass("rate5");
        $(".rating span:nth-child(6)").addClass("rate5");

        rate.val(5);
    });

    $(".rating span:nth-child(6)").click();

    $("div.send").on("click", function(){
        $("form#feedback").submit();
    });

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
});



$(document).click( function(e){
    if ($(e.target).closest(".feed-facility .feed-selected").length === 0) {
        $(".feed-facility .feed-opt").css("display","none");
        $(".feed-facility .feed-drop img").css("rotate", "0deg");
    }

    if ($(e.target).closest(".feed-type .feed-selected").length === 0) {
        $(".feed-type .feed-opt").css("display","none");
        $(".feed-type .feed-drop img").css("rotate", "0deg");
    }
});