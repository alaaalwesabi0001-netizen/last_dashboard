$(document).ready(function() {
    $(document).on('input', '#search_by_text', function(e) {
        make_search();
    });
    $(document).on('change', '#status_search', function(e) {
        make_search();
    });
    $(document).on('change', '#category_search', function(e) {
        make_search();
    });
    $(document).on('change', '#service_type_search', function(e) {
        make_search();
    });
    $(document).on('change', '#featured_search', function(e) {
        make_search();
    });

    function make_search() {
        var search_by_text = $("#search_by_text").val();
        var status = $("#status_search").val();
        var category = $("#category_search").val();
        var service_type = $("#service_type_search").val();
        var featured = $("#featured_search").val();
        var token_search = $("#token_search").val();
        var ajax_search_url = $("#ajax_search_url").val();
        jQuery.ajax({
            url: ajax_search_url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                "_token": token_search,
                status: status,
                category: category,
                service_type: service_type,
                featured: featured
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function() {}
        });
    }
    $(document).on('click', '#ajax_pagination_in_search a ', function(e) {
        e.preventDefault();
        var search_by_text = $("#search_by_text").val();
        var status = $("#status_search").val();
        var category = $("#category_search").val();
        var service_type = $("#service_type_search").val();
        var featured = $("#featured_search").val();
        var token_search = $("#token_search").val();
        var url = $(this).attr("href");
        jQuery.ajax({
            url: url,
            type: 'post',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                "_token": token_search,
                status: status,
                category: category,
                service_type: service_type,
                featured: featured
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function() {}
        });
    });
});

