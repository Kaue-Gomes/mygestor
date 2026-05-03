<?php
require __DIR__ . '/auth.php';

// Teste de geração de token
$token = Auth::generateToken(1, 'teste@email.com');
echo "Token gerado: <br>" . $token . "<br><br>";

// Teste de decodificação
$decoded = Auth::verifyToken($token);
echo "Token decodificado: <pre>";
print_r($decoded);
echo "</pre>";

// Teste com token inválido
$invalid = Auth::verifyToken('token.invalido.123');
echo "Teste com token inválido deve retornar false: ";
var_dump($invalid);
?>
