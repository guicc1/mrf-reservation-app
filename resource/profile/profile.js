$( function(){


    var form = $("form#prof-frm");
    var form1= $("form#prof-frm1");
    var name = $(".profile-info input[name=name]");
    var email = $(".profile-info input[name=email]");
    var contact = $(".profile-info input[name=contact]");
    var user = $(".account input[name=user]");
    var pass = $(".account input[name=pass]");

    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var passPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}$/;

    // alert(user.val());

    $(".edit-btn span").click( function(){
        var edit = $(".edit-btn span").text();

        if(edit === "Done"){
            if(name.val() === "" || name.val() === null){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("Name cannot be empty. Format: First name M.I. Last name");
            }else if(!emailPattern.test(email.val())){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("invalid email entered. Make sure it has domain and an existing email.");
            }else if(contact.val().length > 11 || contact.val().length < 11){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("invalid contact number. Make sure it is 11 digits exact starting from 09 (PH)");
            }else{
                form.submit();
            }
            $(".edit-btn span").text("Edit");
            $(".edit-btn span").css("background-color", "#1f1f1f");
            $(".profile-info input").attr("readonly", "readonly");
        }else{
            $(".edit-btn span").text("Done");
            $(".edit-btn span").css("background-color", "#CC3A40");
            $(".profile-info input:not(input[name=email])").removeAttr("readonly");
        }
    });

    $(".update-btn span").click( function(){
        var update = $(".update-btn span").text();

        if(update === "Done"){

            if(user.val() === "" || user.val() === null){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("Username cannot be empty. Make sure you enter a unique username.");
            }else if(user.val().length < 7){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("Username should be atleast 8 characters long. Make sure it\'s unique.");
            }else if(!passPattern.test(pass.val())){
                $("div.remind").fadeIn(1000);
                $("div.remind span#message").html("Must have at least 1 number, 1 uppercase, 1 symbol, and at least 8 characters long.");
            }else{
                form1.submit();
            }

            $(".update-btn span").text("Update");
            $(".update-btn span").css("background-color", "#1f1f1f");
            $(".account input[name=pass]").attr("type", "password");
            $(".account input").attr("readonly", "readonly");
        }else{
            $(".update-btn span").text("Done");
            $(".update-btn span").css("background-color", "#CC3A40");
            $(".account input").removeAttr("readonly");
            $(".account input[name=pass]").val("");
            $(".account input[name=pass]").attr("type", "text");
        }
    });

});