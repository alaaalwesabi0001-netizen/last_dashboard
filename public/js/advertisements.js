jQuery(document).ready(function($) {
    // البحث عند الكتابة في حقل البحث - يعمل عند أول حرف
    $(document).on('input keyup', '#search_by_text', function(e) {
        make_search();
    });
    
    // البحث عند تغيير الفلاتر
    $(document).on('change', '#status_search, #position_search, #active_search', function(e) {
        make_search();
    });

    function make_search() {
        var search_by_text = $("#search_by_text").val() || '';
        var status = $("#status_search").val() || 'all';
        var position = $("#position_search").val() || 'all';
        var active_search = $("#active_search").val() || 'all';
        var token_search = $("#token_search").val();
        var ajax_search_url = $("#ajax_search_url").val();
        
        // التحقق من وجود العناصر المطلوبة
        if (!ajax_search_url || !token_search) {
            console.error('Missing required elements for AJAX search');
            return;
        }
        
        // إظهار loading indicator
        $("#ajax_responce_serarchDiv").html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">جاري البحث...</span></div><p class="mt-2">جاري البحث...</p></div>');
        
        jQuery.ajax({
            url: ajax_search_url,
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                "_token": token_search,
                status: status,
                position: position,
                active_search: active_search
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error, xhr.responseText);
                $("#ajax_responce_serarchDiv").html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>حدث خطأ أثناء البحث. يرجى المحاولة مرة أخرى.</div>');
            }
        });
    }
    
    // معالجة pagination
    $(document).on('click', '#ajax_pagination_in_search a', function(e) {
        e.preventDefault();
        var search_by_text = $("#search_by_text").val() || '';
        var status = $("#status_search").val() || 'all';
        var position = $("#position_search").val() || 'all';
        var active_search = $("#active_search").val() || 'all';
        var token_search = $("#token_search").val();
        var url = $(this).attr("href");
        
        if (!url || !token_search) {
            return;
        }
        
        $("#ajax_responce_serarchDiv").html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">جاري التحميل...</span></div><p class="mt-2">جاري التحميل...</p></div>');
        
        jQuery.ajax({
            url: url,
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                search_by_text: search_by_text,
                "_token": token_search,
                status: status,
                position: position,
                active_search: active_search
            },
            success: function(data) {
                $("#ajax_responce_serarchDiv").html(data);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error, xhr.responseText);
                $("#ajax_responce_serarchDiv").html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>حدث خطأ أثناء التحميل. يرجى المحاولة مرة أخرى.</div>');
            }
        });
    });
});

