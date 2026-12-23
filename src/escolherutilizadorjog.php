<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}
	if(isset($_POST['tipojog'])){
		$idjt=$_POST['idjogaddutilizador'];
	}

	if(isset($_POST['escolher'])){
		require '../config/conecta.php';
		$id=mysqli_real_escape_string($con, $_POST['escolher']);
		$idjt=mysqli_real_escape_string($con, $_POST['idjt']);
		$sql="UPDATE jogador SET IdUtilizador = $id WHERE IdJogador = $idjt";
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
				<div><a href="escolherutilizadorjog.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
				<div class="login2"><a href="administracaojog.php">VOLTAR</a></div>
			</div>
			<div class="administracao">
				<form method="POST" action="">
					<label class="lblpesquisa">
						<input type="text" name="pesquisa" placeholder="Pesquisar">
						<input type="hidden" name="idjt" value="<?php echo $idjt; ?>">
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
						$idjt=$_POST['idjt'];
						$sql="SELECT * FROM utilizador LEFT JOIN jogador ON utilizador.Id = jogador.IdUtilizador WHERE (Nome LIKE '%$valor%' OR Id LIKE '%$valor%' OR Email LIKE '%$valor%') AND jogador.IdUtilizador IS NULL ORDER BY utilizador.Id";
						$r=$con->query($sql);
						if($r->num_rows>0){
							if($val!=""){
								echo '<p>Resultados encontrados para: "'.$val.'".</p>';
							}
							echo '<div class="adm">';
							echo '<table>
							<tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Email</th>
							<th>Data Nascimento</th>
							<th>Registo</th>
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action="" onsubmit="return confirm(\'Deseja realizar essa ação?\')"><tr>
								<td>'.$a['Id'].'</td>
					            <td>'.$a['Nome'].'</td>
					            <td>'.$a['Email'].'</td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['Registo'])).'</td>
					            <input type="hidden" value="'.$idjt.'" name="idjt">
								<td><button type="submit" name="escolher" value="'.$a['Id'].'"><i class="fa-solid fa-check"></i></button></td>
								</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						require "../config/conecta.php";
						$sql="SELECT * FROM utilizador LEFT JOIN jogador ON utilizador.Id = jogador.IdUtilizador WHERE jogador.IdUtilizador IS NULL ORDER BY utilizador.Id";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table>
							<tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Email</th>
							<th>Data Nascimento</th>
							<th>Registo</th>
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action="" onsubmit="return confirm(\'Deseja realizar essa ação?\')"><tr>
								<td>'.$a['Id'].'</td>
					            <td>'.$a['Nome'].'</td>
					            <td>'.$a['Email'].'</td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['Registo'])).'</td>
					            <input type="hidden" value="'.$idjt.'" name="idjt">
								<td><button type="submit" name="escolher" value="'.$a['Id'].'"><i class="fa-solid fa-check"></i></button></td>
								</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados utilizadores.</p>';
						}
						$con->close();
					}
				?>
				</div>
			</div>
		</div>
	</body>
</html>