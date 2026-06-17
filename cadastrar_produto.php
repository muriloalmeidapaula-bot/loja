<?php
    require './db/conexao.php'; #busca o arquivo de conexão com o banco

    if($_POST){ #se for uma requisição(Pedido) fo tipo POST(Envio)
        $nome = $_POST['nome']; #busca o campo nome
        $preco = $_POST['preco']; #busca o campo preco

        $sql = "INSERT INTO PRODUTOS(nome, preco) VALUES ('$nome', $preco)"; #entrutura o comando sql para enviar ao banco

        $conexao->query($sql); #envia o comando acima ao banco
    }
?>

<!--FORMULARIO PARA CADASTRO DE PRODUTOS-->
<form method="POST">
    <label for="">Nome</label>
    <input type="text" name="nome">

    <label for="">Preco</label>
    <input type="number" step="0.01" inputmode="decimal" name="preco">

    <button type="submit">
        Cadastro
    </button>
</form>

<h1>Lista de Produtos</h1>
<?php
    require './db/conexao.php';

    $sql = "SELECT * FROM PRODUTOS";

    $resultado = $conexao->query($sql);

    while($linha = $resultado->fetch_assoc()) {
        echo "
            Produto/Preço: {$linha['nome']} || {$linha['preco']}<br>
        ";

    }
?>