<?php
	$hostname='127.0.0.1:3307';
	$username='root';
	$password='';
	$basedados='avanca';
	$con=mysqli_connect($hostname,$username,$password,$basedados) or die ("Não foi possível conectar!");
	mysqli_set_charset($con, "utf8");
	//ALTER TABLE ___ DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
?>