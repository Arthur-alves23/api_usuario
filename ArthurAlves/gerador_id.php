<?php

// Gera um UUID v4
function gerarUuid() {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40); // versão 4
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80); // variante

    // Converte os bytes em string hexadecimal e formata como UUID
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4)); 
}

// Função para cadastrar o cliente com UUID
function cadastrarClienteComUUID($nome, $email, $telefone,      $endereco, $estado, $data_nascimento, $conn) {
    $uuid = gerarUuid();

    // Preparar a query para inserir os dados no banco
    $stmt = $conn->prepare("INSERT INTO clientes (id, nome, email, telefone, endereco, estado, data_nascimento) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $uuid, $nome, $email, $telefone, $endereco, $estado, $data_nascimento);


    // Executar a query

    if ($stmt->execute()) {
        $cliente = [
            "id" => $uuid,
            "nome" => $nome,
            "email" => $email,
            "telefone" => $telefone,
            "endereco" => $endereco,
            "estado" => $estado,
            "data_nascimento" => $data_nascimento,
            "criado_em" => date("Y-m-d H:i:s")
        ];

        $stmt->close(); // fecha corretamente

        return [
            "mensagem" => "Cliente cadastrado com sucesso",
            "cliente" => $cliente
        ];
    } else {
        $erro = $stmt->error;
        $stmt->close(); //  fecha  mesmo com erro

        return [
            "mensagem" => "Erro ao cadastrar cliente",
            "erro" => $erro
        ];
    }
}
?>