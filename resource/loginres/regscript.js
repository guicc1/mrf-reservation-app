$(window).on("hashchange", function() {
    var hash = window.location.hash.substring(1);
  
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
    $("#form-reg").css("opacity", "1");

    $(".logo img").css("width", "4rem");
    $(".logo img").css("left", "30%");
  }
  else
  {
    $(".logo").animate({right: "0"}, 8);
    $("#register").css("width", "70%");
    $("#login").css("width", "30%");
    $(".logo").css("width", "63.3%");
    $("#form-reg").css("opacity", "1");
  }

  if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}

});

$( function(){

  var firstname = $("div#register form#form-reg input#first");
  var lastname = $("div#register form#form-reg input#last");
  var email = $("div#register form#form-reg input#email");
  var user = $("div#register form#form-reg input#user");
  var pass = $("div#register form#form-reg input#pass");
  var cpass = $("div#register form#form-reg input#cpass");
  var regBtn = $("div#register form#form-reg input#reg-btn");

  cpass.css("background-color", "#BD363B");
  cpass.attr("disabled", "disabled");

  pass.on("focus", function(){
    $("div.remind").fadeOut(0);

    pass.on("input", function(){

      if(pass.val() !== ""){
        cpass.css("background-color", "#CC3A40");
        cpass.removeAttr("disabled");
        cpass.css("pointer-events", "all");
      }else{
        cpass.css("background-color", "#BD363B");
        cpass.attr("disabled", "disabled");
        cpass.css("pointer-events", "none");
      }
    });

  });

  cpass.on("focus", function(){

    cpass.on("input", function(){
      var see = $(".log-container #register #form-reg span#see.cpass");

      if(cpass.val() !== pass.val()){
        regBtn.css("pointer-events", "none");
        $("div.remind").fadeIn(1000);
        $("div.remind span#message").html("Password confirmation don't match. Please try again!");
      }else{
        regBtn.css("pointer-events", "all");
        $("div.remind").fadeOut(100);
      }

      see.css("pointer-events", "all");
    });
  });

  pass.focusin( function(){

      var passInfo = $("p#req");

      passInfo.fadeIn(300);
      passInfo.css("display", "inline-block");

    });

  pass.focusout( function(){

    var passInfo = $("p#req");

    passInfo.css("display", "inline-block");
    passInfo.fadeOut(300);
 
  });


  $(".log-container #register #form-reg span#see.hide-pass").click( function(){

    var see = $(".log-container #register #form-reg span#see.pass");

    if(see.hasClass("hide-pass")){

      see.removeClass("hide-pass");
      see.addClass("see-pass");

      pass.css({
        "background-image": "url(/assets/eye1.png)", 
        "background-position": "right 1rem top .5rem"
      });

      pass.attr("type", "text");

    }else{
      see.removeClass("see-pass");
      see.addClass("hide-pass");

      pass.css({
        "background-image": "url(/assets/eye.png)", 
        "background-position": "right 1rem top .3rem"
      });

      pass.attr("type", "password");

    }
  });

  $(".log-container #register #form-reg span#see.cpass").click( function(){

    var see = $(".log-container #register #form-reg span#see.cpass");

    if(see.hasClass("hide-cpass")){

      see.removeClass("hide-cpass");
      see.addClass("see-cpass");

      cpass.css({
        "background-image": "url(/assets/eye1.png)", 
        "background-position": "right 1rem top .5rem"
      });

      cpass.attr("type", "text");

    }else{
      see.removeClass("see-cpass");
      see.addClass("hide-cpass");

      cpass.css({
        "background-image": "url(/assets/eye.png)", 
        "background-position": "right 1rem top .3rem"
      });

      cpass.attr("type", "password");

    }
  });
  
  
});

if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js').then(function (registration) {
      console.log('Service Worker registered with scope:', registration.scope);
  }).catch(function (error) {
      console.error('Service Worker registration failed:', error);
  });
}

// Install Button Setup
let deferredPrompt;
const installButtonDiv = $('#divInstallApp');

// Initially hide the div
installButtonDiv.hide();

// Listen for the beforeinstallprompt event
window.addEventListener('beforeinstallprompt', (event) => {
    // Prevent the default mini-info bar or install prompt
    event.preventDefault();
    deferredPrompt = event;

    // Show the div with the install and close buttons
    installButtonDiv.show();
    installButtonDiv.html(`
      <button id="installApp" class="btn btn-outline-secondary ms-1">Install</button> <p id="ins-text">Install now our FRS Reservation App for better experience! </p>
      <button id="closeInstallPrompt" class="btn btn-link text-decoration-none" style="float: right;">✖</button>
    `);

    // Handle the install button click
    $('#installApp').on('click', function () {
        deferredPrompt.prompt(); // Show the install prompt
        deferredPrompt.userChoice.then(function (choiceResult) {
            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the install prompt');
            } else {
                console.log('User dismissed the install prompt');
            }
            deferredPrompt = null; // Reset the prompt
            installButtonDiv.hide(); // Hide the div after user's choice
        });
    });

    // Handle the close button click
    $('#closeInstallPrompt').on('click', function () {
        installButtonDiv.hide(); // Hide the div
    });
});

// Listen for the appinstalled event
window.addEventListener('appinstalled', () => {
    console.log('PWA installed successfully');
    installButtonDiv.hide(); // Hide the div after installation
});