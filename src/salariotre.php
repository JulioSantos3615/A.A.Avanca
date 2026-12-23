<?php
	if(!isset($_SESSION)){
		session_start();
	}

	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}

	function listarMesesPassados($dataInicial) {
	    $resul = [];
	    $dataAtual = new DateTime();
	    $dataTemp = new DateTime($dataInicial);

	    while ($dataTemp <= $dataAtual) {
	        $ano = $dataTemp->format('Y');
	        $mes = $dataTemp->format('m');

	        $resul[0][] = $mes;
	        $resul[1][] = $ano;

	        $dataTemp->modify('+1 month');
	    }

	    return $resul;
	}

	/*$dat = "2022-01-01";
	$arr = listarMesesPassados($dat);

	for ($i = 0; $i < count($arr[0]); $i++) {
	    echo $arr[0][$i] . " " . $arr[1][$i] . ", ";
	}

	$dataAtual = date('Y-m-d H:i:s');
	echo $dataAtual;*/

	if(isset($_POST['pagar'])){
		require '../config/conecta.php';
		$mes=mysqli_real_escape_string($con, $_POST['mes']);
		$ano=mysqli_real_escape_string($con, $_POST['ano']);
		$idtre=mysqli_real_escape_string($con, $_POST['idtre']);
		$sqlconf="SELECT * FROM salario WHERE IdTreinador = '$idtre' and Mes = '$mes' and Ano = '$ano'";
		$res=$con->query($sqlconf);
		if($res->num_rows==0){
			$sql="INSERT INTO salario (IdTreinador, Mes, Ano) VALUES ('$idtre', '$mes', '$ano')";
			$con->query($sql);
		}else{
			echo '<script>alert("Salário Pago");</script>';
		}
		$con->close();
	}

	if(isset($_POST['cancelar'])){
		require '../config/conecta.php';
		$mes=mysqli_real_escape_string($con, $_POST['mes']);
		$ano=mysqli_real_escape_string($con, $_POST['ano']);
		$idtre=mysqli_real_escape_string($con, $_POST['idtre']);
		$sqlconf="SELECT * FROM salario WHERE IdTreinador = '$idtre' and Mes = '$mes' and Ano = '$ano'";
		$res=$con->query($sqlconf);
		if($res->num_rows==1){
			$sql="DELETE FROM salario WHERE IdTreinador = '$idtre' AND Mes = '$mes' AND Ano = '$ano'";
			$con->query($sql);
		}else{
			echo '<script>alert("Pagamento Cancelado");</script>';
		}
		$con->close();
	}
?>
<!DOCTYPE html>
	<head>
		<title></title>
		<link rel="icon" href="../img/aaa.svg" type="image/svg+xml">
		<meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="../css/css.css">
		<script src="https://kit.fontawesome.com/390ddb5dac.js" crossorigin="anonymous"></script>
		<script src="../js/js.js"></script>
	</head>
	<body>
		<div class="paginainicio">
			<div class="menulog_reg">
				<div><a href="mensaljog.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
				<div class="login2"><a href="administracaosalarios.php">VOLTAR</a></div>
			</div>
			<div class="admensal2">
				<?php
					if(isset($_POST['saltreinador'])){
						$_SESSION['saltreinador']=$_POST['saltreinador'];
					}
					if(isset($_SESSION['saltreinador'])){
						require "../config/conecta.php";
						$idt=$_SESSION['saltreinador'];
						$sql="SELECT t.NomeTre, t.IdTreinador, t.DataIngresso, s.* FROM salario as s RIGHT JOIN treinador as t ON t.IdTreinador = s.IdTreinador WHERE t.IdTreinador = $idt";
						$r=$con->query($sql);
						if($r->num_rows>0){
							$b=$r->fetch_assoc();
							echo '<p class="alignmens">Salários: '.$b['NomeTre'].'</p>';
							echo '<div class="mensalidades">';
							$mesesPassados = listarMesesPassados($b['DataIngresso']);
							mysqli_data_seek($r, 0);
							$linhas=0;
							for ($i = count($mesesPassados[0])-1; $i >= 0; $i--) {
								if ($linhas % 5 == 0 and $linhas != 0) {
									echo '</div>';
								}
								if ($linhas % 5 == 0 or $linhas == 0) {
									echo '<div class="linha">';
								}
						        mysqli_data_seek($r, 0);
						        $count=0;
						        while($a=$r->fetch_assoc()){
						        	if($mesesPassados[0][$i]==$a['Mes'] and $mesesPassados[1][$i]==$a['Ano']){
										echo '<form method="POST" action="">';
										echo '<input type="hidden" name="idtre" value="'.$idt.'">';
										echo '<input type="hidden" name="mes" value="'.$mesesPassados[0][$i].'">';
										echo '<input type="hidden" name="ano" value="'.$mesesPassados[1][$i].'">';
										echo '<div class="pago">';
										echo $mesesPassados[0][$i].'/'.$mesesPassados[1][$i].'<br>';
										echo 'PAGO<br>';
										echo '<button class="pagcancel" type="submit" name="cancelar">Cancelar</button>';
										echo '</div></form>';
										$count++;
									}
								}
								if($count==0){
									echo '<form method="POST" action="">';
										echo '<input type="hidden" name="idtre" value="'.$idt.'">';
										echo '<input type="hidden" name="mes" value="'.$mesesPassados[0][$i].'">';
										echo '<input type="hidden" name="ano" value="'.$mesesPassados[1][$i].'">';
										echo '<button type="submit" name="pagar" class="a_pagar">';
									echo $mesesPassados[0][$i].'/'.$mesesPassados[1][$i].'<br>';
									echo 'A PAGAR';
									echo '</button></form>';
								}
								$linhas++;	
						    }
						    if ($linhas % 5 != 0) {
								echo '</div>';
							}
						    echo '</div>';
						}else{
							echo '<div class="mensalidades">';
							echo '<p>Não foram encontrados resultados.</p>';
							echo '</div>';
						}
						$con->close();
					}else{
						header("Location: administracaosalarios.php");
					}
				?>
			</div>
		</div>
	</body>
</html>