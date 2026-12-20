$( function(){

    $("div.reset span").on("click", function(){
        var show = $("div.reset span");
        var passInp = $("div.reset input#newpass");
        var cpassInp = $("div.reset input#newcpass");

        if(show.attr("id") === "show"){
            show.attr("id", "hide");
            passInp.attr("type", "text");
            cpassInp.attr("type", "text");
            show.text("Hide Password");
        }else if(show.attr("id") === "hide"){
            show.attr("id", "show");
            passInp.attr("type", "password");
            cpassInp.attr("type", "password");
            show.text("Show Password");
        }
    });

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
});