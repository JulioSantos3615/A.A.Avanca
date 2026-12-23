<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessojog'])){
		header("Location: login.php");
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
			<div><a href="jogador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="inicio.php">VOLTAR</a></div>
		</div>
		<?php
			if(!isset($_SESSION['id'])){
				header("Location: login.php");
			}else{
				$idjog=$_SESSION['id'];
			}
			require "../config/conecta.php";
			$sql="SELECT j.*, e.*, i.*, p.*
			FROM imagem AS i 
			RIGHT JOIN jogador AS j ON j.IdImagemJog = i.IdImagem
			LEFT JOIN jogadorequipa AS je ON j.IdJogador = je.IdJogador
			LEFT JOIN equipa AS e ON je.IdEquipa = e.IdEquipa
			LEFT JOIN posicao AS p ON je.CodigoPos = p.CodigoPos
			WHERE j.idUtilizador = $idjog";
			$r=$con->query($sql);
			if($r->num_rows>0){
				$a=$r->fetch_assoc();
				echo '<form method="POST" action="mensalidades.php">';
				if ($a['ConteudoImg'] != null){
			        echo '<div class="detjogador"><div><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="260px" alt="Imagem Indisponível"></div>';
			    }else{
			    	echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
			    }
				echo '<div><p>Data de Nascimento: '.date('d/m/Y',  strtotime($a['DataNasc'])).'</p><p>Início da Formação: '.date('d/m/Y',  strtotime($a['DataIngresso'])).'</p><p>Nome do Jogador: '.$a['NomeJog'].'</p><p>Nome Camisola: '.$a['NomeC'].'</p><p>Número Camisola: '.$a['NumeroC'].'</p>';
				if($a['NomePos']!=null){
					echo '<p>Posição: '.$a['NomePos'].'</p>';
				}
				echo '<p><button type="submit" value="'.$a['IdJogador'].'" name="mensalidades">Ver Mensalidades</button></p>';
				echo '</div></div>';
				echo '</form>';
				mysqli_data_seek($r, 0);
				echo '<form method="POST" action="detalhesequipa.php">';
				while($b=$r->fetch_assoc()){
					if($b['NomeEq']!=null){
						echo '<div class="detequipa"><div><p>'.$b['NomeEq'].'</p><p>'.$b['Escalao'].'</p><p>'.$b['Descricao'].'</p></div><button name="idequipa" type="submit" value="'.$b['IdEquipa'].'"><i class="fa-solid fa-arrow-up-right-from-square"></i></button></div>';
					}
				}
				echo '</form>';
			}else{
				echo 'No results';
				session_destroy();
				header('Location: login.php');
			}
			$con->close();
		?>
	</body>
</html>
<!-- Não faz parte --><!--
<form method="post" enctype="multipart/form-data">
	<input type="file" name="image">
	<input type="submit" name="enviar">
</form>

<?php 
	if(isset($_POST['enviar'])){
		if(!empty($_FILES['image']['name'])){
			require "../config/conecta.php";
			$id = uniqid();
			$conteudo = addslashes(file_get_contents($_FILES['image']['tmp_name']));
			$tipo = getimagesize($_FILES['image']['tmp_name']);
			if($tipo!=false){
				$tipoPermitido = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp', 'image/svg+xml'];
				$extensao = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
				if($tipo==null and $extensao=="svg"){
					$tipo['mime'] = 'image/svg+xml';
				}

				$tamanhoImagem = strlen($conteudo);
				$tamanhoMaximo = 1048000;//bytes ~ 1MB

				if($tamanhoImagem > $tamanhoMaximo){
				    echo "A imagem excede o tamanho máximo permitido.";
				}else{
					if(in_array($tipo['mime'], $tipoPermitido) and $extensao != ""){
						$sql = "INSERT INTO imagem (IdImagem, TipoImg, ConteudoImg) VALUES ('$id', '{$tipo['mime']}', '$conteudo')";
						$sql2 = "UPDATE jogador SET IdImagemJog = '$id'";
						$con->query($sql);
						$con->query($sql2);
						$con->close();
					}else{
						echo 'O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.';
		    			//echo 'Apenas são aceites imagens nos formatos JPEG, PNG, GIF, BMP, WebP e SVG.';
					}
				}
			}else{
				echo 'O arquivo não é uma imagem válida: JPEG, PNG, GIF, BMP, WebP e SVG.';
			}
		}else{
			echo 'Não foi inserida nenhuma imagem!';
		}
	}
?>
<br><br>
<form method="post">
	<input type="submit" name="mostrar" value="Mostrar">
</form>

<?php
	if(isset($_POST['mostrar'])){
		require "../config/conecta.php";
		$sql = "SELECT * FROM imagem";
		$res=$con->query($sql);
		if($res->num_rows>0){
			while($val=$res->fetch_assoc()){
				//header("Content-type: ".$val['Tipo']);
				//echo '<img src="data:'.$val['TipoImg'].';base64,'. base64_encode($val['ConteudoImg']) . '" height="200px">';
			}
		}else{
			echo 'no results';
		}
	}
?>



					INSERT INTO imagem (IdImagem, TipoImg, ConteudoImg) VALUES ('$id', '{$tipo['mime']}', '$conteudo');
					INSERT INTO jogador (IdImagemJog) VALUES ('$id');