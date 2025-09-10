var site_url = "https://email.templet.io/admin/include/";
var url = site_url + "/api/getImagesAddin/";
var max_page = 20;
var query, filter;
var _client = _initiative = _filter = _view = _page = 0;
var emailHtml2;

// Nueva variable global con el valor "Templet"
var _client_name = "Liberty";

$(function() {

    // Funciones principales del complemento
    // Las funciones se definen primero para evitar errores de alcance (scoping)
    var getImages = function(){

        
        var _initiative_sel = $('[data-toggle=drop-initiative] option:selected').val();
        var _view_sel = $('[data-toggle=drop-view] option:selected').val();
        
        var img_url = url + "getAll";

        var init_id = (_initiative_sel == '0') ? '' : _initiative_sel ;
        var view_id = (_view_sel == '0') ? '' : _view_sel;
        
        var data_images = {
            'client_name' : _client_name,
            'initiative_id' : init_id,
            'view_id' : view_id,
            'page' : _page,
            'query' : query,
            'filter' : filter
        }

        var loading = '<tr><td colspan="3"><center><img src="images/loading.gif" class="loading-gif" alt="loading"></center></td></tr>';
        
        $('.images-table tbody').html(loading);
        
        $.ajax({
            type     : 'POST',
            url      : img_url,
            data     : data_images,
            success  : function(data) {
                
                $('.images-table tbody').html(data);
                
                var total_imgs = $('.images-table tbody').attr('data-total');
                var total_pages = Math.ceil(total_imgs/max_page);
                var pages = '';

                if(total_imgs == 0){
                    pages = 'Page 0 of 0';
                } else {
                    pages = 'Page ' + _page + ' of ' + total_pages;
                }

                $('.pages-status').html(pages);
                
                if(total_pages > 1){
                    if(_page > 1){
                        $('.prev-page').removeClass('hidden');
                    } else {
                         $('.prev-page').addClass('hidden');
                    }

                    if(_page < total_pages){
                        $('.next-page').removeClass('hidden');
                    } else {
                         $('.next-page').addClass('hidden');
                    }

                } else {
                    $('.prev-page').addClass('hidden');
                    $('.next-page').addClass('hidden');
                }

            },
            error : function(e){
                $('.images-table tbody').html('<tr><td colspan="3"><center>Error loading images</center></td></tr>');
            }

        });
    }

    var getInitiatives = function(){

        $('[data-toggle=drop-initiative]').each(function(){ 

            var _getData = "https://templet.io/products/addin/email/include/getInitiatives.php";
            
            var selectInitiative = $('[data-toggle=drop-initiative]');

            $(selectInitiative).append('<option value="">Loading...</option>');

            $.ajax({
                method : 'GET',
                url    : _getData,
                success : function(response){
                    var data = jQuery.parseJSON(response)

                    var len = data.length;

                    $(selectInitiative).empty();
                    $(selectInitiative).append('<option value="">Loading...</option>');
                    $(selectInitiative).empty();
                    if(len == 0){
                        $(selectInitiative).append('<option value="">Initiatives not found</option>');
                    } else {
                        $(selectInitiative).append('<option value="0">Select Initiative</option>');
                    }
                    $.each(data, function(i, item) {
                        $(selectInitiative).append($('<option>', {
                            value: item.id,
                            text : item.initiative_name
                        }));
                    });
                    
                },
                error : function(e){
                    var selectInitiative = $('[data-toggle=drop-initiative]');
                    $(selectInitiative).append('<option value="">Error</option>');
                }

            })
        });

    }

    var getViews = function(){

        $('[data-toggle=drop-view]').each(function(){ 

            var _getData = "https://templet.io/products/addin/email/include/getViews.php";
            
            var selectView = $('[data-toggle=drop-view]');

            $(selectView).append('<option value="">Loading...</option>');

            $.ajax({
                method : 'GET',
                url    : _getData,
                success : function(response){
                    var data = jQuery.parseJSON(response)

                    var len = data.length;

                    $(selectView).empty();
                    $(selectView).append('<option value="">Loading...</option>');
                    $(selectView).empty();
                    if(len == 0){
                        $(selectView).append('<option value="">Views not found</option>');
                    } else {
                        $(selectView).append('<option value="0">Select View</option>');
                    }
                    $.each(data, function(i, item) {
                        $(selectView).append($('<option>', {
                            value: item.id,
                            text : item.view_name
                        }));
                    });
                    
                },
                error : function(e){
                    var selectView = $('[data-toggle=drop-view]');
                    $(selectView).append('<option value="">Error</option>');
                }

            })
        });

    }

    var clearPage = function(){
        query = '';
        _page = 1;
        _filter = 0;
        getImages();
        getInitiatives();
        getViews();
    }
    
    // Llamada inicial a la función clearPage cuando el documento está listo
    clearPage();


    // Eventos
    $('[data-toggle=drop-initiative]').on('change', function() {
        _initiative = $(this).val();
        _page = 1;
        getImages();
    });

    $('[data-toggle=drop-view]').on('change', function() {
        _view = $(this).val();
        _page = 1;
        getImages();
    });

    $('.prev-page').on('click', function(e){
        e.preventDefault();
        _page = _page - 1;
        getImages();
    });

    $('.next-page').on('click', function(e){
        e.preventDefault();
        _page = _page + 1;
        getImages();
    });

    $('#search-image').on('submit', function(e){
        e.preventDefault();
        query = $('#query-img').val();
        _page = 1;
        getImages();
    });

    $('a.reload-addin').on('click', function(e){
        e.preventDefault();
        clearPage();
    });
	
	$(document).on("click", '.insert-btn', function(e) {
	  e.preventDefault();
	  emailHtml2 = $(this).parents('tr').find('.email-html-2').html();
	});

    $(document).on("click", '.insert-btn', function(e) {
	  e.preventDefault();
      var item = Office.context.mailbox.item;
        
	  item.body.getTypeAsync(function (result) {
            if (result.status == Office.AsyncResultStatus.Failed){
                //show notification when the error occurs
            }
            else {
                // Successfully got the type of item body.
                // Set data of the appropriate type in body.
                if (result.value == Office.MailboxEnums.BodyType.Html) {
                    // Body is of HTML type.
                    // Specify HTML in the coercionType parameter
                    // of setSelectedDataAsync.
                    item.body.setSelectedDataAsync(
                        emailHtml2,
                        { coercionType: Office.CoercionType.Html,
                        asyncContext: { var3: 1, var4: 2 } },
                        function (asyncResult) {
                            if (asyncResult.status ==
                                Office.AsyncResultStatus.Failed){
                                //show notification when the error occurs
                            }
                            else {
                                // Successfully set data in item body.
                                // Do whatever appropriate for your scenario,
                                // using the arguments var3 and var4 as applicable.
                            }
                        });
                }
                else {
                    // Body is of text type. 
                    item.body.setSelectedDataAsync(
                        ' Kindly note we now open 8 days a week.',
                        { coercionType: Office.CoercionType.Text, 
                            asyncContext: { var3: 1, var4: 2 } },
                        function (asyncResult) {
                            if (asyncResult.status == 
                                Office.AsyncResultStatus.Failed){
                                //show notification when the error occurs
                            }
                            else {
                                // Successfully set data in item body.
                                // Do whatever appropriate for your scenario,
                                // using the arguments var3 and var4 as applicable.
                            }
                         });
                }
            }
        });
		
		
    });
	
	
})();