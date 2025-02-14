$(".formRquest").submit(function ( event ) {

    event.preventDefault();
    
    var $form = $(this),
      url     = $form.attr('action')

    $.ajaxSetup({ timeout: 0 });
    $.ajax({
      url: url,
      type: 'POST',
      data: new FormData(this),
      processData: false,
      contentType: false,
      cache: false,
      success: function (result) {
        let response = JSON.parse(result);
        if( response.login ){
          window.location.href = response.urlPersonalizada;
        } else {
          $('#alert-msg').html(
            `<div class="alert">
            <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span> 
            ${response.descricao}
          </div>`
          );
        }
      }
    });

    event.stopPropagation();
    });