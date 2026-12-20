$(function(){

    $(document).ready( function(){
        const times = {
            default: { min: "06:30", max: "20:00" },
            sunday: { min: "06:30", max: "19:00" } 
        };
    
        function updateTimeLimits() {
            const selectedDate = $("input#seldate").val();
            if (selectedDate) {
                const selectedDay = new Date(selectedDate).getDay();
    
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
    
        $("input#seldate").on("input", function () {
            updateTimeLimits();
        });

        $(".vanilla-calendar").on("click", function () {
            $("input#seldate").trigger("input");
        });

        updateTimeLimits();
    });

    var closePop = $(".method .method-cont div.top span#close");
    var donePop = $(".method div.button span");
    var showPop = $(".res-cont div.right .button");
    var popup = $(".method");

    var reserv = $(".res-btn .btn");

    var start = $("input#start");

    closePop.click( function(){
        popup.fadeOut(100);
        window.location.href = "../reservation.php";
    });

    donePop.click( function(){
        popup.fadeOut(100);
        window.location.href = "../reservation.php";
    });

    showPop.click( function(){
        popup.fadeIn(100);
    });

    $(".dropdown").click( function(e){
        var dropdown = $(".dropdown .links").css("display");

        if(dropdown === "none"){
            $(".dropdown .links").css("display", "block");
            $(".dropdown #btn").css("rotate", "180deg");
        }else{
            $(".dropdown .links").css("display", "none");
            $(".dropdown #btn").css("rotate", "0deg");
        }

    });

    if(window.matchMedia("(max-width: 800px)").matches){
        $(".res-btn .btn").click( function(){
            $(".options").css("display", "none");
            $(".res-cont").css("display", "none");
            $(".form").css("display", "block");
        });
    
        $(".frm-btn #cancel").click( function(){
            $(".options").css("display", "block");
            $(".res-cont").css("display", "block");
            $(".form").css("display", "none");
        });
    }else{
        $(".res-btn .btn").click( function(){
            $(".options").css("display", "none");
            $(".res-cont").css("display", "none");
            $(".form").css("display", "block");
        });
    
        $(".frm-btn #cancel").click( function(){
            $(".options").css("display", "inline-flex");
            $(".res-cont").css("display", "inline-flex");
            $(".form").css("display", "none");
        });
    }

    var ongoingcont = $(".res-cont div.left .ongoing");
    var ongoingBtn = $(".res-cont div.left .ongoing .head p#on-title img");
    var ongoing = $(".res-cont div.left .ongoing .on-data");

    var onqueuecont = $(".res-cont div.left .onqueue");
    var onqueueBtn = $(".res-cont div.left .onqueue .head p#on-title img");
    var onqueue = $(".res-cont div.left .onqueue .on-data");

    var reservedcont = $(".res-cont div.left .reservations");
    var reserveBtn = $(".res-cont div.left .reservations .head p#on-title img");
    var reserve = $(".res-cont div.left .reservations .on-data");

    ongoingBtn.click( function(){

        if(ongoing.css("display") === "none"){
            ongoing.css("display", "block");
            ongoingBtn.css("rotate", "180deg");
            onqueue.css("display", "none");
            onqueueBtn.css("rotate", "0deg");
            reserve.css("display", "none");
            reserveBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "1rem");
            onqueuecont.css("padding-bottom", "0rem");
            reservedcont.css("padding-bottom", "0rem");
        }else{
            ongoing.css("display", "none");
            ongoingBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "0rem");
            onqueuecont.css("padding-bottom", "0rem");
            reservedcont.css("padding-bottom", "0rem");
        }

    });

    onqueueBtn.click( function(){

        if(onqueue.css("display") === "none"){
            onqueue.css("display", "block");
            onqueueBtn.css("rotate", "180deg");
            ongoing.css("display", "none");
            ongoingBtn.css("rotate", "0deg");
            reserve.css("display", "none");
            reserveBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "0rem");
            onqueuecont.css("padding-bottom", "1rem");
            reservedcont.css("padding-bottom", "0rem");
        }else{
            onqueue.css("display", "none");
            onqueueBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "0rem");
            onqueuecont.css("padding-bottom", "0rem");
            reservedcont.css("padding-bottom", "0rem");
        }

    });

    reserveBtn.click( function(){

        if(reserve.css("display") === "none"){
            reserve.css("display", "block");
            reserveBtn.css("rotate", "180deg");
            ongoing.css("display", "none");
            ongoingBtn.css("rotate", "0deg");
            onqueue.css("display", "none");
            onqueueBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "0rem");
            onqueuecont.css("padding-bottom", "0rem");
            reservedcont.css("padding-bottom", "0rem");
        }else{
            reserve.css("display", "none");
            reserveBtn.css("rotate", "0deg");

            ongoingcont.css("padding-bottom", "0rem");
            onqueuecont.css("padding-bottom", "0rem");
            reservedcont.css("padding-bottom", "0rem");
        }

    });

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

    // alert(parseInt(resfee.val()));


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

    updateStartType();

    cancel.click( function(){
        window.location.href = "../reservation.php";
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

    var seldate = $("input#seldate");

    const calendar = new VanillaCalendar('.vanilla-calendar', {
        date: {
            min: '2000-01-01', // Set today as the minimum date
            max: '2470-12-31', // Far future date
            },

        settings: {
        iso8601: false,
        short: true,
        range: { disablePast: true, },  
        visibility: {
            theme: 'light',
        },
        },

        actions: {
            
            clickDay(event, self) {

                const months = [
                    "January",
                    "February",
                    "March",
                    "April",
                    "May",
                    "June",
                    "July",
                    "August",
                    "September",
                    "October",
                    "November",
                    "December",
                  ];

                console.log(self.selectedDates);

                var m = months[new Date(self.selectedDates[0]).getMonth()];
                var d = new Date(self.selectedDates[0]).getDate();
                var y = new Date(self.selectedDates[0]).getFullYear();

                var sel_day = m + " " + d + ", " + y;

                if (self.selectedDates.length !== 0) {
                
                    let rowsShown = false;  // Variable to track if any row was shown
                
                    $('div.on-data table tr:not(:first-child)').each(function() {
                        const rowDate = $(this).data('date');
                        if (rowDate === self.selectedDates[0]) {
                            $(this).show();  // Show row if the date matches
                            rowsShown = true;  // Set flag to true if a row is shown
                        } else {
                            $(this).hide();  // Hide rows that don't match the selected date
                        }
                    });
                
                    // If no rows were shown, display a "No reservations" row
                    if (!rowsShown) {
                        $('div.on-data table').append('<tr class="no-reservations"><td colspan="5">No reservations yet</td></tr>');
                    } else {
                        $('div.on-data table .no-reservations').remove();  // Remove any existing "No reservations" row
                    }
                } else {
                    $('div.on-data table').append('<tr class="no-reservations"><td colspan="5">Select a date</td></tr>');
                }

                $(".form .sdate span:last-child").text(sel_day);

                seldate.val(self.selectedDates);
            },
        },
    });
    calendar.init();

    $(".vanilla-calendar-day .vanilla-calendar-day__btn_today").click();

    reserv.click( function(){
        window.history.replaceState(null, null, "?date=" + seldate.val() + "&date1=" + $(".form .sdate span:last-child").text());
    });
});

$(document).on("click", function(e){
    if ($(e.target).closest(".dropdown").length === 0) {
        $(".dropdown .links").css("display", "none");
        $(".dropdown #btn").css("rotate", "0deg");
    }
});

if ( window.history.replaceState ) {
    window.history.replaceState( null, null, window.location.href );
}