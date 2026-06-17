<?php
    require './db/conexao.php'; #busca o arquivo de conexão com o banco

    if($_POST){ #se for uma requisição(Pedido) fo tipo POST(Envio)
        $nome = $_POST['nome']; #busca o campo nome

        $sql = "INSERT INTO USUARIOS(nome) VALUES ('$nome')"; #entrutura o comando sql para enviar ao banco

        $conexao->query($sql); #envia o comando acima ao banco
    }
?>

<!--FORMULARIO PARA CADASTRO DE CLIENTES-->
<form method="POST">
    <label for="">Nome</label>
    <input type="text" name="nome">

    <button type="submit">
        Cadastro
    </button>
</form>

<h1>Lista de clientes</h1>
<?php
    require './db/conexao.php';

    $sql = "SELECT * FROM USUARIOS";

    $resultado = $conexao->query($sql);

    while($linha = $resultado->fetch_assoc()) {
        echo "Usuário: {$linha['nome']} <br>";
    }
?>