
<?php

$usuario_cadastrado = "admin";
$senha_correta = "1234";

$tentativa_variavel = "administrador";
$tentativa_senha = "12345";

$acesso_concedido = ($tentativa_variavel == $usuario_cadastrado) && ($tentativa_senha == $senha_correta);

var_dump($acesso_concedido);

?>