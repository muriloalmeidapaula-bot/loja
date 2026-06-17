<h1>Lista de Pedidos</h1>
<form method="GET">
    <label>Filtrar:</label>
    <select name="filtro">
        <option value="todos">Todos os pedidos</option>

        <option value="produtos">Apenas produtos vinculados</option>

        <option value="clientes"> Apenas clientes vinculados</option>
    </select>

    <button type="submit">
        Buscar
    </button>
</form>

<hr>

<?php

    require './db/conexao.php';

    $filtro = $_GET['filtro'] ?? 'todos';

    if($filtro == 'todos'){
        $sql = "
        SELECT
            usuarios.nome AS usuario,
            produtos.nome AS produto,
            pedidos.quantidade

        FROM pedidos

        JOIN usuarios
        ON pedidos.id_usuario = usuarios.id_usuario

        JOIN produtos
        ON pedidos.id_produto = produtos.id_produto
        ";

        $resultado = $conexao->query($sql);

        while($linha = $resultado->fetch_assoc()){

            echo "
                Cliente: {$linha['usuario']} <br>
                Produto: {$linha['produto']} <br>
                Quantidade: {$linha['quantidade']} <br>
                <hr>
            ";
        }

    }

    elseif($filtro == 'produtos'){

        $sql = "
        SELECT DISTINCT
            produtos.nome AS produto

        FROM pedidos

        LEFT JOIN produtos
        ON pedidos.id_produto = produtos.id_produto
        ";

        $resultado = $conexao->query($sql);

        while($linha = $resultado->fetch_assoc()){

            echo "
                Produto: {$linha['produto']} <br>
                <hr>
            ";
        }

    }

    elseif($filtro == 'clientes'){

        $sql = "
        SELECT DISTINCT
            usuarios.nome AS usuario

        FROM pedidos

        LEFT JOIN usuarios
        ON pedidos.id_usuario = usuarios.id_usuario
        ";

        $resultado = $conexao->query($sql);

        while($linha = $resultado->fetch_assoc()){

            echo "
                Cliente: {$linha['usuario']} <br>
                <hr>
            ";
        }
    }

?>

<a href="./cadastrar_cliente.php">Cadastro de cliente</a>
</br>
<a href="./cadastrar_produto.php">Cadastro de produto</a>
</br>
<a href="./cadastrar_pedido.php">Cadastro de Pedido</a>
</br>