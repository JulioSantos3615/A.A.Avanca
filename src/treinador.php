<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessotre'])){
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
			<div><a href="treinador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="inicio.php">VOLTAR</a></div>
		</div>
		<?php
			if(!isset($_SESSION['id'])){
				header("Location: login.php");
			}else{
				$idtre=$_SESSION['id'];
			}
			require "../config/conecta.php";
			$sql="SELECT t.*, e.*, i.*, te.Cargo
			FROM imagem AS i 
			RIGHT JOIN treinador AS t ON t.IdImagemTre = i.IdImagem
			LEFT JOIN treinadorequipa AS te ON t.IdTreinador = te.IdTreinador
			LEFT JOIN equipa AS e ON te.IdEquipa = e.IdEquipa
			WHERE t.idUtilizador = $idtre";
			$r=$con->query($sql);
			if($r->num_rows>0){
				$a=$r->fetch_assoc();
				echo '<form method="POST" action="salarios.php">';
				if ($a['ConteudoImg'] != null){
			        echo '<div class="detjogador"><div><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="260px" alt="Imagem Indisponível"></div>';
			    }else{
			    	echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
			    }
				echo '<div><p>Data de Nascimento: '.date('d/m/Y',  strtotime($a['DataNasc'])).'</p><p>Início da Formação: '.date('d/m/Y',  strtotime($a['DataIngresso'])).'</p><p>Nome do Treinador: '.$a['NomeTre'].'</p>';
				if($a['Cargo']!=null){
					echo '<p>Cargo: '.$a['Cargo'].'</p>';
				}
				echo '<p><button type="submit" value="'.$a['IdTreinador'].'" name="salarios">Ver Salários</button></p>';
				echo '</div></div>';
				echo '</form>';
				mysqli_data_seek($r, 0);
				echo '<form method="POST" action="detalhesequipatreinador.php">';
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