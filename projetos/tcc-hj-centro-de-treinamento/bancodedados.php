<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Verifica se o email já está cadastrado
    $sql = "SELECT * FROM usuario WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<script>
                alert('Este usuário já está cadastrado.');
                window.location.href = 'quiz.html';
              </script>";
    } else {
        // Insere os dados na tabela usuario
        $sql = "INSERT INTO usuario (NOME, EMAIL) VALUES ('$nome', '$email')";

        if ($conn->query($sql) === TRUE) {
            // Obtém o ID do último registro inserido
            $iduser = $conn->insert_id;

            // Inicia a sessão e armazena o ID do usuário
            session_start();
            $_SESSION['iduser'] = $iduser;

            echo "<script>
                    alert('Cadastro concluído com sucesso.');
                    window.location.href = 'quiz.html';
                  </script>";
        } else {
            echo "Erro ao cadastrar: " . $conn->error;
        }
    }

    $conn->close();
} else {
    echo "Requisição inválida. Utilize o método POST.";
}
