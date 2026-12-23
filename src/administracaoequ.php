<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}

	if(isset($_POST['editar'])){
		require "../config/conecta.php";
		$sql="UPDATE equipa SET";
		$fl=0;
		$ref=mysqli_real_escape_string($con, $_POST['editar']);
		if(isset($_POST['nome'])){
			$nm=mysqli_real_escape_string($con, $_POST['nome']);
			$sql=$sql." NomeEq = '$nm'";
			$fl++;
		}
		if(isset($_POST['escalao'])){
			$es=mysqli_real_escape_string($con, $_POST['escalao']);
			if($fl==0){
				$sql=$sql." Escalao = '$es'";
			}else{
				$sql=$sql.", Escalao = '$es'";
			}
			$fl++;
		}
		if(isset($_POST['descricao'])){
			$de=mysqli_real_escape_string($con, $_POST['descricao']);
			if($fl==0){
				$sql=$sql." Descricao = '$de'";
			}else{
				$sql=$sql.", Descricao = '$de'";
			}
			$fl++;
		}
		$sql=$sql." WHERE IdEquipa = $ref";
		if($fl!=0)
		$con->query($sql);
		$con->close();
	}

	if(isset($_POST['eliminar'])){
		require "../config/conecta.php";
		$ref=mysqli_real_escape_string($con, $_POST['eliminar']);
		$sql1="DELETE FROM jogadorequipa WHERE IdEquipa = $ref";
		$sql2="DELETE FROM treinadorequipa WHERE IdEquipa = $ref";
		$sql3="DELETE FROM equipa WHERE IdEquipa = $ref";
		$con->query($sql1);
		$con->query($sql2);
		$con->query($sql3);
		$con->close();
	}

	if(isset($_POST['criarequipa'])){
		require "../config/conecta.php";
		$nom=mysqli_real_escape_string($con, $_POST['nome']);
		$esc=mysqli_real_escape_string($con, $_POST['escalao']);
		$des=mysqli_real_escape_string($con, $_POST['descricao']);
		$sql="INSERT INTO equipa (NomeEq, Escalao, Descricao)VALUES('$nom', '$esc', '$des')";
		$con->query($sql);
		$con->close();
	}
?>
<html>
	<head>
		<title></title>
		<link rel="icon" href="../img/aaa.svg" type="image/svg+xml">
		<meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="../css/css.css">
		<script src="https://kit.fontawesome.com/390ddb5dac.js" crossorigin="anonymous"></script>
		<script src="../js/js.js"></script>
		<script type="text/javascript">
		    function editarDado(elemento) {
				elemento.disabled = false;
				elemento.focus();
			}

			function ativardel(elemento) {
				elemento.disabled = false;
				alert("Botão Eliminar Ativo");
				elemento.style.color="var(--amarelo)";
			}
		</script>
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
						<a href="administracao.php">INICIO</a>
					</div>
					<div>
						<a href="administracaojog.php">JOGAD</a>
					</div>
					<div>
						<a href="administracaotre.php">TREIN</a>
					</div>
					<div>
						<a href="administracaoequ.php" class="logo"><img src="../img/aaa.svg" height="50"></a>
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
						$sql="SELECT * FROM equipa WHERE (IdEquipa LIKE '%$valor%' OR NomeEq LIKE '%$valor%' OR Escalao LIKE '%$valor%' OR Descricao LIKE '%$valor%') ORDER BY equipa.IdEquipa";
						$r=$con->query($sql);
						if($r->num_rows>0){
							if($val!=""){
								echo '<p>Resultados encontrados para: "'.$val.'".</p>';
							}
							echo '<div class="adm">';
							echo '<table id="responsive"><tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Escalão</th>
							<th>Descrição</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							<th colspan="3">Opções</th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action=""><tr>
								<td>'.$a['IdEquipa'].'</td>
					            <td><input type="text" name="nome" value="'.$a['NomeEq'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="escalao" value="'.$a['Escalao'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="descricao" value="'.$a['Descricao'].'" ondblclick="editarDado(this)" disabled></td>
								<td><button type="submit" name="editar" value="'.$a['IdEquipa'].'"><i class="fa-solid fa-user-pen"></i></button></td>
								<td><button type="submit" name="eliminar" value="'.$a['IdEquipa'].'" ondblclick="ativardel(this)" disabled><i class="fa-solid fa-trash"></i></button></td>
								</form><form method="POST" action="jogadoresequipa.php">';
								echo '<td><button name="jogadorequipa" value="'.$a['IdEquipa'].'">Jogadores</button></td></form><form method="POST" action="treinadoresequipa.php">';
								echo '<td><button name="treinadorequipa" value="'.$a['IdEquipa'].'">Treinadores</button></td>';
								echo '</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						$sql="SELECT * FROM equipa ORDER BY equipa.IdEquipa";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table id="responsive"><tr>
							<th>Id</th>
							<th>Nome</th>
							<th>Escalão</th>
							<th>Descrição</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							<th colspan="3">Opções</th>
							</tr>';
							if(isset($_POST['adicionar'])){
								echo '<form method="POST" action=""><tr>
								<td><infoadd>&</infoadd></td>
					            <td><input type="text" name="nome" value=""></td>
					            <td><input type="text" name="escalao" value=""></td>
					            <td><input type="text	" name="descricao" value=""></td>
					            <td colspan="2"><button type="submit" name="criarequipa">Adicionar</button></td>
					            <td colspan="3"><button type="submit" name="fecharequipa"><infoadd><i class="fa-solid fa-xmark"></i> Fechar</infoadd></button></td>
					            </tr></form>';
							}
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action=""><tr>
								<td>'.$a['IdEquipa'].'</td>
					            <td><input type="text" name="nome" value="'.$a['NomeEq'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="escalao" value="'.$a['Escalao'].'" ondblclick="editarDado(this)" disabled></td>
					            <td><input type="text" name="descricao" value="'.$a['Descricao'].'" ondblclick="editarDado(this)" disabled></td>
								<td><button type="submit" name="editar" value="'.$a['IdEquipa'].'"><i class="fa-solid fa-user-pen"></i></button></td>
								<td><button type="submit" name="eliminar" value="'.$a['IdEquipa'].'" ondblclick="ativardel(this)" disabled><i class="fa-solid fa-trash"></i></button></td>
								</form><form method="POST" action="jogadoresequipa.php">';
								echo '<td><button name="jogadorequipa" value="'.$a['IdEquipa'].'">Jogadores</button></td></form><form method="POST" action="treinadoresequipa.php">';
								echo '<td><button name="treinadorequipa" value="'.$a['IdEquipa'].'">Treinadores</button></td>';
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