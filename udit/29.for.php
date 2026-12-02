<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="autoformulario.css">

<?php 
/*Ejemplo de FOR*/

echo "<ol>";
for ($x = 1 ; $x<7 ; $x++) {
    echo "<li> Elemento $x </li>";
}

echo "</ol>";

echo "<select>";

for ($x = 1 ; $x<=7 ; $x++) {
    echo "<option>" . date('d M y', strtotime("+ $x day"))."</option>";
}

echo "</select>";

$filas = 6;
$columnas = 7;

echo "<table>";
for ($f = 1 ; $f<=$filas ; $f++) {
    echo "<tr>";
    for ($c = 1 ; $c<=$columnas ; $c++) {
        echo "<td>";
        echo "| $f - $c |";
        echo "<td>";
    }
    echo "</tr>";
}
echo "</table>"

?>

<br><br>

 <?php if(!$_POST) {   ?>
                <form method='post' action=" <?=$_SERVER['PHP_SELF'] ?>">
                Numero
                <input type='number' name='numero' value="1" required> <br>
                <input type='submit' value='Ver su tabla de multiplicar'>
            </form>
   

      <?php  } else {
        $num = $_POST["numero"];
        
        for ($i=1 ; $i<=10; $i++){
            echo "<p>$num x $i = " . $num*$i ."</p>";
        }
      } ?> 
      
     

