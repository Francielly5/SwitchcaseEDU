<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class = "container"></div>
    <form action="" method = "post">
     <label for="">Imprima o mês de 1 a 12</label>    
     <input type="text" name = "mes">  Digite o mês aqui
     <button type = "submit"> Gerar resposta</button>
 
</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
 
 
$num = $_POST ["mes"];
 
 
 
 
switch ($num){
 
case 1:
    echo " Janeiro ";
    break;
case 2:
    echo " Fevereiro ";
    break;
    case 3:
        echo " Março ";
        case 4:
            echo "Abril";
        case 5:
                echo "Maio";
           case 6:
            echo "Junho";
            case 7:
                echo "Julho";
                case 8:
                    echo "Agosto";
                    case 9:
                        echo "Setembro";
                        case 10:
                            echo "Outubro";
                            case 11:
                                echo "Novembro";
                                case 12:
                                    echo "Dezembro";
    

default:
echo "valor invalido";
 
 
}

}
?>

</body>

</html>