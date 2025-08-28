<?php

// 🔒 validação de senha forte
function validarSenhaForte($senha)
{
    // mínimo 8 caracteres, pelo menos 1 maiúscula, 1 minúscula, 1 número e 1 caractere especial (incluindo #)
    $regex = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%?#&])[A-Za-z\d@$!%?#&]{8,}$/";
    return preg_match($regex, $senha);
}

?>
