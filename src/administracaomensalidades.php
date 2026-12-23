<?php
	if(!isset($_SESSION)){
		session_start();
	}
	if(!isset($_SESSION['acessoadm'])){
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
						<a href="administracao.php">INICIO</a>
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
						<a href="administracaomensalidades.php" class="logo"><img src="../img/aaa.svg" height="50"></a>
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
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<tr>';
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
					            <form method="POST" action="mensaljog.php">
					            <td><button type="submit" name="mensaljogador" value="'.$a['IdJogador'].'"><i class="fa-regular fa-paste"></i></button></td>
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
							<th></th>
							</tr>';
							while($a=$r->fetch_assoc()){
								echo '<tr>';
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
					            <form method="POST" action="mensaljog.php">
					            <td><button type="submit" name="mensaljogador" value="'.$a['IdJogador'].'"><i class="fa-regular fa-paste"></i></button></td>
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