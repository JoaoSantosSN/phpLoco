<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') { 

    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cards</title>

    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        body {
            background: #25d321;
            font-family: Arial, sans-serif;
        }

        .area {
            position: relative;
            width: 100vw;
            height: 100vh;
        }
        .card {
            position: absolute;
            background-color: #ffae00;
            border: 1px solid #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            user-select: none;
            color:black;
            text-decoration:none;
        }
        .card.vazio{
            background-color: #c8cfc6;
        }
        .card1 {
            left: 31.8%;
            top: 3%;
            width: 51%;
            height: 83.8%;
        }
        .card2 {
            left: 0.2%;
            top: 37.2%;
            width: 41.5%;
            height: 59%;
        }
        .card3 {
            left: 0.5%;
            top: 37.2%;
            width: 5.4%;
            height: 14.5%;
        }
        .card4 {
            left: 1.6%;
            top: 15.8%;
            width: 9%;
            height: 11.5%;
            transform: rotate(5deg);
        }
        .card5 {
            right: 1.7%;
            top: 28.6%;
            width: 19.3%;
            height: 45.3%;
            transform: rotate(-20deg);
        }
        .modal {
            display: none;
            font-family: 'Georgia'; 
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-conteudo {
            width: 30vw;
            min-width: 300px;
            padding: 30px;
            display: flex;
            flex-direction:column;
            justify-content:center;
            background: white;
            border-radius: 8px;
            text-align: center;
        }

        .modal-conteudo button {
            margin-top:1rem;
            padding: 8px 20px;
            cursor: pointer;
        }
        .formulario h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #333;
        }

        .campo {
            margin-bottom: 18px;
        }

        .campo label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }

        .campo select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            background: #fff;
            font-size: 15px;
            outline: none;
        }

        .campo select:focus {
            border-color: #4CAF50;
        }

        .formulario button {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            cursor: pointer;
        }
        .botoes{
            display: flex;
            width: 100%;
            gap: 5px;
        }
    </style>
</head>

<body>
    <div class="area">
        <?php
            include "connection.php";

            $count = 0;
            $result = "";
            for ($i=1; $i < 6; $i++) { 
                $query = mysqli_query($conn, "SELECT quantidade FROM locacao WHERE area='$i'");
                while ($quantidade = mysqli_fetch_array($query)){
                    $count += $quantidade['quantidade'];
                }
                if ($count < 1) {$result = "vazio";}

                echo "<a class='card card".$i." ".$result."' href='index.php?area=".$i."'>".$i."</a>";
                $result = "";
            }
        ?>
    </div>

    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['area'])) { 
            
            $area = $_GET['area'];

            $query = mysqli_query($conn, "SELECT bicicleta FROM locacao WHERE area='$area' AND quantidade > 0");

            echo "<div class='modal' style='display:flex;'>";
            echo "    <div class='modal-conteudo'>";
            echo "        <h1>Area ". $area ."</h1>";
            echo "        <table border=1>";
            echo "            <thead> <td>ID</td> <td>Modelo</td> <td>Valor</td> <td>Ação</td> </thead>";
            echo "            <tbody>";
            while ($item = mysqli_fetch_array($query)){ // pega o id das bicicleta
                $bicicletas_id = $item['bicicleta'];
                $bicicletas = mysqli_query($conn, "SELECT * FROM bicicletas WHERE id='$bicicletas_id'"); //pega as bicicleas
                while ($bike = mysqli_fetch_array($bicicletas)) {
                    echo "            <tr>";
                    echo "              <td>".$bike['id']."</td> <td>".$bike['modelo']."</td> <td>".$bike['valor']."</td> <td><a type='button' href='index.php?bike=".$bike['id']."?id=".$area."'>Vender</a></td>";
                    echo "            </tr>";
                }
            }
            echo "            </tbody>";
            echo "        </table>";
            echo "        <button onclick='fecharModal()'>";
            echo "            Fechar";
            echo "        </button>";
            echo "    </div>";
            echo "</div>";
        }

        else if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['bike'])) { 
            $id = $_GET['bike'];
            $id_area = $_GET['id'];
            $bicicleta = mysqli_query($conn, "SELECT modelo FROM bicicletas WHERE id='$id'");
            $bike = mysqli_fetch_assoc($bicicleta);

            echo "<div class='modal' style='display:flex;'>";
            echo "    <div class='modal-conteudo'>";
            echo "    <h1>". $bike['modelo'] ."</h1>";
            echo "    <form action='index.php' method='POST' class='formulario'>";
            echo "    <div class='campo'>";
            echo "        <label for='usuario'>Usuário:</label>";
            echo "        <select id='usuario' name='usuario'>";
            echo "            <option value=''>Selecione um usuário</option>";
            $usuarios = mysqli_query($conn, "SELECT * FROM usuarios");
            while ($user = mysqli_fetch_array($usuarios)){
                echo "            <option value='".$user['id']."'>".$user['User']."</option>";
            }
            echo "        </select>";
            echo "    </div>";

            echo "    <div class='campo'>";
            echo "        <label for='empresa'>Empresa:</label>";
            echo "        <select id='empresa' name='empresa'>";
            echo "            <option value=''>Selecione uma empresa</option>";
            $empresa_ids = mysqli_query($conn, "SELECT DISTINCT empresa FROM locacao WHERE area='$id_area'");
            while ($item = mysqli_fetch_array($empresa_ids)) {
                $id_empresa = $item['empresa'];
                $empresa = mysqli_query($conn, "SELECT * FROM empresas WHERE id='$id_empresa'");
                $dados = mysqli_fetch_assoc($empresa);
                echo "<option value='".$dados['id']."'>".$dados['empresa']."</option>";
            }
            echo "        </select>";
            echo "    </div>";

            echo "          <div class='botoes'>";
            echo "              <button onclick='fecharModal()'>Fechar</button>";
            echo "              <button type='submit'>Enviar</button>";
            echo "          </div>";
            echo "        </form>";
            echo "    </div>";
            echo "</div>";
        }
    ?>

    <script>
        function fecharModal() {
            window.location.href = 'index.php';
        }
    </script>

</body>
</html>