$( function(){

    var inputPos = $(".account .acc-cont div.acc-left .acc-form form input#pos");
    var inputCont = $(".account .acc-cont div.acc-left .acc-form form input#contact");
    var passInput = $(".account .acc-cont div.acc-left .acc-form form input#password");

    var clickInd = $("form input#click");
    var frmClick = $("form#frm-click");

    var disableBtn = $(".account .acc-cont div.acc-right .edit-btn div:first-child span");
    var remBtn = $(".account .acc-cont div.acc-right .edit-btn div:last-child span");

    var indicator = $("span#indicator");

    var row = $(".account .acc-cont div.acc-right .acc-table table tr");
    var table = $(".account .acc-cont div.acc-right .acc-table table tbody tr");

    var saveBtn = $(".account .acc-cont div.acc-left .acc-form form p:last-child input");

    setTimeout( function(){
        $(".account .acc-cont div.acc-right .acc-table table tr:nth-child(2)").click();
    }, 0);

    $("#searchInput").on("keyup", function () {
        const value = $(this).val().toLowerCase(); // Get the input value and convert it to lowercase

        $(".acc-table table tr").filter(function () {
            // Skip the header row
            if ($(this).find("th").length === 0) {
                // Check only the username and email columns
                const username = $(this).find("#username").text().toLowerCase();
                const email = $(this).find("#email").text().toLowerCase(); // Email column (3rd column)
                $(this).toggle(username.indexOf(value) > -1 || email.indexOf(value) > -1);
            }
        });
    });

    function clearFields(){
        var acc_id = $(".account .acc-cont div.acc-left .acc-form form input#acc-id");
        var username = $(".account .acc-cont div.acc-left .acc-form form input#username");
        var fullname = $(".account .acc-cont div.acc-left .acc-form form input#name");
        var password = $(".account .acc-cont div.acc-left .acc-form form input#password");
        var email = $(".account .acc-cont div.acc-left .acc-form form input#email");

        username.val("");
        fullname.val("");
        password.val("");
        email.val("");
        // contact.val("");
        acc_id.val("");

        passInput.prop("readonly", false);
        passInput.attr("type", "text");

    };

    $(".account .acc-cont div.acc-left .acc-form .add-btns div.add-cust").click( function(){
        $(".acc-form form p:nth-child(5) input").attr("type", "text");
        $(this).css("background", "rgb(31, 31, 31, .8)");
        $(".account .acc-cont div.acc-left .acc-form .add-btns div.add-admin").css("background", "rgb(31, 31, 31, 1)");
        inputPos.val("2");
        inputCont.val("");

        clearFields();

        indicator.text("Add Customer");

        $(".account .acc-cont div.acc-right .acc-table table tr").css("background-color", "");
    });

    $(".account .acc-cont div.acc-left .acc-form .add-btns div.add-admin").click( function(){
        $(".acc-form form p:nth-child(5) input").attr("type", "hidden");
        $(this).css("background", "rgb(31, 31, 31, .8)");
        $(".account .acc-cont div.acc-left .acc-form .add-btns div.add-cust").css("background", "rgb(31, 31, 31, 1)");
        inputPos.val("1");
        inputCont.val("N/A");

        clearFields();

        indicator.text("Add Administrator");

        $(".account .acc-cont div.acc-right .acc-table table tr").css("background-color", "");
    });

    $(".account .acc-cont div.acc-right .acc-table table tr").click( function(){
        $(".account .acc-cont div.acc-right .acc-table table tr").css("background-color", "");
        $(this).css("background-color", "rgb(204, 58, 64, .2)")
    });

    function generatePassword() {
        var password = [];
        var special_chars = '!@#$%^&*';
        var special_char_length = special_chars.length;
        
        var special_char_index = Math.floor(Math.random() * 8);
        var number_index;
        do {
            number_index = Math.floor(Math.random() * 8);
        } while (number_index === special_char_index);
        
        var uppercase_index;
        do {
            uppercase_index = Math.floor(Math.random() * 8);
        } while (uppercase_index === special_char_index || uppercase_index === number_index);
    
        for (var i = 0; i < 8; i++) {
            var random;
            if (i === special_char_index) {
                random = Math.floor(Math.random() * special_char_length);
                password[i] = special_chars.charAt(random);
            } else if (i === number_index) {
                random = Math.floor(Math.random() * 10);
                password[i] = String.fromCharCode(48 + random);
            } else if (i === uppercase_index) {
                random = Math.floor(Math.random() * 26);
                password[i] = String.fromCharCode(65 + random);
            } else {
                random = Math.floor(Math.random() * 26);
                password[i] = String.fromCharCode(97 + random);
            }
        }
        return password.join('');
    }

    $(".account .acc-cont div.acc-left .acc-form form p:nth-child(3) span").click( function(){
        var pass = generatePassword();

        passInput.val(pass);
        passInput.attr("type", "text");
        passInput.prop("readonly", false);
    });

    row.click( function(){

        indicator.text("Edit Credentials");

        var acc_id = $(".account .acc-cont div.acc-left .acc-form form input#acc-id");
        var username = $(".account .acc-cont div.acc-left .acc-form form input#username");
        var fullname = $(".account .acc-cont div.acc-left .acc-form form input#name");
        var password = $(".account .acc-cont div.acc-left .acc-form form input#password");
        var email = $(".account .acc-cont div.acc-left .acc-form form input#email");
        var contact = $(".account .acc-cont div.acc-left .acc-form form input#contact");

        var acc_id1 = $(".account form#frm-click input#acc-id1");
        var email1 = $(".account form#frm-click input#email1");

        var idtd = $("td#accid", this).text().trim();
        var usertd = $("td#username", this).text().trim();
        var nametd = $("td#fullname", this).text().trim();
        var passtd = $("td#password", this).text().trim();
        var emailtd = $("td#email", this).text().trim();
        var contacttd = $("td#contact", this).text().trim();
        var stattd = $("td#stat_id", this).text().trim();
        var typetd = $("td#typeid", this).text().trim();

        username.val(usertd);
        fullname.val(nametd);
        password.val(passtd);
        email.val(emailtd);
        email1.val(emailtd);
        acc_id.val(idtd);
        acc_id1.val(idtd);

        $(".account .acc-cont div.acc-left .acc-form .add-btns div").css("background", "rgb(31, 31, 31, 1)");

        if(typetd !== "2"){
            // contact.attr("type", "hidden");
            inputPos.val("1");
        }else{
            contact.val(contacttd);
            inputPos.val("2");
            contact.attr("type", "text");
        }

        passInput.attr("type", "password");

        if(stattd === "4"){
            disableBtn.text("Enable");
            disableBtn.css("background-color", "rgb(109, 160, 108)");
        }else{
            disableBtn.text("Disable");
            disableBtn.css("background-color", "rgb(30, 30, 30)");
        }

    });

    disableBtn.click( function(){
        
        if(disableBtn.text() === "Disable"){
            clickInd.val("1");
        }else{
            clickInd.val("2");
        }

        frmClick.submit();
    });

    remBtn.click( function(){
        clickInd.val("3");
        frmClick.submit();
    });

    saveBtn.click( function(){
        if(passInput.attr("type") === "password"){
            passInput.prop("readonly", true);
        }else{
            passInput.prop("readonly", false);
        }
    });
});