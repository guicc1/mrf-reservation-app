$(function(){

    $(".nav .nav-cont span").click(function(){

        var nav = $(".nav-cont span li").css("display");
        
        if(nav === "none"){
            $(".nav").css("width", "12rem");
            $("body div.conts").css("width","calc(100% - 12rem)");
            $(".logo a img").css("margin", "0 auto");
            $(".logo a img").css("width", "4rem");
            $(".logo").css("margin", "0 auto");
            $(".nav-cont a img").css("margin-right", "1.1rem");
            $(".nav-cont span img").css("margin-right", "1.1rem");
            $(".nav-cont a li").css("display", "block");
            $(".nav-cont span li").css("display", "block");
            $(".nav-cont a li").css("opacity", "1");
            $(".nav-cont span li").css("opacity", "1");
            $(".nav-cont a").css("border-radius", "0");
            $(".nav-cont span").css("border-radius", "0");
        }else{
            $(".nav").css("width", "3.5rem");
            $("body div.conts").css("width","calc(100% - 3.5rem)");
            $(".logo a img").css("margin", "1.26rem auto");
            $(".logo a img").css("width", "1.5rem");
            $(".logo").css("margin", "0");
            $(".nav-cont a img").css("margin", "0");
            $(".nav-cont span img").css("margin", "0");
            $(".nav-cont span li").css("display", "none");
            $(".nav-cont a li").css("display", "none");
            $(".nav-cont a li").css("opacity", "0");
            $(".nav-cont span li").css("opacity", "0");
            $(".nav-cont a").css("border-radius", "30px");
            $(".nav-cont span").css("border-radius", "30px");
        }
      });

    function checkScreenSizeAndRedirect() {
        if (window.matchMedia("(max-width: 768px)").matches) {
            window.location.href = "../loginreg/logout.php?error=true";
        }else{
            document.body.style.visibility = "visible";
        }
    }

    checkScreenSizeAndRedirect();

    $(window).resize(function () {
        checkScreenSizeAndRedirect();
    });
});
