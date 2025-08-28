<?php

header("Access-Control-Allow-Methods: DELETE");

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Lê o ID do usuário na URL (ex: excluir_usuario.php?id=UUID)
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $stmt = $conn->prepare("DELETE FROM api_usuarios WHERE id = ?");
        $stmt->bind_param("s", $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(["mensagem" => "Usuário deletado com sucesso"], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(["erro" => "Usuário não encontrado"], JSON_UNESCAPED_UNICODE);
            }
        }

        $stmt->close();
    } else {
        http_response_code(400);
        echo json_encode(["erro" => "ID do usuário não foi fornecido"], JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(405); // Método não permitido
    echo json_encode(["erro" => "Método não permitido. Use DELETE."], JSON_UNESCAPED_UNICODE);
}

?>