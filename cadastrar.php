<?php
include "conexao.php";
$nome = $_POST['nome'];
$idade= $_POST['idade'];
$sexo = $_POST['sexo'];
$data_nascimento = $_POST['data_nascimento'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$sintomas = $_POST['sintomas'];
$alergia = $_POST['alergia'];
$inicio_sintomas = $_POST['inicio_sintomas'];
$doenca_preexistente = $_POST['doenca_preexistente'];
$uso_medicamentos = $_POST['uso_medicamentos'];
$pressaopaciente = $_POST['pressaopaciente'];
$temperatura = $_POST['temperatura'];
$frequencia_cardiaca = $_POST['frequencia_cardiaca'];
$saturacao = $_POST['saturacao'];
$observacoes = $_POST['observacoes'];

$sql = "INSERT INTO tr(nome, idade, sexo, data_nascimento, cpf, telefone, endereco, sintomas, alergia, inicio_sintomas, doenca_preexistente, uso_medicamentos, pressaopaciente, temperatura, frequencia_cardiaca, saturacao, observacoes)VALUES('$nome', '$idade', '$sexo', '$data_nascimento', '$cpf', '$telefone', '$endereco', '$sintomas', '$alergia', '$inicio_sintomas', '$doenca_preexistente', '$uso_medicamentos', '$pressaopaciente', '$temperatura', '$frequencia_cardiaca', '$saturacao', '$observacoes' )";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>paciente cadastrado</title>
</head>
<body>
    <div class="conteiner">
     <?php
      if($coon ->query($sql) == TRUE){
echo "<h2> paciente cadastrado com sucesso </h2>";
echo "<div class = 'paciente'><div>";
echo "<b>nome: </b> $nome <br>";
echo "<b>idade: </b> $idade <br>";
echo "<b>cpf: </b> $cpf<br>";
echo "<b>sexo: </b> $sexo <br>";
echo "<b>data nascimento: </b> $data_nascimento <br>";
echo "<b>telefone: </b> $telefone <br>";
echo "<b>endereco: </b> $endereco <br>";
echo "<b>sintomas: </b> $sintomas <br>";
echo "<b>alergia: </b> $alergia <br>";
echo "<b>inicio_sintomas: </b> $inicio_sintomas<br>";
echo "<b>doenca_preexistentes: </b> $doenca_preexistente<br>";
echo "<b>uso_medicamento: </b> $uso_medicamentos<br>";
echo "<b>pressao: </b> $pressaopaciente <br>";
echo "<b>temperatura: </b> $temperatura<br>";
echo "<b>frequencia_cardiaca: </b> $frequencia_cardiaca<br>";
echo "<b>saturacao: </b> $saturacao<br>";
echo "<b>observacoes: </b> $observacoes<br>";


      }else{
echo "<p> erro ao cadastrar o paciente".$coon->error . "</p>";
      }
      $coon->close();
     ?>
    </div>
</body>
</html>