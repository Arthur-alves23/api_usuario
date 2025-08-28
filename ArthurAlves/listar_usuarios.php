<?php

header("Access-Control-Allow-Methods: GET");

require_once 'db.php'; // <- certifica que isso está certo e que define $conn

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Consulta todos os usuários
    $sql = "SELECT id, nome, email, telefone, endereco, estado, data_nascimento FROM api_usuarios";
    $result = $conn->query($sql);

    $usuarios = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        echo json_encode($usuarios, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(["mensagem" => "Nenhum usuário encontrado."], JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(405); // Método não permitido
    echo json_encode(["erro" => "Método não permitido. Use GET."], JSON_UNESCAPED_UNICODE);
}
?>