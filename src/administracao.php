<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}

	if(isset($_POST['editar'])){
		require "../config/conecta.php";
		$sql="UPDATE utilizador SET";
		$fl=0;
		$ref=mysqli_real_escape_string($con, $_POST['editar']);
		if(isset($_POST['nome'])){
			$nm=mysqli_real_escape_string($con, $_POST['nome']);
			$sql=$sql." Nome = '$nm'";
			$fl++;
		}
		if(isset($_POST['email'])){
			$ml=mysqli_real_escape_string($con, $_POST['email']);
			if($fl==0){
				$sql=$sql." Email = '$ml'";
			}else{
				$sql=$sql.", Email = '$ml'";
			}
			$fl++;
		}
		if(isset($_POST['pass'])){
			$pas=mysqli_real_escape_string($con, $_POST['pass']);
			if($fl==0){
				$sql=$sql." Senha = '$pas'";
			}else{
				$sql=$sql.", Senha = '$pas'";
			}
			$fl++;
		}
		$sql=$sql." WHERE Id = $ref";
		if($fl!=0)
		$con->query($sql);
		$con->close();
	}

	if(isset($_POST['eliminar'])){
		require "../config/conecta.php";
		$ref=mysqli_real_escape_string($con, $_POST['eliminar']);
		$sql1="UPDATE treinador SET IdUtilizador = NULL WHERE IdUtilizador = $ref";
		$sql2="UPDATE jogador SET IdUtilizador = NULL WHERE IdUtilizador = $ref";
		$sql3="DELETE FROM utilizador WHERE Id = $ref";
		$con->query($sql1);
		$con->query($sql2);
		$con->query($sql3);
		$con->close();
	}

	if(isset($_POST['criarutilizador'])){
		require "../config/conecta.php";
		$nom=mysqli_real_escape_string($con, $_POST['nome']);
		$ema=mysqli_real_escape_string($con, $_POST['email']);
		$pas=mysqli_real_escape_string($con, $_POST['pass']);
		if(!empty($nom) && !empty($ema) && !empty($pas)){
			$sql="INSERT INTO utilizador (Nome, Email, Senha)VALUES('$nom', '$ema', '$pas')";
			$con->query($sql);
		}else{
			echo '<script>alert("Campos Vazios!");</script>';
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
			<a name="#"></a>
			<div class="menu2">
				<div><a href="administracao.php"><img src="../img/aaa.svg" height="50"></a></div>
				<div class="m"><button name="m" onclick="botao()" class="m"><i class="fa-solid fa-bars"></i></button></div>
			</div>
			<div class="menu">
				<div class="grupo">
					<div>
						<a href="administracao.php" class="logo"><img src="../img/aaa.svg" height="50"></a>
					</div>
					<div>
						<a href="administracaojog.php">JOGAD</a>
					</div>
					<div>
						<a href="administracaotre.php">TREIN</a>
					</div>
					<div>
						<a href="administracaoequ.php">EQUIPA</a>
					</div>
					<div>
						<a href="administracaomensalidades.php">MENSAL</a>
					</div>
					<div>
						<a href="administracaosalarios.php">SALAR</a>
					</div>
				</div>
				<div class="login">
					<a href="inicio.php">VOLTAR</a>
				</div>
				<button name="out" onclick="botao()" class="out"><i class="fa-solid fa-xmark"></i></button>
			</div>
			<div class="administracao">
				<form method="POST" action="">
					<label class="lblpesquisa">
						<input type="text" name="pesquisa" placeholder="Pesquisar">
						<button type="submit" name="pesquisar">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
					</label>
				</form>
				<?php
					require "../config/conecta.php";
					if(isset($_POST['pesquisar'])){
						$val=$_POST['pesquisa'];
						$chars = str_split($val);
						$valor = implode('%', $chars);
						$sql="SELECT * FROM utilizador LEFT JOIN jogador ON utilizador.Id = jogador.IdUtilizador LEFT JOIN treinador ON utilizador.Id = treinador.IdUtilizador LEFT JOIN admin ON utilizador.Id = admin.IdUtilizador WHERE (Nome LIKE '%$valor%' OR Id LIKE '%$valor%' OR Email LIKE '%$valor%') AND admin.IdUtilizador is NULL ORDER BY utilizador.Id";
						$r=$con->query($sql);
						if($r->num_rows>0){
							if($val!=""){
								echo '<p>Resultados encontrados para: "'.$val.'".</p>';
							}
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Email</th>
							<th>Password</th>
							<th>Registo</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							<th colspan="3">Opções</th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action=""><tr>
								<td>'.$a['Id'].'</td>
					            <td><input type="text" name="nome" value="'.$a['Nome'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="email" value="'.$a['Email'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="password" name="pass" value="********" ondblclick="editarDado(this)" disabled></td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['Registo'])).'</td>
								<td><button type="submit" name="editar" value="'.$a['Id'].'"><i class="fa-solid fa-user-pen"></i></button></td>
								<td><button type="submit" name="eliminar" value="'.$a['Id'].'" ondblclick="ativardel(this)" disabled><i class="fa-solid fa-trash"></i></button></td>
								</form><form method="POST" action="configjogador.php">';
								if($a['NomeJog']!=null){
									echo '<td><button name="jogador" value="'.$a['Id'].'">Jogador</button></td>';
								}else{
									echo '<td><button name="addjogador" value="'.$a['Id'].'"><i class="fa-solid fa-plus"></i> Jogador</button></td>';
								}
								echo '</form><td></td><form method="POST" action="configtreinador.php">';
								if($a['NomeTre']!=null){
									echo '<td><button name="treinador" value="'.$a['Id'].'">Treinador</button></td>';
								}else{
									echo '<td><button name="addtreinador" value="'.$a['Id'].'"><i class="fa-solid fa-plus"></i> Treinador</button></td>';
								}
								echo '</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						$sql="SELECT * FROM utilizador LEFT JOIN jogador ON utilizador.Id = jogador.IdUtilizador LEFT JOIN treinador ON utilizador.Id = treinador.IdUtilizador LEFT JOIN admin ON utilizador.Id = admin.IdUtilizador WHERE admin.IdUtilizador IS NULL ORDER BY utilizador.Id";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Email</th>
							<th>Password</th>
							<th>Registo</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							<th colspan="3">Opções</th>
							</tr>';
							if(isset($_POST['adicionar'])){
								echo '<form method="POST" action=""><tr>
								<td><infoadd>&</infoadd></td>
					            <td><input type="text" name="nome" value=""></td>
					            <td><input type="text" name="email" value=""></td>
					            <td><input type="password" name="pass" value=""></td>
					            <td><infoadd>Data Currente</infoadd></td>
					            <td colspan="2"><button type="submit" name="criarutilizador">Adicionar</button></td>
					            <td colspan="3"><button type="submit" name="fecharutilizador"><infoadd><i class="fa-solid fa-xmark"></i> Fechar</infoadd></button></td>
					            </tr></form>';
							}
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action=""><tr>
								<td>'.$a['Id'].'</td>
					            <td><input type="text" name="nome" value="'.$a['Nome'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="email" value="'.$a['Email'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="password" name="pass" value="********" ondblclick="editarDado(this)" disabled></td>
					            <td>'.date('h:i:s d/m/Y',  strtotime($a['Registo'])).'</td>
								<td><button type="submit" name="editar" value="'.$a['Id'].'"><i class="fa-solid fa-user-pen"></i></button></td>
								<td><button type="submit" name="eliminar" value="'.$a['Id'].'" ondblclick="ativardel(this)" disabled><i class="fa-solid fa-trash"></i></button></td>
								</form><form method="POST" action="configjogador.php">';
								if($a['NomeJog']!=null){
									echo '<td><button name="jogador" value="'.$a['Id'].'">Jogador</button></td>';
								}else{
									echo '<td><button name="addjogador" value="'.$a['Id'].'"><i class="fa-solid fa-plus"></i> Jogador</button></td>';
								}
								echo '</form><td></td><form method="POST" action="configtreinador.php">';
								if($a['NomeTre']!=null){
									echo '<td><button name="treinador" value="'.$a['Id'].'">Treinador</button></td>';
								}else{
									echo '<td><button name="addtreinador" value="'.$a['Id'].'"><i class="fa-solid fa-plus"></i> Treinador</button></td>';
								}
								echo '</form></tr>';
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
	</body>
</html>