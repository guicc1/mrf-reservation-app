$( function(){

    var m, d, y, sel_day;

    var view = $("span#view");
    var details = $(".res-details");

    var reserv = $(".right-btn span");

    let row, facility, day = null;

    currForm = $("form#status");
    currID = $("form#status input#res-id");
    currStat = $("form#status input#status");
    
    $(".reserve .ongoing .table table tr").click( function(){
        $(".reserve .ongoing .table table tr").css("background-color", "");
        $(this).css("background-color", "rgb(204, 58, 64, .2)");
    });

    $(".reservation .res-cont div.right .cont .selected").click( function(){
        var rotate = $(".reservation .res-cont div.right .cont .selected img").css("rotate");

        if(rotate === "90deg"){
            $(".reservation .res-cont div.right .cont .selected img").css("rotate", "-90deg");
            $(".reservation .res-cont div.right .cont .opt").css("display", "block");
        }else{
            $(".reservation .res-cont div.right .cont .selected img").css("rotate", "90deg");
            $(".reservation .res-cont div.right .cont .opt").css("display", "none");
        }
    });

    var seldate = $("input#seldate");
    var seldate1 = $("input#seldate1");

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

                let m = months[new Date().getMonth()];
                let d = new Date().getDate();
                let y = new Date().getFullYear();

                if (self.selectedDates && self.selectedDates.length > 0) {

                m = months[new Date(self.selectedDates[0]).getMonth()];
                d = new Date(self.selectedDates[0]).getDate();
                y = new Date(self.selectedDates[0]).getFullYear();
                }

                sel_day = m + " " + d + ", " + y;

                // const selectedDate = new Date(self.selectedDates[0]).toISOString().split('T')[0];

                if (self.selectedDates.length !== 0) {
                    $(".right .date span").text(sel_day);
                
                    let rowsShown = false;  // Variable to track if any row was shown
                
                    $('div.tables table tr:not(:first-child)').each(function() {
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
                        $('div.tables table').append('<tr class="no-reservations"><td colspan="5">No reservations yet</td></tr>');
                    } else {
                        $('div.tables table .no-reservations').remove();  // Remove any existing "No reservations" row
                    }
                } else {
                    $(".right .date span").text("All");
                
                    // Remove any existing "No reservations" row
                    $('div.tables table .no-reservations').remove();
                
                    // Show all rows when no date is selected
                    $('div.tables table tr:not(:first-child)').each(function() {
                        $(this).show();
                    });
                }

                $(".res-form .form .sdate span:last-child").text(sel_day);
                seldate.val(self.selectedDates);
                seldate1.val(self.selectedDates);
            },
        },        

        
    });

    reserv.click( function(){
        window.history.replaceState(null, null, "?date=" + seldate.val() + "&date1=" + $(".res-form .form .sdate span:last-child").text());
    });

    calendar.init();

    $(".vanilla-calendar-day__btn_today").click();

    $("div.vanilla-calendar-day__btn_today").click( function(){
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
                },

            },
        });
        calendar.init();
    });

    $(".reservation .res-cont div.right div.tables table tr:not(:first-child)").click( function(){
        $(".reservation .res-cont div.right div.tables table tr").css("background-color", "");
        $(this).css("background-color", "rgb(204, 58, 64, .2)");

        row = $(this).data("id");
        facility = $(this).data("facility");
    });

    view.click( function(){
        if(row !== null && facility !== null){
            if(facility === "Basketball Court"){
                $('.res-details[data-id="' + row + '"][data-facility="' + facility +'"]').css("display", "block");

            }else{
                $('.res-details[data-id="' + row + '"][data-facility="' + facility +'"]').css("display", "block");
            }
        }
    });

    $(".reservation .res-cont div.right .res-details .title span").click( function(){
        $('.res-details').css("display", "none");
    });

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
});

