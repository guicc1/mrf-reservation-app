$(function(){
  $(".vacancy .titles .caption img").hover( function(){
    $(".info").css("display", "block");
  });

  $(".vacancy .titles .caption img").mouseleave( function(){
      $(".info").css("display", "none");
  });

  $(".vacancy .titles p#title.facility img").on("click", function(){
    var rotate = $(".vacancy .titles p#title.facility img").css("rotate");

    if(rotate === "0deg"){
      $(".vacancy .titles p#title.facility img").css("rotate", "-180deg");
    }else{
      $(".vacancy .titles p#title.facility img").css("rotate", "0deg");
    }
  });

});

