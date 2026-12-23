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
			<div><a href="detalhesequipa.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="jogador.php">VOLTAR</a></div>
		</div>
		<div class="organizarequipa">
		<?php
			if(!isset($_SESSION)){
				session_start();
			}
			if(!isset($_POST['idequipa'])){
				if(!isset($_SESSION['detalhesequipa'])){
					header("Location: ../index.html");
				}
			}else{
				$_SESSION['detalhesequipa']=$_POST['idequipa'];
			}
			if(isset($_SESSION['detalhesequipa'])){
				$ideq=$_SESSION['detalhesequipa'];
				require "../config/conecta.php";
				$sql = "SELECT jogador.*, imagem.*, posicao.*, jogadorequipa.Atividade
				FROM imagem
				RIGHT JOIN jogador ON imagem.IdImagem = jogador.IdImagemJog
				INNER JOIN jogadorequipa ON jogador.IdJogador = jogadorequipa.IdJogador
				INNER JOIN equipa ON jogadorequipa.IdEquipa = equipa.IdEquipa
				INNER JOIN posicao ON jogadorequipa.CodigoPos = posicao.CodigoPos
				WHERE equipa.IdEquipa = $ideq";
				$r=$con->query($sql);
				if($r->num_rows > 0){
					echo '<div class="field" id="fieldImage">';
					while($a=$r->fetch_assoc()){
						if($a['Atividade']=='titular'){
							if($a['ConteudoImg']!=null){
								echo '<form method="POST" action="detalhesjogador.php"><button type="submit" name="idjogador" value="'.$a['IdJogador'].'" class="itemjogador" style="top:'.$a['Y'].'%; left:'.$a['X'].'%; bottom:'.(100-$a['Y']).'%; right:'.(100-$a['X']).'%;">
								<div id="itjog">
									<img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" alt="Imagem Indisponível">
									<p>'.$a['NomeC'].' ('.$a['NumeroC'].')</p>
								</div>
								</button>';
								echo '<input type="hidden" name="tipo" value="detalhesequipa"></form>';
							}else{
								echo '<form method="POST" action="detalhesjogador.php"><button type="submit" name="idjogador" value="'.$a['IdJogador'].'" class="itemjogador" style="top:'.$a['Y'].'%; left:'.$a['X'].'%; bottom:'.(100-$a['Y']).'%; right:'.(100-$a['X']).'%;">
								<div id="itjog">
									<img src="../img/aaa.svg" alt="'.$a['NumeroC'].'">
									<p>'.$a['NomeC'].' ('.$a['NumeroC'].')</p>
								</div>
								</button>';
								echo '<input type="hidden" name="tipo" value="detalhesequipa"></form>';
							}
						}
					}
					echo '</div>';
					mysqli_data_seek($r, 0);
					echo '<div class="banco">';
					echo '<div class="titulobanco">SUPLENTES</div><div class="preencher">
					<table class="thead"><tr><th>Foto</th><th>Nome</th><th>Número</th><th>Posição</th><th></th></tr></table><div></div></div>
					<div class="jogadoresbanco"><table>';
					while($b=$r->fetch_assoc()){
						if($b['Atividade']=='banco'){
							if($b['ConteudoImg']!=null){
								echo '<form method="POST" action="detalhesjogador.php"><tr><td><img src="data:'.$b['TipoImg'].';base64,'. base64_encode($b['ConteudoImg']) . '" alt="Imagem Indisponível"></td><td><p>'.$b['NomeC'].'</p></td><td><p>'.$b['NumeroC'].'</p></td><td><p>'.$b['NomePos'].'</p></td><td><button name="idjogador" type="submit" value="'.$b['IdJogador'].'"><i class="fa-solid fa-arrow-up-right-from-square"></i></button></td></tr>';
								echo '<input type="hidden" name="tipo" value="detalhesequipa"></form>';
							}else{
								echo '<form method="POST" action="detalhesjogador.php"><tr><td><img src="../img/aaa.svg" alt="'.$b['NumeroC'].'"></td><td><p>'.$b['NomeC'].'</p></td><td><p>'.$b['NumeroC'].'</p></td><td><p>'.$b['NomePos'].'</p></td><td><button name="idjogador" type="submit" value="'.$b['IdJogador'].'"><i class="fa-solid fa-arrow-up-right-from-square"></i></button></td></tr>';
								echo '<input type="hidden" name="tipo" value="detalhesequipa"></form>';
							}
						}
					}
					echo '</table></div></div>';
				}else{
					echo 'No results';
				}
				$con->close();
			}
		?>
		</div>
	</body>
</html>