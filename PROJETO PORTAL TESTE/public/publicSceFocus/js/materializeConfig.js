// document.location.reload(true);
var myVar;
$(document).ready(function(){
    $(".button-collapse").sideNav();
    $('ul.tabs').tabs();

    $('.acionarColapsedMovel').click(function(){
        $('#sidenav-overlay').remove();
        $('.button-collapse').click();
    });
    myFunction();
});

window.onpageshow = function(event) {
    showPage();
};

function myFunction() {
    myVar = setTimeout(showPage, 100);
}

function showPage()
{
    $('.loader-custon').fadeOut(200);
    $('#loader').fadeOut(200);
}

function carregafiontroEmpresa(){
    $('.loader-custon').fadeIn(200);
    $('#loader').fadeIn(200);
    $('#formRequestEmpresa').submit();
}

function carregaFiltro(el)
{
    $('.loader-custon').fadeIn(200);
    $('#loader').fadeIn(200);
    $('#formRequest').submit();
}

$('a.nextPage').click(function(){
    $('.loader-custon').fadeIn(200);
    $('#loader').fadeIn(200);
    showPage();
});

function mudarSenhaUsuario()
{
    $('.button-collapse').sideNav('hide');
    

    $('.modal').modal();
    $('#modalMudarSenha').modal('open');

}

$('#alterarSenhaUsuarioBtn').click(function(){

    var senha        = $('input[name=senha]').val();
    var confir_senha = $('input[name=recuperar_senha]').val();

    if( senha !== confir_senha )
    {
        $('#alert-msg').html(
            `<div id="alert-msg" style="text-align: center;"><br>
                <div class="alert">
                    <span class="closebtn" onclick="this.parentElement.style.display='none';">×</span>
                    As senhas informadas são diferentes
                </div>
            </div>`
        );
    }
    else if(senha == '' || confir_senha == '' ){
        $('#alert-msg').html(
            `<div id="alert-msg" style="text-align: center;"><br>
                <div class="alert">
                    <span class="closebtn" onclick="this.parentElement.style.display='none';">×</span>
                    Verifique os dados informados
                </div>
            </div>`
        );
    }
    else
    {
        $('#alterarSenhaUsuario').submit();
    }
});