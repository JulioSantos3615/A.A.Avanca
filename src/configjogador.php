<?php	
	if(!isset($_SESSION)){
		session_start();
	}

	if(isset($_POST['edit'])){
		if(!empty($_FILES['image']['name'])){
			require "../config/conecta.php";
			$id = uniqid();
			$conteudo = addslashes(file_get_contents($_FILES['image']['tmp_name']));
			$tipo = getimagesize($_FILES['image']['tmp_name']);
			$idj = mysqli_real_escape_string($con, $_POST['idjog']);
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nomejog = mysqli_real_escape_string($con, $_POST['nomejog']);
			$nomec = mysqli_real_escape_string($con, $_POST['nomecamisola']);
			$numc = mysqli_real_escape_string($con, $_POST['numcamisola']);
			$datanascf = DateTime::createFromFormat('d/m/Y', $datanasc);
			$datanascf = $datanascf->format('Y/m/d');
			$dataformf = DateTime::createFromFormat('d/m/Y', $dataform);
			$dataformf = $dataformf->format('Y/m/d');
			if($tipo!=false){
				$tipoPermitido = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml'];
				$extensao = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
				if($tipo==null and $extensao=="svg"){
					$tipo['mime'] = 'image/svg+xml';
				}

				$tamanhoImagem = strlen($conteudo);
				$tamanhoMaximo = 1048000;//bytes ~ 1MB

				if($tamanhoImagem > $tamanhoMaximo){
				    echo '<script>alert("A imagem excede o tamanho máximo permitido.");</script>';
				}else{
					if(in_array($tipo['mime'], $tipoPermitido) and $extensao != ""){
						$sql = "INSERT INTO imagem (IdImagem, TipoImg, ConteudoImg) VALUES ('$id', '{$tipo['mime']}', '$conteudo')";
						$sql2 = "UPDATE jogador SET DataNasc = '$datanascf', DataIngresso = '$dataformf', NomeC = '$nomec', NomeJog = '$nomejog', NumeroC = '$numc', IdImagemJog = '$id' WHERE IdJogador = $idj";
						$con->query($sql);
						$con->query($sql2);
						$con->close();
					}else{
						echo '<script>alert("O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.");</script>';
		    			//echo 'Apenas são aceites imagens nos formatos JPEG, PNG, GIF, BMP, WebP e SVG.';
					}
				}
			}else{
				echo '<script>alert("O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.");</script>';
			}
		}else{
			require "../config/conecta.php";
			$idjog = mysqli_real_escape_string($con, $_POST['idjog']);
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nomejog = mysqli_real_escape_string($con, $_POST['nomejog']);
			$nomec = mysqli_real_escape_string($con, $_POST['nomecamisola']);
			$numc = mysqli_real_escape_string($con, $_POST['numcamisola']);
			$datanascf = DateTime::createFromFormat('d/m/Y', $datanasc);
			$datanascf = $datanascf->format('Y/m/d');
			$dataformf = DateTime::createFromFormat('d/m/Y', $dataform);
			$dataformf = $dataformf->format('Y/m/d');
			$sql = "UPDATE jogador SET DataNasc = '$datanascf', DataIngresso = '$dataformf', NomeC = '$nomec', NomeJog = '$nomejog', NumeroC = $numc WHERE IdJogador = $idjog";
			$con->query($sql);
			$con->close();
		}
	}

	if(isset($_POST['add'])){
		if(!empty($_FILES['image']['name'])){
			require "../config/conecta.php";
			$id = uniqid();
			$conteudo = addslashes(file_get_contents($_FILES['image']['tmp_name']));
			$tipo = getimagesize($_FILES['image']['tmp_name']);
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nomejog = mysqli_real_escape_string($con, $_POST['nomejog']);
			$nomec = mysqli_real_escape_string($con, $_POST['nomecamisola']);
			$numc = mysqli_real_escape_string($con, $_POST['numcamisola']);
			$datanasc = new DateTime($datanasc);
			$datanascf = $datanasc->format('Y/m/d');
			$dataform = new DateTime($dataform);
			$dataformf = $dataform->format('Y/m/d');
			$idu = $_SESSION['verjogador'];
			if($tipo!=false){
				$tipoPermitido = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml'];
				$extensao = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
				if($tipo==null and $extensao=="svg"){
					$tipo['mime'] = 'image/svg+xml';
				}
				$tamanhoImagem = strlen($conteudo);
				$tamanhoMaximo = 1048000;//bytes ~ 1MB

				if($tamanhoImagem > $tamanhoMaximo){
				    echo '<script>alert("A imagem excede o tamanho máximo permitido.");</script>';
				}else{
					if(in_array($tipo['mime'], $tipoPermitido) and $extensao != ""){
						$sql = "INSERT INTO imagem (IdImagem, TipoImg, ConteudoImg) VALUES ('$id', '{$tipo['mime']}', '$conteudo')";
						$sql2 = "INSERT INTO jogador (DataNasc, DataIngresso, NomeC, NomeJog, NumeroC, IdImagemJog, IdUtilizador)VALUES('$datanascf', '$dataformf', '$nomec', '$nomejog', '$numc', '$id', $idu)";
						$con->query($sql);
						$con->query($sql2);
						$con->close();
					}else{
						echo '<script>alert("O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.");</script>';
		    			//echo 'Apenas são aceites imagens nos formatos JPEG, PNG, GIF, BMP, WebP e SVG.';
					}
				}
			}else{
				echo '<script>alert("O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.");</script>';
			}
		}else{
			require "../config/conecta.php";
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nomejog = mysqli_real_escape_string($con, $_POST['nomejog']);
			$nomec = mysqli_real_escape_string($con, $_POST['nomecamisola']);
			$numc = mysqli_real_escape_string($con, $_POST['numcamisola']);
			$datanasc = new DateTime($datanasc);
			$datanascf = $datanasc->format('Y/m/d');
			$dataform = new DateTime($dataform);
			$dataformf = $dataform->format('Y/m/d');
			$idu = $_SESSION['verjogador'];
			$sql = "INSERT INTO jogador (DataNasc, DataIngresso, NomeC, NomeJog, NumeroC, IdUtilizador)VALUES('$datanascf', '$dataformf', '$nomec', '$nomejog', '$numc', $idu)";
			$con->query($sql);
			$con->close();
		}
	}

	if(isset($_POST['delete'])){
		require "../config/conecta.php";
		$idimg=mysqli_real_escape_string($con, $_POST['idimg']);
		$idjog=mysqli_real_escape_string($con, $_POST['idjog']);
		$sql="SELECT IdImagem FROM imagem as i
		INNER JOIN treinador as t ON i.IdImagem = t.IdImagemTre
		WHERE i.IdImagem = '$idimg'";
		$res=$con->query($sql);
		if($res->num_rows==0){
			$sql1="DELETE FROM jogadorequipa WHERE IdJogador = $idjog";
			$sql2="DELETE FROM jogador WHERE IdJogador = $idjog";
			$sql3="DELETE FROM imagem WHERE IdImagem = '$idimg'";
			$con->query($sql1);
			$con->query($sql2);
			$con->query($sql3);
		}else{
			$sql1="DELETE FROM jogadorequipa WHERE IdJogador = $idjog";
			$sql2="DELETE FROM jogador WHERE IdJogador = $idjog";
			$con->query($sql1);
			$con->query($sql2);
		}
		$con->close();
	}

	if(isset($_POST['remove'])){
		require "../config/conecta.php";
		$idjog=mysqli_real_escape_string($con, $_POST['idjog']);
		$idu=mysqli_real_escape_string($con, $_POST['remove']);
		$sql1="UPDATE jogador SET IdUtilizador = NULL WHERE IdJogador = $idjog AND IdUtilizador = $idu";
		$con->query($sql1);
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
	</head>
	<body>
		<div class="menulog_reg">
			<div><a href="configjogador.php"><img src="../img/aaa.svg" class="logomenu2" height="40"> A. A. AVANCA</a></div>
		<?php
			if(isset($_POST['tipojog'])){
				$_SESSION['tipojog']=true;
			}else{
				$_SESSION['tipojog']=false;
			}
			if($_SESSION['tipojog']==true){
				echo '<div class="login2"><a href="administracaojog.php">VOLTAR</a></div>';
			}else{
				echo '<div class="login2"><a href="administracao.php">VOLTAR</a></div>';
			}
		echo '</div>';
		
			if(isset($_POST['jogador'])){
				$_SESSION['verjogador']=$_POST['jogador'];
			}
			if(isset($_POST['addjogador'])){
				$_SESSION['verjogador']=$_POST['addjogador'];
			}
			if(isset($_SESSION['verjogador'])){
				$id=$_SESSION['verjogador'];
				require "../config/conecta.php";
				$sql="SELECT j.*, i.*
				FROM imagem AS i 
				RIGHT JOIN jogador AS j ON j.IdImagemJog = i.IdImagem
				LEFT JOIN jogadorequipa AS je ON je.IdJogador = j.IdJogador";
				if(isset($_POST['tipojog'])){
					$sql=$sql." WHERE j.idJogador = $id";
				}else{
					$sql=$sql." WHERE j.idUtilizador = $id";
				}
				$r=$con->query($sql);
				if($r->num_rows>0){
					$a=$r->fetch_assoc();
					echo '<form method="POST" action="" enctype="multipart/form-data" onsubmit="return confirm(\'Deseja realizar essa ação?\')">';
					if ($a['ConteudoImg'] != null){
				        echo '<div class="detjogador"><div><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="260px" alt="Imagem Indisponível"></div>';
				    }else{
				    	echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
				    }
				    if($_SESSION['tipojog']==true){
				    	echo '<input type="hidden" name="tipojog">';
				    }
					echo '<div><p>Imagem: <input type="file" name="image"></p><p>Data de Nascimento: <input type="text" name="datanasc" value="'.date('d/m/Y',  strtotime($a['DataNasc'])).'"></p><p>Início da Formação: <input type="text" name="dataform" value="'.date('d/m/Y',  strtotime($a['DataIngresso'])).'"></p><p>Nome do Jogador: <input type="text" name="nomejog" value="'.$a['NomeJog'].'"></p><p>Nome Camisola: <input type="text" name="nomecamisola" value="'.$a['NomeC'].'"></p><p>Número Camisola: <input type="number" name="numcamisola" value="'.$a['NumeroC'].'"></p>
					<input type="hidden" name="idjog" value="'.$a['IdJogador'].'">
					<input type="hidden" name="idimg" value="'.$a['IdImagem'].'">';
					if($_SESSION['tipojog']==true){
				    	echo '<p><button type="submit" name="edit">Editar</button>&nbsp;<button type="submit" name="delete">Excluir</button></p>';
				    }else{
				    	echo '<p><button type="submit" name="edit">Editar</button>&nbsp;<button type="submit" name="remove" value="'.$id.'">Remover</button></p>';
					}
					echo '</form>';
				}else{
					echo '<form method="POST" action="" enctype="multipart/form-data" onsubmit="return confirm(\'Deseja realizar essa ação?\')">';
					echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
					echo '<div><p>Imagem: <input type="file" name="image"></p><p>Data de Nascimento: <input type="date" name="datanasc" value=""></p><p>Início da Formação: <input type="date" name="dataform" value=""></p><p>Nome do Jogador: <input type="text" name="nomejog" value=""></p><p>Nome Camisola: <input type="text" name="nomecamisola" value=""></p><p>Número Camisola: <input type="number" name="numcamisola" value=""></p>
					<p><button type="submit" name="add">Criar</button></p>';
					echo '</form>';
					echo '<form method="POST" action="escolherjogador.php">';
					echo '<p><button class="Especial" type="submit" name="idutilizadoraddjog" value="'.$id.'">Adicionar Jogador Existente</button></p>';
					echo '</form>';
				}
				$id=$_SESSION['verjogador'];
				if($_SESSION['tipojog']==true){
					$sql3="SELECT IdUtilizador FROM jogador WHERE IdJogador = $id";
					$res3=$con->query($sql3);
					if($res3->num_rows>0){
						$v=$res3->fetch_assoc();
						if($v['IdUtilizador']==0){
							echo '<form method="POST" action="escolherutilizadorjog.php">';
							echo '<input type="hidden" name="tipojog" value="jogador">';
							echo '<input type="hidden" name="tipoacesso" value="jogador">';
							echo '<p><button class="Especial" type="submit" name="idjogaddutilizador" value="'.$id.'">Adicionar a Utilizador</button></p>';
							echo '</form>';
						}
					}
				}
				$con->close();
			}
		?>
		</div></div>
	</body>
</html>