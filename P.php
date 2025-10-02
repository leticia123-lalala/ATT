<?php 
    $peso =filter_input(INPUT_POST, "peso");
    $altura =filter_input(INPUT_POST, "altura");
    echo $peso;
    echo $altura;

    $IMC = $peso / ($altura * $altura);
    
    if($IMC < 18.5){
        echo "Abaixo do peso";      }
        echo "<h2>RESULTADO:</h2>";
        echo " <input type='text' name='Resultado' id='Resultado' placeholder='Resultado' value='$IMC. Abaixodo do peso'>";

    if($IMC >= 18.5 && $IMC <= 24.9){
        echo "Peso normal";      }

    if($IMC >= 25 && $IMC <= 29.9){
        echo "Sobrepeso";      }   
 

    

?>