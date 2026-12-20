$(function(){

    var indBtn = $(".details-cont .done span");
    var indStat = $(".details-cont .content p span#stat");

    let id, facility = null;
    var onprog = $("input#onprog");
    var onque = $("input#onque");

    onprog.click( function(){
        id = $(this).data("id");
        facility = $(this).data("facility");


        if(id !== null && facility !== null){
            if(facility === "Basketball Court"){
                $('.res-details[data-id="' + id + '"][data-facility="' + facility +'"]').css("display", "block");
            }else{
                $('.res-details[data-id="' + id + '"][data-facility="' + facility +'"]').css("display", "block");
            }
        }
    });



    indBtn.click( function(){
        var indID = indBtn.attr("id");

        if(indID == "start"){
            indBtn.css("background-color", "#CC3A40");
            indBtn.text("End");
            indStat.css("color", "#da7836");
            indStat.text("In Progress");
            indBtn.attr("id", "end");
        }else if(indID == "end"){
            indBtn.css("background-color", "rgb(31, 31, 31)");
            indBtn.text("Done");
            indStat.css("color", "#95a06c");
            indStat.text("Completed");
            indBtn.attr("id", "done");
        }else{
            $(".details").hide();
        }
    });
    

    $(".tdrop .toption.selected").click( function(){
        var drop = $(".tdrop .dropopt").css("display");

        if(drop === "none"){
            $(".tdrop .dropopt").css("display","block");
            $(".tdrop img").css("rotate", "180deg");
        }else{
            $(".tdrop .dropopt").css("display","none");
            $(".tdrop img").css("rotate", "0deg");
        }
    });

    $(".tdrop .dropopt .toption").click(function(){


        $(".tdrop span.toption").removeClass("select");
        $(this).addClass("select");

        $(".tdrop .toption.selected").text($(".tdrop .dropopt span.toption.select").text());
        $(".tdrop form #selected").val($(".tdrop .toption.selected").text());

        $(".tdrop #filter").submit();

    });

    $(".tfacility .dropopt .toption").click(function(){
        $(".tfacility span.toption").removeClass("select");
        $(this).addClass("select");

        $(".tfacility .toption.selected").text($(".tfacility .dropopt span.toption.select").text());
        $(".tdrop form #selected").val($(".tfacility .toption.selected").text());

        $(".tdrop #filter").submit();
    });

    $(".tfacility .toption.selected").click( function(){
        var drop = $(".tfacility .dropopt").css("display");
        var rotate = $(".tfacility .tdrop img").css("rotate");

        if(drop === "none"){
            $(".tfacility .dropopt").css("display","block");
            $(".tfacility img").css("rotate", "180deg");
        }else{
            $(".tfacility .dropopt").css("display","none");
            $(".tfacility img").css("rotate", "0deg");
        }
    });

    $(".trecords table tr").click( function(){
        $(".trecords table tr").css("background-color", "");
        $(this).css("background-color", "rgb(204, 58, 64, .15)");

        $(".view .view-btn").css("opacity", "1");
        $(".view .view-btn").css("pointer-events", "all");
    });

    $(".details-cont .done span#done").click( function(){
        $(".details").hide();
    });

    $(".res-details .title span").click( function(){
        $('.res-details').css("display", "none");
    });
});



$(document).click(function(e){
    if ($(e.target).closest(".tdrop .toption.selected").length === 0) {
        $(".tdrop .dropopt").css("display","none");
        $(".tdrop img").css("rotate", "0deg");
    }

    if ($(e.target).closest(".tfacility .toption.selected").length === 0) {
        $(".tfacility .dropopt").css("display","none");
        $(".tfacility img").css("rotate", "0deg");
    }
});


if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}