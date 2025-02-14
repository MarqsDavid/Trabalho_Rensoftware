function validCadUsuario(){
	
	d = document.formUsuario;
	var texto = "";
	var erro = 0;
	
	if (d.email.value == ""){
		erro = 1;
		document.getElementById('email').style.backgroundColor="#f2f2f2";
	}

	if ((d.email.value.length != 0) && ((d.email.value.indexOf("@") < 1) || (d.email.value.indexOf('.') < 7))){
		erro = 1;
		document.getElementById('email').style.backgroundColor="#f2f2f2";
	}

	if (d.email.value != ""){document.getElementById('email').style.backgroundColor="transparent";}

	if($("#entidadeTipo").length === 1){
	if (d.entidadeTipo.value == 0){
		erro = 1;
		document.getElementById('entidadeTipo').style.backgroundColor="#f2f2f2";
	}

	if (d.entidadeTipo.value != 0){document.getElementById('entidadeTipo').style.backgroundColor="transparent";}	
	}

	if($("#funcionario").length === 1){
	if (d.funcionario.value == 0){
		erro = 1;
		document.getElementById('funcionario').style.backgroundColor="#f2f2f2";
	}

	if (d.funcionario.value != 0){document.getElementById('funcionario').style.backgroundColor="transparent";}
	}
	
	if (d.tipoUsuario.value == 0){
		erro = 1;
		document.getElementById('tipoUsuario').style.backgroundColor="#f2f2f2";
	}

	if (d.tipoUsuario.value != 0){document.getElementById('tipoUsuario').style.backgroundColor="transparent";}

	

}

function validCadUsuarioAlt(){
	
	d = document.formUsuario;
	var texto = "";
	var erro = 0;

	if (d.tipoUsuario.value == 0){
		erro = 1;
		texto = texto + "* Selecione o grupo de usuário.<br />";
		document.getElementById('tipoUsuario').style.backgroundColor="#f2f2f2";
	}

	if (d.tipoUsuario.value != ""){document.getElementById('tipoUsuario').style.backgroundColor="transparent";}

	if (erro ==1){
		document.getElementById('help-block').innerHTML = texto;
		return false;
	}	
}

function validPerfilUsuarioAlt(){

	d = document.perfilUsuarioAlt;
	var texto = "";
	var erro = 0;

	  
	var cpf        = d.cpfCnpj.value.replace(/\D/g,"");
	var telefone   = d.telefone.value.replace(/\D/g,"");
	var celular    = d.celular.value.replace(/\D/g,"");

	if (d.nome.value == ""){
		erro = 1;
		texto = texto + "* Preencha o campo nome.<br />";
		document.getElementById('nome').style.backgroundColor="#f2f2f2";
	}

	if (d.nome.value != ""){document.getElementById('nome').style.backgroundColor="transparent";}

	if (d.nascimento.value == ""){
		erro = 1;
		texto = texto + "* Preencha o campo nascimento.<br />";
		document.getElementById('nascimento').style.backgroundColor="#f2f2f2";
	}

	if (d.nascimento.value != ""){document.getElementById('nascimento').style.backgroundColor="transparent";}

	if (d.email.value == ""){
		erro = 1;
		texto = texto + "* Preencha o campo e-mail.<br />";
		document.getElementById('email').style.backgroundColor="#f2f2f2";
	}

	if (d.email.value != ""){
		document.getElementById('email').style.backgroundColor="transparent";
	}
	
	if (cpf == ""){
		erro = 1;
		texto = texto + "* Preencha o campo CPF.<br />";
		document.getElementById('cpfCnpj').style.backgroundColor="#f2f2f2";
	}

	if (cpf.length < 11){
		erro = 1;
		texto = texto + "* CPF inválido.<br />";
		document.getElementById('cpfCnpj').style.backgroundColor="#f2f2f2";
	}

	if (cpf == "00000000000" || 
		cpf == "11111111111" || cpf == "22222222222" || cpf == "33333333333" || 
		cpf == "44444444444" || cpf == "55555555555" || cpf == "66666666666" || 
		cpf == "77777777777" || cpf == "88888888888" || cpf == "99999999999" ){
		erro = 1;
		texto = texto + "* CPF inválido.<br />";
		document.getElementById('cpfCnpj').style.backgroundColor="#f2f2f2";
	}

	if (cpf != ""){document.getElementById('cpfCnpj').style.backgroundColor="transparent";}
	
	if (d.cidade.value == 0){
		erro = 1;
		texto = texto + "* Selecione uma cidade.<br />";
		document.getElementById('cidade').style.backgroundColor="#f2f2f2";
	}

	if (d.cidade.value != 0){document.getElementById('cidade').style.backgroundColor="transparent";}

	if (telefone == "0000000000" || 
		telefone == "1111111111" || telefone == "2222222222" || telefone == "3333333333" || 
		telefone == "4444444444" || telefone == "5555555555" || telefone == "6666666666" || 
		telefone == "7777777777" || telefone == "8888888888" || telefone == "9999999999" ){
		erro = 1;
		texto = texto + "* Telefone inválido.<br />";
		document.getElementById('telefone').style.backgroundColor="#f2f2f2";
	}
	
	if (d.telefone.value == ""){
		erro = 1;
		texto = texto + "* Preencha o campo telefone.<br />";
		document.getElementById('telefone').style.backgroundColor="#f2f2f2";
	}

	if(d.telefone.value != ""){document.getElementById('telefone').style.backgroundColor="transparent";}
	
	if (celular == "0000000000" || 
		celular == "1111111111" || celular == "2222222222" || celular == "3333333333" || 
		celular == "4444444444" || celular == "5555555555" || celular == "6666666666" || 
		celular == "7777777777" || celular == "8888888888" || celular == "9999999999" ){
		erro = 1;
		texto = texto + "* Celular inválido.<br />";
		document.getElementById('celular').style.backgroundColor="#f2f2f2";
	}
	
	if (erro ==1){
		document.getElementById('help-block').innerHTML = texto;
		return false;
	}
	
}

function validCadFuncionario(){
	
	d = document.formFuncionario;
	var texto = "";
	var erro = 0;
	var ico = '<span class="glyphicon glyphicon-ban-circle"></span>';

	var cpf        = d.cpfCnpj.value.replace(/\D/g,"");
	var telefone   = d.telefone.value.replace(/\D/g,"");
	var celular    = d.celular.value.replace(/\D/g,"");
    
    if (d.nome.value == ""){
		erro = 1;
		texto = texto + ico + " Preencha o campo nome.<br />";
		document.getElementById('nome').style.backgroundColor="#f2f2f2";
	}

	if (d.nome.value != ""){document.getElementById('nome').style.backgroundColor="transparent";}

	if (d.nascimento.value == ""){
		erro = 1;
		texto = texto + ico + " Preencha o campo nascimento.<br />";
		document.getElementById('nascimento').style.backgroundColor="#f2f2f2";
	}

	if (d.nascimento.value != ""){document.getElementById('nascimento').style.backgroundColor="transparent";}

	if (d.email.value == ""){
		erro = 1;
		texto = texto + ico + " Preencha o campo e-mail.<br />";
		document.getElementById('email').style.backgroundColor="#f2f2f2";
	}

	if ((d.email.value.length != 0) && ((d.email.value.indexOf("@") < 1) || (d.email.value.indexOf('.') < 7))){
		erro = 1;
		texto = texto + ico + " E-mail inválido.<br />";
		document.getElementById('email').style.backgroundColor="#f2f2f2";
	}

	if (d.email.value != ""){document.getElementById('email').style.backgroundColor="transparent";}

	if (cpf == "00000000000" || 
		cpf == "11111111111" || cpf == "22222222222" || cpf == "33333333333" || 
		cpf == "44444444444" || cpf == "55555555555" || cpf == "66666666666" || 
		cpf == "77777777777" || cpf == "88888888888" || cpf == "99999999999" ){
		erro = 1;
		texto = texto + ico + " CPF inválido.<br />";
		document.getElementById('cpfCnpj').style.backgroundColor="#f2f2f2";
	}

	if (cpf != ""){document.getElementById('cpfCnpj').style.backgroundColor="transparent";}

	if (d.cidade.value == 0){
		erro = 1;
		texto = texto + ico + " Selecione uma cidade.<br />";
		document.getElementById('cidade').style.backgroundColor="#f2f2f2";
	}

	if (d.cidade.value != 0){document.getElementById('cidade').style.backgroundColor="transparent";}

	if (telefone == "0000000000" || 
		telefone == "1111111111" || telefone == "2222222222" || telefone == "3333333333" || 
		telefone == "4444444444" || telefone == "5555555555" || telefone == "6666666666" || 
		telefone == "7777777777" || telefone == "8888888888" || telefone == "9999999999" ){
		erro = 1;
		texto = texto + ico + " Telefone inválido.<br />";
		document.getElementById('telefone').style.backgroundColor="#f2f2f2";
	}
	
	if (d.telefone.value == ""){
		erro = 1;
		texto = texto + ico + " Preencha o campo telefone.<br />";
		document.getElementById('telefone').style.backgroundColor="#f2f2f2";
	}

	if(d.telefone.value != ""){document.getElementById('telefone').style.backgroundColor="transparent";}
	
	if (celular == "0000000000" || 
		celular == "1111111111" || celular == "2222222222" || celular == "3333333333" || 
		celular == "4444444444" || celular == "5555555555" || celular == "6666666666" || 
		celular == "7777777777" || celular == "8888888888" || celular == "9999999999" ){
		erro = 1;
		texto = texto + ico + " Celular inválido.<br />";
		document.getElementById('celular').style.backgroundColor="#f2f2f2";
	}

		
}

function validaSenhaAlt(){
	
	d = document.formAlteraSenha;
	var texto = "";
	var erro = 0;

	if (d.senha.value != d.confirmaSenha.value ){
		erro = 1;
		texto = texto + "* Senha Diferente.<br />";
		document.getElementById('confirmaSenha').style.backgroundColor="rgb(255, 237, 237)";
	}

	if (erro ==1){
		return false;
	}	
}

function validCadGrupoUsuario(){
	
	d = document.formGrupoUsuario;
	var texto = "";
	var erro = 0;

	if (d.nome.value == ""){
		erro = 1;
		texto = texto + "* Preencha o campo nome.<br />";
		document.getElementById('nome').style.backgroundColor="#f2f2f2";
	}

	if (d.nome.value != ""){document.getElementById('nome').style.backgroundColor="transparent";}

	if (erro ==1){
		document.getElementById('help-block').innerHTML = texto;
		return false;
	}	
}


jQuery.fn.validaData = function(){
$(this).change(function(event){
$valor = $(this).val();
if($valor){
$erro = "";
var expReg = /^((0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[012])\/[1-2][0-9]\d{2})$/;
if($valor.match(expReg)){
var $dia = parseFloat($valor.substring(0,2));
var $mes = parseFloat($valor.substring(3,5));
var $ano = parseFloat($valor.substring(6,10));

if(($mes==4 && $dia>30) || ($mes==6 && $dia>30) || ($mes==9 && $dia>30) || ($mes==11 && $dia>30)){
$erro = "Data incorreta! O mês especificado na data "+$valor+" contém 30 dias.";
}else{
if($ano%4!=0 && $mes==2 && $dia>28){
$erro = "Data incorreta!! O mês especificado na data "+$valor+" contém 28 dias."
}else{
if($ano%4==0 && $mes==2 && $dia>29){
$erro = "Data incorreta!! O mês especificado na data "+$valor+" contém 29 dias.";
}
}
}
}else{
$erro = "Formato de data "+$valor+" é inválido";
}
if($erro){
$(this).val("");
document.getElementById('help-block').innerHTML = $erro;
setTimeout(function(){ $(this).focus();},50);
}else{
return $(this);
}
}else{
return $(this);
}
});
}















