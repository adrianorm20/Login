<?php
require_once '../conexao/conexao.php';


$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

// Verifica se o e-mail já está cadastrado
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$stmt->bindParam(':email', $email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    die("Este e-mail já está em uso.");
}

// Upload da foto de perfil
$fotoNome = '';
if (!empty($_FILES['foto']['name'])) {
    $fotoNome = time() . '_' . $_FILES['foto']['name'];
    $destino = '../uploads/' . $fotoNome;
    move_uploaded_file($_FILES['foto']['tmp_name'], $destino);
}

// Inserir o usuário no banco de dados
$stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, foto) VALUES (:nome, :email, :senha, :foto)");
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':senha', $senha);
$stmt->bindParam(':foto', $fotoNome);
$stmt->execute();


header('Location: ../login');
exit;
?>
