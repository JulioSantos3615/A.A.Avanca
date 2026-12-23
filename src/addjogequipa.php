<?php	
	if(!isset($_SESSION)){
		session_start();
	}
	
	if(isset($_POST['adicionarjogadoreq'])){
		require "../config/conecta.php";
		$ideq=mysqli_real_escape_string($con, $_POST['idequipajog']);
		$idjg=mysqli_real_escape_string($con, $_POST['adicionarjogadoreq']);
		$sql="INSERT INTO jogadorequipa (IdJogador, IdEquipa, Atividade, CodigoPos) VALUES ($idjg, $ideq, 'banco', 'MC')";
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
	</head>
	<body>
		<div class="menulog_reg">
			<div><a href="addjogequipa.php"><img src="../img/aaa.svg" class="logomenu2" height="40"> ADICIONAR JOG</a></div>
			<div class="login2"><a href="jogadoresequipa.php">VOLTAR</a></div>
		</div>
		<div class="administracao_2_1">
			<?php
				if(isset($_POST['addjogequipa'])){
					$_SESSION['addjogequipa']=$_POST['addjogequipa'];
				}
				if(isset($_SESSION['addjogequipa'])){
					$id=$_SESSION['addjogequipa'];
					require "../config/conecta.php";
					$sql2="SELECT * FROM equipa WHERE IdEquipa = $id";
					$rs=$con->query($sql2);
					if($rs->num_rows==1){
						$b=$rs->fetch_assoc();
						echo '<p>'.$b['NomeEq'].'</p>
						<p>'.$b['Escalao'].'</p>
						<p>'.$b['Descricao'].'</p>';
					}else{
						echo 'Nenhum Resultado Encontrado!';
					}
					$con->close();
				}
			?>
		</div>
		<div class="administracao_2">
			<form method="POST" action="">
				<label class="lblpesquisa">
					<input type="text" name="pesquisa" placeholder="Pesquisar">
					<button type="submit" name="pesquisar">
						<i class="fa-solid fa-magnifying-glass"></i>
					</button>
				</label>
			</form>
			<?php
				if(isset($_SESSION['addjogequipa'])){
					$id=$_SESSION['addjogequipa'];
					require "../config/conecta.php";
					if(isset($_POST['pesquisar'])){
						$val=$_POST['pesquisa'];
						$chars = str_split($val);
						$valor = implode('%', $chars);
						$sql="SELECT jogador.*, imagem.* FROM jogador LEFT JOIN imagem ON jogador.IdImagemJog = imagem.IdImagem LEFT JOIN jogadorequipa ON jogadorequipa.IdJogador = jogador.IdJogador WHERE ((jogadorequipa.IdEquipa != $id OR jogadorequipa.IdEquipa IS NULL) AND jogador.IdJogador NOT IN (SELECT jogadorequipa.IdJogador FROM jogadorequipa WHERE jogadorequipa.IdEquipa = $id)) AND (NomeJog LIKE '%$valor%' OR jogador.IdJogador LIKE '%$valor%' OR NomeC LIKE '%$valor%' OR NumeroC LIKE '%$valor%')";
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
							<th>Número Camisola</th>
							<th>Data Ingresso</th>
							<th></th>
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
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <input type="hidden" value="'.$_SESSION['addjogequipa'].'" name="idequipajog">
					            <td><button type="submit" name="adicionarjogadoreq" value="'.$a['IdJogador'].'"><i class="fa-solid fa-plus"></i></button></td>
								</tr></form>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados resultados para: "'.$val.'".</p>';
						}
						$con->close();
					}else{
						$sql="SELECT jogador.*, imagem.* FROM jogador LEFT JOIN imagem ON jogador.IdImagemJog = imagem.IdImagem LEFT JOIN jogadorequipa ON jogadorequipa.IdJogador = jogador.IdJogador WHERE (jogadorequipa.IdEquipa != $id OR jogadorequipa.IdEquipa IS NULL) AND jogador.IdJogador NOT IN (SELECT jogadorequipa.IdJogador FROM jogadorequipa WHERE jogadorequipa.IdEquipa = $id)";
						$r=$con->query($sql);
						if($r->num_rows>0){
							echo '<div class="adm">';
							echo '<table><tr>
							<th>Imagem</th>
							<th>Id</th>
							<th>Nome</th>
							<th>Nome Camisola</th>
							<th>Número Camisola</th>
							<th>Data Ingresso</th>
							<th></th>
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
					            <td>'.date('d/m/Y',  strtotime($a['DataIngresso'])).'</td>
					            <input type="hidden" value="'.$_SESSION['addjogequipa'].'" name="idequipajog">
					            <td><button type="submit" name="adicionarjogadoreq" value="'.$a['IdJogador'].'"><i class="fa-solid fa-plus"></i></button></td>
								</tr></form>';
							}
							echo '</table>';
						}else{
							echo '<div class="adm">';
							echo '<p>Não foram encontrados jogadores.</p>';
						}
						$con->close();
					}
				}
			?>
		</div>
	</body>
</html>