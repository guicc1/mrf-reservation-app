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

  
  if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}


    if(window.matchMedia("(max-width: 800px)").matches){
      $("#login").css("width", "100%");
      $("#register").css("width", "0%");
      $("#form-log").css("opacity", "1");

      $(".logo img").css("width", "4rem");
      $(".logo img").css("left", "-30%");
    }
    else
    {
      $(".logo").animate({left: "0"}, 8);
      $("#login").css("width", "70%");
      $("#register").css("width", "30%");
      $(".logo").css("width", "63.3%");
      $("#form-log").css("opacity", "1");
    }
  
});

$( function(){

  var pass = $("div#login form#form-log input#pass");

  $(".log-container #login #form-log span#see.hide-pass").click( function(){

    var see = $(".log-container #login #form-log span#see.pass");

    if(see.hasClass("hide-pass")){

      see.removeClass("hide-pass");
      see.addClass("see-pass");

      pass.css({
        "background-image": "url(/assets/view1.png)", 
        "background-position": "right 1rem top .5rem"
      });

      pass.attr("type", "text");

    }else{
      see.removeClass("see-pass");
      see.addClass("hide-pass");

      pass.css({
        "background-image": "url(/assets/view.png)", 
        "background-position": "right 1rem top .4rem"
      });

      pass.attr("type", "password");

    }
  });

    // Service Worker Registration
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
});

