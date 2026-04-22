<?php

if(isset($_POST['btn'])){

$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$operacao =  $_POST['operacao'];

echo $n1;
echo $n2;
echo $operacao;


}


/*
		Switch($operacao){
	case "+":
		echo $n1+$n2;
		break;
	case "-":
		echo $n1-$n2;
		break;
	case "/":
		echo $n1/$n2;
		break;
	case "*":
		echo $n1*$n2;
		break;
	default:
		echo "Operação inválida!";
		break;
}



*/


?>