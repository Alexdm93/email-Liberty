var site_url = "https://email.templet.io/admin/include/";
var url = site_url + "/api/getImagesAddin/";
var max_page = 20;
var query, filter;
var _client = _initiative = _filter = _view = _page = 0;

$(function() {
    var init = function(){
        getClients();
        clearPage();  
    };

    var getClients = function(){

        //var _getData = "../include/getClients.php";
        var _getData = "https://templet.io/products/addin/email/include/getClients.php";
        
        var clientsContainer = $('.client-list');

        $(clientsContainer).html('<img src="../images/loading.gif" style="text-align: center; max-width: 50px; margin-bottom: 30px;">');

        $.ajax({
            method : 'GET',
            url    : _getData,
            success : function(response){
                var data = jQuery.parseJSON(response)
                var len = data.length;

                $(clientsContainer).html('');

                if(len == 0){
                    $(clientsContainer).html('<p>Clients not found</p>');
                }

                _html = "";
                for(var i=0; i<len; i++){
                    var client = data[i]['client'];
                    var status = data[i]['status'];

                    var client_text = client.replace(/-/g, " ");
                    _html += '<div class="input-group form-group check-group mb-0 pb-3 px-3">';
                    _html += '    <label class="form-check mb-0">';
                    _html += '        <input class="form-check-input chkClient" type="checkbox" id="'+client+'"';
                    if(status == 1){
                        _html += 'checked'
                    }
                    _html += '        ><span class="form-check-label">'+client_text+'</span>';
                    _html += '    </label>';
                    _html += '</div>';
                }

                $(clientsContainer).html(_html);
            },

            error   : function(response){
                console.log(response);
            }
        });

    }

    var clearPage = function(){

        var selectInitiative = $('[data-toggle=drop-initiative]');
        $(selectInitiative).empty();
        $(selectInitiative).append('<option value="0" selected>First select client</option>');

        $(".list-emails").empty();
    }

    var loading = function(status){

        if(status == 1){ //ON
            $(".list-emails").html('<img src="images/loading.gif" style="text-align: center; max-width: 50px;">');
        }

    }

    $('.btn-saveClient').on('click', function(){

        var container = $('.client-list');
        var exclude = [];

        $(container).find(".chkClient").each(function(){
            if($(this).is(':checked')) {
                //Available
            } else {
                exclude.push({
                    'client':$(this).attr('id')
                })
            }
        });
        
        var _url = 'https://templet.io/products/addin/email/include/';

        //Save Json
        $.ajax ({
            type: "POST",
            url: _url+"saveExclude.php",
            data: {'exclude':JSON.stringify(exclude)},
            async: true,
            success: function(response) {
                location.reload();
            }
        });

    });

    init();

});



