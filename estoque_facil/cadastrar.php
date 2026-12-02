<?php
// Conexão com o banco de dados
include "config/conexao.php";
// Recebendo os dados do formulário
$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$qtd = $_POST["quantidade"];
// Variável para armazenar o nome da imagem
$nomeImagem = null;
// Verificando se o arquivo foi enviado e se não houve erro no upload
if(isset($_FILES['imagem']) &&
$_FILES['imagem']['error'] == UPLOAD_ERR_OK){
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extensao = strtolower(pathinfo($_FILES["imagem"]["name"],PATHINFO_EXTENSION));
// Verificando se a extensão do arquivo é permitida
    if(!in_array($extensao, $extensoesPermitidas)){
        die("Formato não permitido.");
    }
// Verificando se o tamanho do arquivo é maior que 2MB
    if($_FILES['imagem']['size'] > 2 * 1024 * 1024){
        die('Imagem muito grande!!!');
    }
// Gerando um nome único para a imagem e movendo o arquivo para a pasta uploads
    $nomeImagem = uniqid('produto_') . '.' . $extensao;
    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeImagem);
}
// Inserindo os dados no banco de dados
$sql = "INSERT INTO tb_produtos(nome, qtd, preco, categoria, imagem)
        VALUES ('$nome', '$qtd', '$preco', '$categoria', '$nomeImagem')";
// Executando a query e verificando se houve sucesso
if($conexao->query($sql)){
    echo "Produto cadastrado com sucesso";
}
// Caso contrário, exibindo uma mensagem de erro
else{
    echo "Erro ao cadastrar produto, chame o TI";
}
?>