<?php	
	if(!isset($_SESSION)){
		session_start();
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
			<div><a href="detalhesjogador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<?php
				if(!isset($_POST['tipo'])){
					if(!isset($_SESSION['detalhesutilizador'])){
						header("Location: ../index.html");
					}
				}else{
					$_SESSION['detalhesutilizador']=$_POST['tipo'];
				}
				echo '<div class="login2"><a href="'.$_SESSION['detalhesutilizador'].'.php">VOLTAR</a></div>';
			?>
		</div>
		<?php
			if(!isset($_POST['idjogador'])){
				if(!isset($_SESSION['detalhesjogador'])){
					header("Location: ../index.html");
				}
			}else{
				$_SESSION['detalhesjogador']=$_POST['idjogador'];
			}
			if(isset($_SESSION['detalhesjogador'])){
				$idjog=$_SESSION['detalhesjogador'];
				require "../config/conecta.php";
				$sql="SELECT j.*, i.*, p.*
				FROM imagem AS i 
				RIGHT JOIN jogador AS j ON j.IdImagemJog = i.IdImagem
				INNER JOIN jogadorequipa AS je ON je.IdJogador = j.IdJogador
				LEFT JOIN posicao AS p ON je.CodigoPos = p.CodigoPos
				WHERE j.IdJogador = $idjog";
				$r=$con->query($sql);
				if($r->num_rows>0){
					$a=$r->fetch_assoc();
					if ($a['ConteudoImg'] != null){
				        echo '<div class="detjogador"><div><img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" height="260px" alt="Imagem Indisponível"></div>';
				    }else{
				    	echo '<div class="detjogador"><div><img src="../img/aaa.svg" height="260px" alt="Imagem Indisponível"></div>';
				    }
					echo '<div><p>Data de Nascimento: '.date('d/m/Y',  strtotime($a['DataNasc'])).'</p><p>Início da Formação: '.date('d/m/Y',  strtotime($a['DataIngresso'])).'</p><p>Nome do Jogador: '.$a['NomeJog'].'</p><p>Nome Camisola: '.$a['NomeC'].'</p><p>Número Camisola: '.$a['NumeroC'].'</p><p>Posição: '.$a['NomePos'].'</p></div></div>';
				}else{
					echo 'No results';
				}
				$con->close();
			}
		?>
	</body>
</html>