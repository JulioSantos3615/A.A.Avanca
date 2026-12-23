<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
		header("Location: login.php");
	}

	if(isset($_POST['criarjogador'])){
		require "../config/conecta.php";
		$nom=mysqli_real_escape_string($con, $_POST['nome']);
		$nomc=mysqli_real_escape_string($con, $_POST['nomec']);
		$numc=mysqli_real_escape_string($con, $_POST['numc']);
		$datanasc=mysqli_real_escape_string($con, $_POST['datanasc']);
		$dataform=mysqli_real_escape_string($con, $_POST['dataform']);
		$senha=mysqli_real_escape_string($con, $_POST['senha']);
		if(!empty($nom) && !empty($nomc) && !empty($numc) && !empty($datanasc)){
			if($numc>0 && $numc<100){
				$datanasc = new DateTime($datanasc);
				$datanascf = $datanasc->format('Y/m/d');
				if(!empty($dataform)){
					$dataform = new DateTime($dataform);
					$dataformf = $dataform->format('Y/m/d');
					$sql="INSERT INTO jogador (DataNasc, DataIngresso, NomeJog, NomeC, NumeroC, CodAcesso)VALUES('$datanascf', '$dataformf', '$nom', '$nomc', '$numc', '$senha')";
					$con->query($sql);
				}else{
					$sql="INSERT INTO jogador (DataNasc, NomeJog, NomeC, NumeroC, CodAcesso)VALUES('$datanascf', '$nom', '$nomc', '$numc', '$senha')";
					$con->query($sql);
				}
			}else{
				echo '<script>alert("Número Inválido!");</script>';
			}
		}else{
			echo '<script>alert("Campos Vazios!");</script>';
		}
		$con->close();
	}

	if(isset($_POST['editar'])){
		if(isset($_POST['senha'])){
			require "../config/conecta.php";
			$idj=mysqli_real_escape_string($con, $_POST['idedit']);
			$cd=mysqli_real_escape_string($con, $_POST['senha']);
			$sql="UPDATE jogador SET CodAcesso = '$cd' WHERE IdJogador = $idj";
			$con->query($sql);
			$con->close();
		}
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
	</head>
	<body>
		<div class="paginainicio">
			<a name="#"></a>
			<div class="menu2">
				<div><a href="administracaojog.php"><img src="../img/aaa.svg" height="50"></a></div>
				<div class="m"><button name="m" onclick="botao()" class="m"><i class="fa-solid fa-bars"></i></button></div>
			</div>
			<div class="menu">
				<div class="grupo">
					<div>
						<a href="administracao.php">INICIO</a>
					</div>
					<div>
						<a href="administracaojog.php" class="logo"><img src="../img/aaa.svg" height="50"></a>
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
						$sql="SELECT * FROM jogador LEFT JOIN imagem ON jogador.IdImagemJog = imagem.IdImagem WHERE NomeJog LIKE '%$valor%' OR IdJogador LIKE '%$valor%' OR NomeC LIKE '%$valor%' OR NumeroC LIKE '%$valor%'";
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
							<th>Nome Camisola</th>
							<th>Nº Camisola</th>
							<th>Data Nascimento</th>
							<th>Data Ingresso</th>
							<th>Código Acesso</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<form method="POST" action=""><tr>';
								if ($a['ConteudoImg'] != null){
							        echo '<td><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="50px" alt="Imagem Indisponível"></td>';
							    }else{
							    	echo '<td><img src="../img/aaa.svg" height="50px" alt="Imagem Indisponível"></td>';
							    }
				   				echo'<td>'.$a['IdJogador'].'</td>
					            <td>'.$a['NomeJog'].'</td>
					            <td>'.$a['NomeC'].'</td>
					            <td>'.$a['NumeroC'].'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <input type="hidden" value="'.$a['IdJogador'].'" name="idedit">
					            <td><input type="password" name="senha" ondblclick="editarDado(this)" value="12345678" disabled></td>
					            <td><button type="submit" name="editar"><i class="fa-solid fa-user-pen"></i></button></td></form>
					            <form method="POST" action="configjogador.php">
					            <td><button type="submit" name="jogador" value="'.$a['IdJogador'].'"><i class="fa-solid fa-pen-to-square"></i></button></td>
					            <input type="hidden" name="tipojog">
								</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						$sql="SELECT * FROM jogador LEFT JOIN imagem ON jogador.IdImagemJog = imagem.IdImagem";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Imagem</th>
							<th>Id</th>
							<th>Nome</th>
							<th>Nome Camisola</th>
							<th>Nº Camisola</th>
							<th>Data Nascimento</th>
							<th>Data Ingresso</th>
							<th>Código Acesso</th>
							<th colspan="2"><form method="POST" action=""><button type="submit" name="adicionar"><i class="fa-solid fa-user-plus"></i></button></form></th>
							</tr>';
							if(isset($_POST['adicionar'])){
								echo '<form method="POST" action=""><tr>
								<td><img src="../img/aaa.svg" height="50px" alt="Imagem Indisponível"></td>
								<td><infoadd>&</infoadd></td>
					            <td><input type="text" name="nome" value=""></td>
					            <td><input type="text" name="nomec" value=""></td>
					            <td><input type="number" name="numc" value=""></td>
					            <td><input type="date" name="datanasc" value=""></td>
					            <td><input type="date" name="dataform" value=""></td>
					            <td><input type="password" name="senha" value=""></td>
					            <td><button type="submit" name="criarjogador">Adicionar</button></td>
					            <td><button type="submit" name="fecharutilizador"><infoadd><i class="fa-solid fa-xmark"></i> Fechar</infoadd></button></td>
					            </tr></form>';
							}
							while($a=$r->fetch_assoc()){
								echo '<tr><form method="POST" action="">';
								if ($a['ConteudoImg'] != null){
							        echo '<td><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="50px" alt="Imagem Indisponível"></td>';
							    }else{
							    	echo '<td><img src="../img/aaa.svg" height="50px" alt="Imagem Indisponível"></td>';
							    }
				   				echo'<td>'.$a['IdJogador'].'</td>
					            <td>'.$a['NomeJog'].'</td>
					            <td>'.$a['NomeC'].'</td>
					            <td>'.$a['NumeroC'].'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataNasc'])).'</td>
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <input type="hidden" value="'.$a['IdJogador'].'" name="idedit">
					            <td><input type="password" name="senha" ondblclick="editarDado(this)" value="12345678" disabled></td>
					            <td><button type="submit" name="editar"><i class="fa-solid fa-user-pen"></i></button></td></form>
					            <form method="POST" action="configjogador.php">
					            <td><button type="submit" name="jogador" value="'.$a['IdJogador'].'"><i class="fa-solid fa-pen-to-square"></i></button></td>
					            <input type="hidden" name="tipojog">
								</form></tr>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados jogadores.</p>';
						}
						$con->close();
					}
				?>
			</div>
		</div>
	</body>
</html>