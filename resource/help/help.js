$(function() {
    var chatsDiv = $("div.chats");
    var form = $("form#resform");

    var isScrolledToBottom = true;

    function loadChats() {
        chatsDiv.load("realtime.php", function() {
            if (isScrolledToBottom) {
                chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));
            }
        });
    }

    loadChats();

    setInterval(loadChats, 100);

    $('input#send').prop('disabled', true);

    $('textarea#response').on('input', function() {
        $('input#send').prop('disabled', $(this).val().trim() === '');
    });

    chatsDiv.on('scroll', function() {
        var scrollTop = $(this).scrollTop();
        var scrollHeight = $(this)[0].scrollHeight;
        var offsetHeight = $(this).outerHeight();
        
        isScrolledToBottom = (scrollTop + offsetHeight >= scrollHeight - 10);
    });

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    form.on('submit', function(e) {
        setTimeout(function() {
            chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));

            var response = $('textarea#response').val();
            if (response.trim() !== '') {
                $('textarea#response').val("");
            }
        }, 100);
    });

    $(document).ready(function() {
        setTimeout(function() {
            chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));
        }, 1000);
    });
});