<?php
	if(!isset($_SESSION)){
		session_start();
	}

	if(!isset($_SESSION['id']) and !isset($_SESSION['nome'])){
		header("Location: login.php");
		exit();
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
		<a name="#"></a>
		<div class="menu2">
			<div><a href="entrada.php"><img src="../img/aaa.svg" height="50"></a></div>
			<div class="m"><button name="m" onclick="botao()" class="m"><i class="fa-solid fa-bars"></i></button></div>
		</div>
		<div class="menu">
			<div class="grupo">
				<div>
					<a href="entrada.php" class="logo"><img src="../img/aaa.svg" height="50"> A. A. AVANCA</a>
				</div>
				<?php
					require "../config/conecta.php";
					$id=mysqli_real_escape_string($con, $_SESSION['id']);
					$sql="SELECT utilizador.Nome FROM ((utilizador LEFT JOIN jogador ON utilizador.id=jogador.idUtilizador) LEFT JOIN treinador ON utilizador.id=treinador.idUtilizador) LEFT JOIN admin ON utilizador.id=admin.idUtilizador WHERE (jogador.IdUtilizador IS NOT NULL or treinador.IdUtilizador IS NOT NULL or admin.IdUtilizador IS NOT NULL) and utilizador.Id = $id";
					$r=$con->query($sql);
					if($r->num_rows==1){
						echo '<div><a href="inicio.php">ACESSOS</a></div>';
					}
					$con->close();
				?>
			</div>
			<div class="login">
				<a href="logout.php">SAIR</a>
			</div>
			<button name="out" onclick="botao()" class="out"><i class="fa-solid fa-xmark"></i></button>
		</div>
		<div class="entrada">
			<div class="entradap">
				<center><h2>Aqui <sup>pode</sup> ver <sup>os</sup> Planteis<br><sup>do</sup> seu <sup>Clube</sup></h2></center>
				<a href="#next"><i class="fa-solid fa-chevron-down"></i></a>
			</div>
		</div>
		<a name="next"></a>
		<div class="planteisentrada2">
			<?php
				require "../config/conecta.php";
				$sql1="SELECT * FROM equipa";
				$res=$con->query($sql1);
				if($res->num_rows>0){
			?>
			<h3>Selecione o Escalão</h3>
			<form method="POST" action="entrada.php#equipa">
				<div class="procuraequipa">
					<select name="equipa">
						<option value="">-</option>
						<?php
							if($res->num_rows>0){
								while($b=$res->fetch_assoc()){
									echo '<option value="'.$b['IdEquipa'].'">'.$b['Escalao'].'</option>';
								}
							}
							$con->close();
						?>
					</select>
					<button type="submit" name="btnequipa"><i class="fa-solid fa-magnifying-glass"></i></button>
				</div>
			</form>
			<?php
				}else{
					echo '<h3>Sem Escalões disponíveis para visualização de momento</h3>';
				}
			?>
		</div>
		<a name="equipa"></a>
		<?php
			if(isset($_POST['btnequipa'])){
				if($_POST['equipa'] != null){
					require "../config/conecta.php";
					$ideq=mysqli_real_escape_string($con, $_POST['equipa']);
					$sql = "SELECT jogador.*, imagem.*, posicao.*, jogadorequipa.Atividade, equipa.Escalao
					FROM imagem
					RIGHT JOIN jogador ON imagem.IdImagem = jogador.IdImagemJog
					RIGHT JOIN jogadorequipa ON jogador.IdJogador = jogadorequipa.IdJogador
					RIGHT JOIN equipa ON jogadorequipa.IdEquipa = equipa.IdEquipa
					LEFT JOIN posicao ON jogadorequipa.CodigoPos = posicao.CodigoPos
					WHERE equipa.IdEquipa = $ideq";
					$r=$con->query($sql);
					if($r->num_rows > 0){
						echo '<div class="planteisentrada">';
						echo '<div class="field" id="fieldImage">';
						while($a=$r->fetch_assoc()){
							if($a['Atividade']=='titular'){
								if($a['ConteudoImg']!=null){
									echo '<button type="button" name="idjogador" class="itemjogador" style="top:'.$a['Y'].'%; left:'.$a['X'].'%; bottom:'.(100-$a['Y']).'%; right:'.(100-$a['X']).'%;">
									<div id="itjog">
										<img src="data:'.$a['TipoImg'].';base64,'. base64_encode($a['ConteudoImg']) . '" alt="Imagem Indisponível">
										<p>'.$a['NomeC'].' ('.$a['NumeroC'].')</p>
									</div>
									</button>';
								}else{
									echo '<button type="button" name="idjogador" class="itemjogador" style="top:'.$a['Y'].'%; left:'.$a['X'].'%; bottom:'.(100-$a['Y']).'%; right:'.(100-$a['X']).'%;">
									<div id="itjog">
										<img src="../img/aaa.svg" alt="'.$a['NumeroC'].'">
										<p>'.$a['NomeC'].' ('.$a['NumeroC'].')</p>
									</div>
									</button>';
								}
							}
						}
						echo '</div>';
						mysqli_data_seek($r, 0);
						$c=$r->fetch_assoc();
						mysqli_data_seek($r, 0);
						echo '<div class="banco">';
						echo '<div class="titulobanco">'.$c['Escalao'].'</div><div class="preencher">
						<table class="thead"><tr><th>Foto</th><th>Nome</th><th>Número</th><th>Posição</th></tr></table><div></div></div>
						<div class="jogadoresbanco"><table>';
						while($b=$r->fetch_assoc()){
							if($b['Atividade']=='banco'){
								if($b['ConteudoImg']!=null){
									echo '<tr><td><img src="data:'.$b['TipoImg'].';base64,'. base64_encode($b['ConteudoImg']) . '" alt="Imagem Indisponível"></td><td><p>'.$b['NomeC'].'</p></td><td><p>'.$b['NumeroC'].'</p></td><td><p>'.$b['NomePos'].'</p></td></tr>';
								}else{
									echo '<tr><td><img src="../img/aaa.svg" alt="'.$b['NumeroC'].'"></td><td><p>'.$b['NomeC'].'</p></td><td><p>'.$b['NumeroC'].'</p></td><td><p>'.$b['NomePos'].'</p></td></tr>';
								}
							}
						}
						echo '</table></div></div></div>';
					}else{
						echo 'No results';
					}
					$con->close();
				}
			}
		?>
		<a href="#" class="goup"><i class="fa-solid fa-arrow-up"></i></a>
	</body>
</html>