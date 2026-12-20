let inputs = document.querySelectorAll("#verif-text");
let button = document.getElementById("#reg-btn");


window.addEventListener("load", () => inputs[0].focus());

inputs.forEach((input) => {
    input.addEventListener("input", () => {
        let currInput = input;
        let nextInput = input.nextElementSibling;

        if(currInput.value.length > 1){
            currInput.value = currInput.value.slice(1);
        }

        if(nextInput !== null && nextInput.hasAttribute("disabled") && currInput.value !== ""){
            nextInput.removeAttribute("disabled")
            nextInput.focus();
        }

        if(!inputs[inputs.length - 1].disabled && inputs[inputs.length - 1].value !==""){
            $("#reg-btn").css("pointer-events", "auto");
            $("#reg-btn").css("background-color", "#1f1f1f");
        }
        else
        {
            $("#reg-btn").css("pointer-events", "none");
            $("#reg-btn").css("background-color", "#1f1f1fd9");
        }

        input.addEventListener("keyup", (e) => {
            if(e.key === "Backspace"){
                if(input.previousElementSibling !== null){
                    e.target.value = "";
                    e.target.setAttribute("disabled", true);
                    input.previousElementSibling.focus();
                }
            }
        });
    });
});

$(window).on("hashchange", function() {
    var hash = window.location.hash.substring(1);
  
    // if (!hash) {
    //   window.location.hash = "#home";
    // }
  
    $("#navs #navs-btn").removeClass("active");
  
    var activeLink = $("#navs #navs-btn[href='#" + hash + "']");
    if (activeLink) {
      activeLink.addClass("active");
    }
  
    var targetSection = $("#" + hash);
    if (targetSection.length) {
      targetSection.scrollIntoView({ behavior: "smooth" });
    }
  });
  
  $(document).ready(function() {
    $(window).trigger("hashchange");

  });



$(window).on("load", function(){

    if(window.matchMedia("(max-width: 800px)").matches){
        $("#register").css("width", "100%");
        $("#login").css("width", "0%");
        $("#form-verif").css("opacity", "1");

        $(".logo img").css("width", "4rem");
        $(".logo img").css("left", "30%");
    }
    else
    {
        $(".logo").animate({right: "0"}, 8);
        $("#register").css("width", "70%");
        $("#login").css("width", "30%");
        $(".logo").css("width", "63.3%");
        $("#form-verif").css("opacity", "1");
    }

    if (window.location.href.includes("resend1")) {
        startCountdown();
      }
  
    function startCountdown() {
        var countdownTime = 10;
        var resendLink = $("#resend a");
        var countdownText = $("#countdown");

        resendLink.css("pointer-events", "none");
        resendLink.css("color", "#F5F5F5");

        countdownText.show();

        var countdownInterval = setInterval(function() {
            countdownText.text("(" + countdownTime + "s)");
            countdownTime--;

            if (countdownTime < 0) {
                clearInterval(countdownInterval);

                resendLink.css("pointer-events", "auto");
                resendLink.css("color", "#f1f1f1");
                countdownText.hide();

                var url = new URL(window.location.href);
                url.searchParams.delete("resend1");
                window.history.replaceState(null, null, url.toString());
            }
        }, 1000);
    }

        if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

    if('serviceWorker' in navigator){
        navigator.serviceWorker.register('/service-worker.js');
    }
});

