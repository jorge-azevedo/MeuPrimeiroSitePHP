<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <title>Agenda Digital</title>
    <style>
      body{
        <?php
        date_default_timezone_set('America/Sao_Paulo');
        $tarefas = "Nada por enquanto...";

        if($_SERVE["RESQUET METHOD] == "POST"){
          $tarefas = $_POST["tarefa"];
         } 
        background-color:#40f570;
      }
      </style>
  </head>
  <body>
    <h1>Minha Lista de Tarefas</h1>
    <h2>Hoje é dia <?php echo date ('d/m/y'); ?></h2>
    <h2>Agora são <?php echo date ('H:i:s'); ?></h2>
    
    <br/><br/>

    <from method="post" acition="">
      <label for="tarefa">Tarefa</label>
      <input type="text" id="tarefa" name="tarefa">
      <input type="submit" value="Salvar">
      </from>
  </body>
</html>