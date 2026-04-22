<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

<form method="POST" action="calcular.php">
<input type="number" name="n1"><br>
<input type="number" name="n2"><br>
<select name="operacao">
	<option>+</option>
	<option>-</option>
	<option>*</option>
	<option>/</option>
</select><br>
<input type="submit" value="Calcular" name="btn">
</form>

<a href="calcular2.php?n1=8&n2=2&operacao=*">Enviar</a>


</body>
</html>



