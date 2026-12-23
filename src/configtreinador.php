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
			$idt = mysqli_real_escape_string($con, $_POST['idtre']);
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nometre = mysqli_real_escape_string($con, $_POST['nometre']);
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
						$sql2 = "UPDATE treinador SET DataNasc = '$datanascf', DataIngresso = '$dataformf', NomeTre = '$nometre', IdImagemTre = '$id' WHERE IdTreinador = $idt";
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
			$idt = mysqli_real_escape_string($con, $_POST['idtre']);
			$datanasc = mysqli_real_escape_string($con, $_POST['datanasc']);
			$dataform = mysqli_real_escape_string($con, $_POST['dataform']);
			$nometre = mysqli_real_escape_string($con, $_POST['nometre']);
			$datanascf = DateTime::createFromFormat('d/m/Y', $datanasc);
			$datanascf = $datanascf->format('Y/m/d');
			$dataformf = DateTime::createFromFormat('d/m/Y', $dataform);
			$dataformf = $dataformf->format('Y/m/d');
			$sql = "UPDATE treinador SET DataNasc = '$datanascf', DataIngresso = '$dataformf', NomeTre = '$nometre' WHERE IdTreinador = $idt";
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
			$nometre = mysqli_real_escape_string($con, $_POST['nometre']);
			$datanasc = new DateTime($datanasc);
			$datanascf = $datanasc->format('Y/m/d');
			$dataform = new DateTime($dataform);
			$dataformf = $dataform->format('Y/m/d');
			$idu = $_SESSION['vertreinador'];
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
						$sql2 = "INSERT INTO treinador (DataNasc, DataIngresso, NomeTre, IdImagemTre, IdUtilizador)VALUES('$datanascf', '$dataformf', '$nometre', '$id', $idu)";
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
			$nometre = mysqli_real_escape_string($con, $_POST['nometre']);
			$datanasc = new DateTime($datanasc);
			$datanascf = $datanasc->format('Y/m/d');
			$dataform = new DateTime($dataform);
			$dataformf = $dataform->format('Y/m/d');
			$idu = $_SESSION['vertreinador'];
			$sql = "INSERT INTO treinador (DataNasc, DataIngresso, NomeTre, IdUtilizador)VALUES('$datanascf', '$dataformf', '$nometre', $idu)";
			$con->query($sql);
			$con->close();
		}
	}

	if(isset($_POST['delete'])){
		require "../config/conecta.php";
		$idimg=mysqli_real_escape_string($con, $_POST['idimg']);
		$idtre=mysqli_real_escape_string($con, $_POST['idtre']);
		$sql="SELECT IdImagem FROM imagem as i
		INNER JOIN jogador as j ON i.IdImagem = j.IdImagemJog
		WHERE i.IdImagem = '$idimg'";
		$res=$con->query($sql);
		if($res->num_rows==0){
			$sql1="DELETE FROM treinadorequipa WHERE IdTreinador = $idtre";
			$sql2="DELETE FROM treinador WHERE IdTreinador = $idtre";
			$sql3="DELETE FROM imagem WHERE IdImagem = '$idimg'";
			$con->query($sql1);
			$con->query($sql2);
			$con->query($sql3);
		}else{
			$sql1="DELETE FROM treinadorequipa WHERE IdTreinador = $idtre";
			$sql2="DELETE FROM treinador WHERE IdTreinador = $idtre";
			$con->query($sql1);
			$con->query($sql2);
		}
		$con->close();
	}

	if(isset($_POST['remove'])){
		require "../config/conecta.php";
		$idtre=mysqli_real_escape_string($con, $_POST['idtre']);
		$idu=mysqli_real_escape_string($con, $_POST['remove']);
		$sql1="UPDATE treinador SET IdUtilizador = NULL WHERE IdTreinador = $idtre AND IdUtilizador = $idu";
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
			<div><a href="configtreinador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
		<?php
			if(isset($_POST['tipotre'])){
				$_SESSION['tipotre']=true;
			}else{
				$_SESSION['tipotre']=false;
			}
			if($_SESSION['tipotre']==true){
				echo '<div class="login2"><a href="administracaotre.php">VOLTAR</a></div>';
			}else{
				echo '<div class="login2"><a href="administracao.php">VOLTAR</a></div>';
			}
		echo '</div>';

			if(isset($_POST['treinador'])){
				$_SESSION['vertreinador']=$_POST['treinador'];
			}
			if(isset($_POST['addtreinador'])){
				$_SESSION['vertreinador']=$_POST['addtreinador'];
			}
			if(isset($_SESSION['vertreinador'])){
				$id=$_SESSION['vertreinador'];
				require "../config/conecta.php";
				$sql="SELECT t.*, i.*
				FROM imagem AS i 
				RIGHT JOIN treinador AS t ON t.IdImagemTre = i.IdImagem
				LEFT JOIN treinadorequipa AS te ON te.IdTreinador = t.IdTreinador";
				if(isset($_POST['tipotre'])){
					$sql=$sql." WHERE t.idTreinador = $id";
				}else{
					$sql=$sql." WHERE t.idUtilizador = $id";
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
				    if($_SESSION['tipotre']==true){
				    	echo '<input type="hidden" name="tipotre">';
				    }
					echo '<div><p>Imagem: <input type="file" name="image"></p><p>Data de Nascimento: <input type="text" name="datanasc" value="'.date('d/m/Y',  strtotime($a['DataNasc'])).'"></p><p>Início da Formação: <input type="text" name="dataform" value="'.date('d/m/Y',  strtotime($a['DataIngresso'])).'"></p><p>Nome do Jogador: <input type="text" name="nometre" value="'.$a['NomeTre'].'"></p>
					<input type="hidden" name="idtre" value="'.$a['IdTreinador'].'">
					<input type="hidden" name="idimg" value="'.$a['IdImagem'].'">';
					if($_SESSION['tipotre']==true){
				    	echo '<p><button type="submit" name="edit">Editar</button>&nbsp;<button type="submit" name="delete">Excluir</button></p>';
				    }else{
				    	echo '<p><button type="submit" name="edit">Editar</button>&nbsp;<button type="submit" name="remove" value="'.$id.'">Remover</button></p>';
					}
					echo '</form>';
				}else{
					echo '<form method="POST" action="" enctype="multipart/form-data" onsubmit="return confirm(\'Deseja realizar essa ação?\')">';
					echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
					echo '<div><p>Imagem: <input type="file" name="image"></p><p>Data de Nascimento: <input type="date" name="datanasc" value=""></p><p>Início da Formação: <input type="date" name="dataform" value="" placeholder="00/00/0000"></p><p>Nome do Treinador: <input type="text" name="nometre" value=""></p>
					<p><button type="submit" name="add">Criar</button></p>';
					echo '</form>';
					echo '<form method="POST" action="escolhertreinador.php">';
					echo '<p><button class="Especial" type="submit" name="idutilizadoraddtre" value="'.$id.'">Adicionar Treinador Existente</button></p>';
					echo '</form>';
				}
				$id=$_SESSION['vertreinador'];
				if($_SESSION['tipotre']==true){
					$sql3="SELECT IdUtilizador FROM treinador WHERE IdTreinador = $id";
					$res3=$con->query($sql3);
					$v=$res3->fetch_assoc();
					if($v['IdUtilizador']==0){
						echo '<form method="POST" action="escolherutilizadortre.php">';
						echo '<input type="hidden" name="tipoacesso" value="treinador">';
						echo '<p><button class="Especial" type="submit" name="idtreaddutilizador" value="'.$id.'">Adicionar a Utilizador</button></p>';
						echo '</form>';
					}
				}
				$con->close();
			}
		?>
	</body>
</html>