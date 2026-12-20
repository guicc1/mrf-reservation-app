
let deferredPrompt = null;
let installButtonDiv = null;

function showInstallPrompt() {

    if (!deferredPrompt || !installButtonDiv) {
        return;
    }

    installButtonDiv.show();

    installButtonDiv.html(`
        <button id="installApp" class="btn btn-outline-secondary ms-1">Install</button>
        <p id="ins-text">Install now our FRS Reservation App for better experience!</p>
        <button id="closeInstallPrompt" class="btn btn-link text-decoration-none" style="float: right;"><b>x</b></button>
    `);

    $('#installApp').off('click').on('click', function () {

        deferredPrompt.prompt();

        deferredPrompt.userChoice.then(function (choiceResult) {

            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the install prompt');
            } else {
                console.log('User dismissed the install prompt');
            }

            deferredPrompt = null;
            installButtonDiv.hide();

        });

    });

    $('#closeInstallPrompt').off('click').on('click', function () {
        installButtonDiv.hide();
    });
}


window.addEventListener('beforeinstallprompt', (event) => {

    console.log("INSTALL PROMPT EVENT FIRED");

    event.preventDefault();
    deferredPrompt = event;

    showInstallPrompt();

});

$(function() {

    $("html").css(
        "overflow",
        $("div.loading-screen").is(":visible") ? "hidden" : "auto"
    );

    setTimeout(function () {
        console.log("LOADING SCREEN TIMEOUT FIRED");
        
        $("div.loading-screen").fadeOut(100, function(){
            $("html").css("overflow", "auto");
        });

        let url = new URL(window.location.href);
        url.searchParams.delete("loaded");
        url.searchParams.set("loaded", "true");

        window.history.pushState(null, null, url.toString());

    }, 3000);
    
    $(".acc #carret").on("click", function(){
      var rotate = $(".acc #carret").css("rotate");

      if(rotate === "0deg"){
        $(".acc #carret").css("rotate", "180deg");
        $(".content #accopt").css("display", "block");
        $(".content #accopt").css("opacity", "1");
      }else{
        $(".acc #carret").css("rotate", "0deg");
        $(".content #accopt").css("display", "none");
        $(".content #accopt").css("opacity", "0");
      }
    });

    $(".menu").on("click", function() {
      var left = parseInt($(".container").css("left"));
  
      if (left === -251) {
        $(".container").css({"left": 0});
      } else {
        $(".container").css({"left": -251});
      }
    });

    var left = $(".scroller.scroll1");
    var right = $(".scroller.scroll2");
    var container = $(".home-content");

    right.on("click", function(){
      var screen = $(".home-content").width();
      $(".home-content").scrollLeft($(".home-content").scrollLeft() + screen);
    });

    left.on("click", function(){
      var screen = $(".home-content").width();
      $(".home-content").scrollLeft($(".home-content").scrollLeft() - screen);
    });

    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('../service-worker.js').then(function (registration) {
          console.log('Service Worker registered with scope:', registration.scope);
      }).catch(function (error) {
          console.error('Service Worker registration failed:', error);
      });
    }
    
    installButtonDiv = $('#divInstallApp');
    
    installButtonDiv.hide();

    if(deferredPrompt) {
        showInstallPrompt();
    }

    window.addEventListener('appinstalled', () => {
        console.log('PWA installed successfully');
        installButtonDiv.hide();
    });
});

$(document).on('click', function (e) {
  if ($(e.target).closest(".acc #carret").length === 0 && $(e.target).closest(".content #accopt").length === 0) {
    $(".acc #carret").css("rotate", "0deg");
    $(".content #accopt").css("display", "none");
    $(".content #accopt").css("opacity", "0");
  }

  if ($(e.target).closest(".content").length === 0) {
    $(".container").css({"left": -251});
  }

  var display = $("div.display");
  var dispimg = $("div.display img");

  $("div.fourth div.content div.photos img").on("click", function(){
    var image = $(this).attr("src");
    display.css("display", "flex");
    dispimg.attr("src", image);
  });

  $("div.display span").on("click", function(){
    display.css("display", "none");
  });
});


  if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}

$(window).scroll(function() {

  if(window.matchMedia("(max-width: 800px)").matches){
    return;
  }
  else
  {
    var scrollTop = $(window).scrollTop();

    if (scrollTop > 10) {
      $("#navs").css("line-height", "4.5rem");
      $("#logo").css("max-width", "4.5rem")
      $("#logo").css("top", "1.7rem")
      $("#logo").css("left", "6%")
    } else {
      $("#navs").css("line-height", "5rem");
      $("#logo").css("max-width", "5rem")
      $("#logo").css("top", "1.85rem")
      $("#logo").css("left", "5.5%")
    }
  }

});

const navigation = document.querySelector(".content");
const navHeight = navigation.offsetHeight;

document.documentElement.style.setProperty("--scroll-padding", navHeight + "px");

