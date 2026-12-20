$( function(){

    var resType = $("td.ftype img");
    var resTag = $("td.ftype span#tag");

    var facility = $("select#facility");
    var ballsec = $("tbody.bball");
    var grpsec = $("tbody.grp");

    var form = $("form");

    var cancel = $("div#cancel");

    var switchpay = $("div.pay a#pay-change");
    var method = $("div.pay span");
    var methodimg = $("div.pay img");
    var methods = $("div.pay");

    //reservation variables
    var borrow = $("input#borrow");
    var type = $("input#restype");
    var mtd = $("input#mtd");
    var start = $("input#start");

    ///individual
    var ind = $("input#ind");
    var tran = $("input#tfee");

    ///group
    var grp = $("input#grp");
    var view = $("input#vfee");
    var addt = $("input#addt");

    var players = $("input.occs");
    var viewers = $("input.views");
    var hours = $("input.hour");
    var mins = $("input.minutes");
    var cap = $("input#cap");
    var resfee = $("input#rfee");
    var viewfee = $("input#viewfee");

    //fees
    var rfee = $("p#rfee span");
    var vfee = $("p#vfee span");
    var tfee = $("p#tfee span");

    var total = $("p#total span#tot-fee");

    var addfee = 0;

    //reservation process

        ///individual process

        function process(){
            if(type.val() === "1"){
                var initfee = ind.val();
                var currfee = parseInt(rfee.text());

                if(currfee >= ind.val()){
                    rfee.text(currfee);
                    resfee.val(currfee);
                }else{
                    rfee.text(initfee);
                    resfee.val(initfee);
                }

                tfee.text(tran.val());

                if(mtd.val() === "1"){
                    total.text(rfee.text());
                }else{
                    var tot = (parseInt(rfee.text()) + parseInt(tran.val()));
                    total.text(tot);
                }
            }else{
                var initfee = grp.val();
                var currfee = parseInt(rfee.text());

                if(currfee >= grp.val()){
                    rfee.text(currfee);
                    resfee.val(currfee);
                }else{
                    rfee.text(initfee);
                    resfee.val(initfee);
                }

                tfee.text(tran.val());

                if(mtd.val() === "1"){
                    var tot = (parseInt(rfee.text()) + parseInt(vfee.text()));
                    total.text(tot);
                }else{
                    var tot = (parseInt(rfee.text()) + parseInt(tran.val()) + parseInt(vfee.text()));
                    total.text(tot);
                }
            }
        }

    process();

    $(".form .form-cont .fcontrols .plus.occs").click( function(e){
        var input = parseInt($(".form .form-cont .fcontrols #capacity.occs").val());

        $(".form .form-cont .fcontrols #capacity.occs").val(input + 1);

        if(input >= cap.val()){
            var add, newrfee;
            add = addt.val();
            addfee += parseInt(add);
            newrfee = (parseInt(rfee.text()) + parseInt(add));
            rfee.text(newrfee);
        }else{
            var add, newrfee;
            add = 0;
            addfee = 0;
            newrfee = (parseInt(rfee.text()) - add);
            rfee.text(newrfee);
        }

        process();
    });

    $(".form .form-cont .fcontrols .minus.occs").click( function(e){
        var input = parseInt($(".form .form-cont .fcontrols #capacity.occs").val());

        if(input <= 1){
            $(".form .form-cont .fcontrols #capacity.occs").val(1);
        }else{
            
            $(".form .form-cont .fcontrols #capacity.occs").val(input - 1);

            if(input <= cap.val()){
                var add, newrfee;
                add = 0;
                addfee = 0;
                newrfee = (parseInt(rfee.text()) - add);
                rfee.text(newrfee);
            }else{
                var add, newrfee;
                add = parseInt(addt.val());
                addfee -= parseInt(add);
                // alert(addfee);
                newrfee = (parseInt(rfee.text()) - add);
                rfee.text(newrfee);
            }
        }

        process();
    });

    $(".form .form-cont .fcontrols .plus.views").click( function(e){
        var input = parseInt($(".form .form-cont .fcontrols #capacity.views").val());

        $(".form .form-cont .fcontrols #capacity.views").val(input + 1);

        vfee.text(viewers.val() * view.val());
        viewfee.val(vfee.text());

        process();
    });

    $(".form .form-cont .fcontrols .minus.views").click( function(e){
        var input = parseInt($(".form .form-cont .fcontrols #capacity.views").val());

        if(input <= 0){
            $(".form .form-cont .fcontrols #capacity.views").val(0)
        }else{
            $(".form .form-cont .fcontrols #capacity.views").val(input - 1);
        }

        vfee.text(viewers.val() * view.val());
        viewfee.val(vfee.text());

        process();
    });

    $(".form .form-cont .fcontrols .fcustom .down").click( function(){
        var hour = parseInt($(".form .form-cont .fcontrols .fcustom .hour").val());
        var mins = parseInt($(".form .form-cont .fcontrols .fcustom .minutes").val());
        var h, m, t;
        h = parseInt(hours.val());

        function value(){
            if(type.val() === "1"){
                t = (h + m) * ind.val();

                return t;
            }else{
                t = (h + m) * grp.val();

                return t;
            }
        }

        if(hour <= 1){
            $(".form .form-cont .fcontrols .fcustom .hour").val(1);
            m = 0;
            t = value();
            rfee.text(t + addfee);
        }else if(mins <= 1 && hour > 1){
            $(".form .form-cont .fcontrols .fcustom .hour").val(hour - 1);
            m = 0;
            h -= 1;
            t = value();
            rfee.text(t + addfee);
        }
        
        process();
    });

    $(".form .form-cont .fcontrols .fcustom .up").click( function(){
        var hour = parseInt($(".form .form-cont .fcontrols .fcustom .hour").val());
        var mins = parseInt($(".form .form-cont .fcontrols .fcustom .minutes").val());
        var h, m, t;
        h = parseInt(hours.val());

        function value(){
            if(type.val() === "1"){
                t = (h + m) * ind.val();

                return t;
            }else{
                t = (h + m) * grp.val();

                return t;
            }
        }

            $(".form .form-cont .fcontrols .fcustom .hour").val(hour + 1);
            $(".form .form-cont .fcontrols .fcustom .minutes").val(0);
            m = 0;
            h += 1;
            t = value();
            rfee.text(t + addfee);

        process();
    });

    $(".form .form-cont .fcontrols .toggle").click( function(){
        var toggle = $(".form .form-cont .fcontrols .toggle .off");
        var toggled = $(".form .form-cont .fcontrols .toggle");

        if(toggle.hasClass("toggled")){
            toggle.removeClass("toggled");
            toggled.css("background-color", "#CC3A40");
            borrow.val("2");
        }else{
            toggle.addClass("toggled");
            toggled.css("background-color", "#6DA06C");
            borrow.val("1");
        }
    });

    $(".reservation .res-cont div.right div.right-cont .right-btn:last-child span").click( function(){
        $(".form").css("display", "block");
        $(".ongoing").css("display", "none");
        $(".res-cont").css("display", "none");
    });

    $(".frm-btn #cancel").click( function(){
        $(".form").css("display", "none");
        $(".ongoing").css("display", "block");
        $(".res-cont").css("display", "flex");
    });

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

    resType.click();

    resType.click( function(){

        resType.css("rotate", "180deg");
        resTag.text("Group");

        var viewer = $("p#vfee");

        if(resType.css("rotate") === "180deg"){
            resType.css("rotate", "0deg");
            resTag.text("Individual");
            grpsec.toggle();
            viewer.toggle();
            type.val("1");
            start.attr("type", "time");
            hours.val("1");
        }else{
            resType.css("rotate", "180deg");
            resTag.text("Group");
            grpsec.toggle();
            viewer.toggle();
            type.val("2");
            start.attr("type", "time");
            hours.val("1");
        }

        process();

        $(".form .form-cont .fcontrols .fcustom .down").click();
    });

    facility.on("change", function(){
        // Get the current URL
        let currentUrl = new URL(window.location.href);

        // Remove the existing 'facility' parameter, if it exists
        currentUrl.searchParams.delete("facility");

        // Append the new 'facility' parameter based on the condition
        if (facility.val() === "2") {
            currentUrl.searchParams.append("facility", "gym");
        } else {
            currentUrl.searchParams.append("facility", "basketball");
        }

        // Redirect to the new URL
        window.location.href = currentUrl.toString();
    });

    function updateStartType() {
        const urlParams = new URLSearchParams(window.location.search);
        const facilityParam = urlParams.get("facility");

        // Set `start` input type based on facility
        if (facilityParam === "gym") {
            start.attr("type", "time"); // For example, `time` type for gym
        } else {
            start.attr("type", "time"); // Default to `text` for other facilities
        }
    }

    // Run the function on page load
    updateStartType();

    cancel.click( function(){
        window.location.href = "../admin/reservation.php";
    });


    switchpay.click( function(){

        var transfer = $("p#tfee");

        if(methods.hasClass("cash")){
            method.text("GCash");
            methodimg.attr("src", "assets/gcash.png");
            methods.removeClass("cash");
            methods.addClass("gcash");
            transfer.toggle();
            mtd.val("2");
        }else{
            method.text("Cash");
            methodimg.attr("src", "assets/money.png");
            methods.removeClass("gcash");
            methods.addClass("cash");
            transfer.toggle();
            mtd.val("1");
        }

        process();
    });

    $(document).ready( function(){
        const times = {
            default: { min: "06:30", max: "20:00" }, // Monday to Saturday
            sunday: { min: "06:30", max: "19:00" }   // Sunday
        };
    
        // Function to update min and max times based on the seldate value
        function updateTimeLimits() {
            const selectedDate = $("input#seldate").val(); // Get the selected date value in "YYYY-MM-DD"
            if (selectedDate) {
                const selectedDay = new Date(selectedDate).getDay(); // Get day of the week (0 = Sunday, ..., 6 = Saturday)
    
                // Update the min and max attributes based on the day
                if (selectedDay === 0) { // Sunday
                    $("input#start").attr("min", times.sunday.min);
                    $("input#start").attr("max", times.sunday.max);
                } else { // Monday to Saturday
                    $("input#start").attr("min", times.default.min);
                    $("input#start").attr("max", times.default.max);
                }
            }
        }
    
        // Trigger the function when seldate changes
        $("input#seldate").on("input", function () {
            updateTimeLimits(); // Update the time limits
        });
    
        // Trigger the function when a date is selected in the calendar
        $(".vanilla-calendar").on("click", function () {
            $("input#seldate").trigger("input"); // Ensure the function runs after selecting a date
        });
    
        // Initial setup to handle the current value in seldate (if already set)
        updateTimeLimits();
    });
});