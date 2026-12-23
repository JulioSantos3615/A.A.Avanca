<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}
	if(isset($_POST['idutilizadoraddtre'])){
		$idu=$_POST['idutilizadoraddtre'];
	}

	if(isset($_POST['escolher'])){
		require "../config/conecta.php";
		$idu=mysqli_real_escape_string($con, $_POST['idu']);
		$idjt=mysqli_real_escape_string($con, $_POST['escolher']);
		$sql="UPDATE jogador SET IdUtilizador = $idu WHERE IdJogador = $idjt";
		$con->query($sql);
		$con->close();
		header("Location: administracao.php");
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
				<div><a href="escolherjogador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
				<div class="login2"><a href="administracao.php">VOLTAR</a></div>
			</div>
			<div class="administracao">
				<form method="POST" action="">
					<label class="lblpesquisa">
						<input type="text" name="pesquisa" placeholder="Pesquisar">
						<input type="hidden" name="idu" value="<?php echo $idu; ?>">
						<button type="submit" name="pesquisar">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
					</label>
				</form>
				<?php
					if(isset($_POST['pesquisar'])){
						require "../config/conecta.php";
						$val=$_POST['pesquisa'];
						$chars = str_split($val);
						$valor = implode('%', $chars);
						$idu=$_POST['idu'];
						$sql="SELECT * FROM treinador LEFT JOIN imagem ON treinador.IdImagemTre = imagem.IdImagem WHERE (NomeTre LIKE '%$valor%' OR IdTreinador LIKE '%$valor%') AND treinador.IdUtilizador IS NULL";
						$r=$con->query($sql);
						if($r->num_rows>0){
							if($val!=""){
								echo '<p>Resultados encontrados para: "'.$val.'".</p>';
							}
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Imagem</th>
							<th>Id</th>
							<th>Nome</th>
							<th>Data Nascimento</th>
							<th>Data Ingresso</th>
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action="" onsubmit="return confirm(\'Deseja realizar essa ação?\')"><tr>';
								if ($a['ConteudoImg'] != null){
							        echo '<td><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="50px" alt="Imagem Indisponível"></td>';
							    }else{
							    	echo '<td><img src="../img/aaa.svg" height="50px" alt="Imagem Indisponível"></td>';
							    }
				   				echo'<td>'.$a['IdTreinador'].'</td>
					            <td>'.$a['NomeTre'].'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <td><button type="submit" name="escolher" value="'.$a['IdTreinador'].'"><i class="fa-solid fa-check"></i></button></td>
					            <input type="hidden" name="idu" value="'.$idu.'">
								</tr></form>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						require "../config/conecta.php";
						$sql="SELECT * FROM treinador LEFT JOIN imagem ON treinador.IdImagemTre = imagem.IdImagem WHERE treinador.IdUtilizador IS NULL";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Imagem</th>
							<th>Id</th>
							<th>Nome</th>
							<th>Data Nascimento</th>
							<th>Data Ingresso</th>
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action="" onsubmit="return confirm(\'Deseja realizar essa ação?\')"><tr>';
								if ($a['ConteudoImg'] != null){
							        echo '<td><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="50px" alt="Imagem Indisponível"></td>';
							    }else{
							    	echo '<td><img src="../img/aaa.svg" height="50px" alt="Imagem Indisponível"></td>';
							    }
				   				echo'<td>'.$a['IdTreinador'].'</td>
					            <td>'.$a['NomeTre'].'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <td><button type="submit" name="escolher" value="'.$a['IdTreinador'].'"><i class="fa-solid fa-check"></i></button></td>
					            <input type="hidden" name="idu" value="'.$idu.'">
								</tr></form>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados treinadores.</p>';
						}
						$con->close();
					}
				?>
			</div>
		</div>
	</body>
</html>