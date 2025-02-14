            function listaDupla(id){

             var idUl = "#"+id;

             $(idUl).on('click', '.list-group .list-group-item', function () {
                 $(this).toggleClass('active');
             });
                        
            $('.list-arrows a').click(function () {

                var $a = $(this), actives = '';
                if ($a.hasClass('move-left')) {
                    actives = $(idUl+' .list-right ul li.active');
                    actives.clone().appendTo(idUl+' .list-left ul');
                    actives.remove();
                    $(idUl+' .list-left ul li.active input.inputOculto').attr( "name", id+"Inativa[]" );
                    $(idUl+' .list-left ul li.active input.parcial').attr( "name", id+"ParcialInativa[]" );
                    $(idUl+' .list-left ul li.active').removeClass( "active");
                } else if ($a.hasClass('move-right')) {
                    actives = $(idUl+' .list-left ul li.active');
                    actives.clone().appendTo(idUl+' .list-right ul');
                    actives.remove();
                    $(idUl+' .list-right ul li.active input.inputOculto').attr( "name", id+"Ativa[]" );
                    $(idUl+' .list-right ul li.active input.parcial').attr( "name", id+"ParcialAtiva[]" );
                    $(idUl+' .list-right ul li.active').removeClass( "active");
                }

            });
            $('.dual-list .selector').click(function () {
                var $checkBox = $(this);
                if (!$checkBox.hasClass('selected')) {
                    $checkBox.addClass('selected').closest('.well').find('ul li:not(.active)').addClass('active');
                    $checkBox.children('i').removeClass('glyphicon-unchecked').addClass('glyphicon-check');
                } else {
                    $checkBox.removeClass('selected').closest('.well').find('ul li.active').removeClass('active');
                    $checkBox.children('i').removeClass('glyphicon-check').addClass('glyphicon-unchecked');
                }
            });
            $('[name="SearchDualList"]').keyup(function (e) {
                var code = e.keyCode || e.which;
                if (code == '9') return;
                if (code == '27') $(this).val(null);
                var $rows = $(this).closest('.dual-list').find('.list-group li');
                var val = $.trim($(this).val()).replace(/ +/g, ' ').toLowerCase();
                $rows.show().filter(function () {
                    var text = $(this).text().replace(/\s+/g, ' ').toLowerCase();
                    return !~text.indexOf(val);
                }).hide();
            });
}