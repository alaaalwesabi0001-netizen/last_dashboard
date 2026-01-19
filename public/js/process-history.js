$(document).ready(function() {
    // Search on input change
    $(document).on('input', '#search_by_text', function(e) {
        make_search();
    });

    // Search on filter change
    $(document).on('change', '#user_id_search, #process_type_search, #status_search, #date_from_search, #date_to_search', function(e) {
        make_search();
    });

    function make_search() {
        var search_by_text = $("#search_by_text").val();
        var user_id = $("#user_id_search").val();
        var process_type = $("#process_type_search").val();
        var status = $("#status_search").val();
        var date_from = $("#date_from_search").val();
        var date_to = $("#date_to_search").val();
        var token_search = $("#token_search").val();
        var ajax_search_url = $("#ajax_search_url").val();
        
        jQuery.ajax({
            url: ajax_search_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                user_id: user_id,
                process_type: process_type,
                status: status,
                date_from: date_from,
                date_to: date_to,
                "_token": token_search
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function() {
                console.error('Error in search');
            }
        });
    }

    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var search_by_text = $("#search_by_text").val();
        var user_id = $("#user_id_search").val();
        var process_type = $("#process_type_search").val();
        var status = $("#status_search").val();
        var date_from = $("#date_from_search").val();
        var date_to = $("#date_to_search").val();
        var token_search = $("#token_search").val();
        var url = $(this).attr("href");
        
        jQuery.ajax({
            url: url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                user_id: user_id,
                process_type: process_type,
                status: status,
                date_from: date_from,
                date_to: date_to,
                "_token": token_search
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function() {
                console.error('Error in pagination');
            }
        });
    });
});

