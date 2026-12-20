$(function() {
    var chatsDiv = $("div.chats");
    var chat = $("div.chat");
    var message = $("div.message");
    var form = $("form#helpform");

    let isScrolledToBottom = true;

    function getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    let id = getUrlParameter('id');

    function loadChats() {
        chatsDiv.load("realtime.php?id=" + id, function() {
            if (isScrolledToBottom) {
                chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));
            }
        });
    }

    loadChats();

    // Set an interval to load new chats
    setInterval(loadChats, 1000);

    // Monitor for URL parameter changes
    setInterval(function() {
        let newId = getUrlParameter('id');
        if (newId !== id) {
            // Reload page if the 'id' parameter has changed
            location.reload();
        }
    }, 500);

    function handleChatClick() {
        chat.css({
            background: "", 
            color: "",      
            "border-radius": "" 
        });

        chat.find("div.msg-sum").css({
            color: "" 
        });

        $(this).css({
            background: "rgb(31, 31, 31)",
            color: "#f1f1f1",
            "border-radius": "5px"
        });

        $(this).find("div.msg-sum").css({
            color: "rgb(241, 241, 241, .6)"
        });

        var dataId = $(this).data("id");
        message.filter('[data-id="' + dataId + '"]').css({ display: "flex" });

        var url = new URL(window.location.href);
        url.searchParams.set("id", dataId); 
        window.history.replaceState(null, null, url.toString());

        // Update currentId to the new data-id value
        currentId = dataId; 
        $('form#helpform').show();
    }

    chat.click(handleChatClick);

    $(document).ready(function() {
        var id = getUrlParameter("id");
        if (id) {
            var chatToClick = chat.filter('[data-id="' + id + '"]');
            if (chatToClick.length) {
                chatToClick.click();
                $('form#helpform').show();
            }
        } else {
            $('form#helpform').hide();
        }
    });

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
        var response = $('textarea#response').val();

        setTimeout(function() {
            if (response.trim() !== '') {
                $('textarea#response').val("");
                chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));
            }
        }, 100);
    });

    setTimeout(function() {
        chatsDiv.scrollTop(chatsDiv.prop("scrollHeight"));
    }, 1000);
});
