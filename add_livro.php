<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'biblioteca');
    if ($conn->connect_error) die("Erro: " . $conn->connect_error);

    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano = $_POST['ano'];
    $genero = $_POST['genero'];

    $stmt = $conn->prepare("INSERT INTO livros (titulo, autor, ano_publicacao, genero) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $titulo, $autor, $ano, $genero);

    if ($stmt->execute()) {
        header("Location: biblioteca.php");
    } else {
        echo "Erro ao inserir livro.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Adicionar Livro</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Adicionar Novo Livro</h1>
    <form method="post">
      <input type="text" name="titulo" placeholder="Título" required>
      <input type="text" name="autor" placeholder="Autor" required>
      <input type="number" name="ano" placeholder="Ano de publicação" required>
      <input type="text" name="genero" placeholder="Gênero" required>
      <br>
      <button type="submit" class="btn">Cadastrar</button>
    </form>
  </div>
</body>
</html>
