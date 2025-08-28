<?php

header("Access-Control-Allow-Methods: GET");

// Conexão com o banco
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = $_GET['id'];

        $stmt = $conn->prepare("SELECT id, nome, email, telefone, endereco, estado, data_nascimento FROM api_usuarios WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $usuario = $result->fetch_assoc();
            echo json_encode($usuario, JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(["erro" => "Usuário não encontrado"], JSON_UNESCAPED_UNICODE);
        }

        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["erro" => "ID do usuário não fornecido"], JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(405);
    echo json_encode(["erro" => "Método não permitido. Use GET."], JSON_UNESCAPED_UNICODE);
}


?>