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

	if(isset($_POST['substituir'])){
		if($_POST['titular']!=null and $_POST['suplente']!=null){
			require "../config/conecta.php";
			$idt=$_POST['titular'];
			$ids=$_POST['suplente'];
			$idequipa=$_SESSION['detalhesequipa'];
			$sql="SELECT je.CodigoPos FROM posicao AS p INNER JOIN jogadorequipa AS je ON p.CodigoPos = je.CodigoPos WHERE je.Idequipa = $idequipa AND je.IdJogador = $idt";
			$jt=$con->query($sql);
			if($jt->num_rows==1){
				$jti=$jt->fetch_assoc();
				$posjt=$jti['CodigoPos'];
				$sql="UPDATE jogadorequipa AS je SET Atividade = 'banco' WHERE Idequipa = $idequipa AND IdJogador = $idt";
				$sql2="UPDATE jogadorequipa AS je SET Atividade = 'titular', CodigoPos = '$posjt' WHERE Idequipa = $idequipa AND IdJogador = $ids";
				$con->query($sql);
				$con->query($sql2);
				$con->close();
			}
		}else{
			$var=0;
			if($_POST['titular']!=null){
				require "../config/conecta.php";
				$idt=$_POST['titular'];
				$idequipa=$_SESSION['detalhesequipa'];
				$sql="UPDATE jogadorequipa AS je SET Atividade = 'banco' WHERE Idequipa = $idequipa AND IdJogador = $idt";
				$con->query($sql);
				$var++;
			}
			if($_POST['suplente']!=null){
				require "../config/conecta.php";
				$ids=$_POST['suplente'];
				$idequipa=$_SESSION['detalhesequipa'];
				$sql="UPDATE jogadorequipa AS je SET Atividade = 'titular' WHERE Idequipa = $idequipa AND IdJogador = $ids";
				$con->query($sql);
				$var++;
			}
			if($var==0){
				echo '<script>alert("Não foram selecionados jogadores!");</script>';
			}
		}
	}

	if(isset($_POST['trocarposicao'])){
		if($_POST['trocar']!=null and $_POST['posicao']!=null){
			require "../config/conecta.php";
			$idt=$_POST['trocar'];
			$pos=$_POST['posicao'];
			$idequipa=$_SESSION['detalhesequipa'];
			$sql="UPDATE jogadorequipa SET CodigoPos = '$pos' WHERE Idequipa = $idequipa AND IdJogador = $idt";
			$con->query($sql);
			$con->close();
		}else{
			echo '<script>alert("Não selecionou o Jogador!");</script>';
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
		<div class="menulog_reg">
			<div><a href="detalhesequipatreinador.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="treinador.php">VOLTAR</a></div>
		</div>
		<div class="organizarequipa">
		<?php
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
								echo '<input type="hidden" name="tipo" value="detalhesequipatreinador"></form>';
							}else{
								echo '<form method="POST" action="detalhesjogador.php"><button type="submit" name="idjogador" value="'.$a['IdJogador'].'" class="itemjogador" style="top:'.$a['Y'].'%; left:'.$a['X'].'%; bottom:'.(100-$a['Y']).'%; right:'.(100-$a['X']).'%;">
								<div id="itjog">
									<img src="../img/aaa.svg" alt="'.$a['NumeroC'].'">
									<p>'.$a['NomeC'].' ('.$a['NumeroC'].')</p>
								</div>
								</button>';
								echo '<input type="hidden" name="tipo" value="detalhesequipatreinador"></form>';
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
								echo '<input type="hidden" name="tipo" value="detalhesequipatreinador"></form>';
							}else{
								echo '<form method="POST" action="detalhesjogador.php"><tr><td><img src="../img/aaa.svg" alt="'.$b['NumeroC'].'"></td><td><p>'.$b['NomeC'].'</p></td><td><p>'.$b['NumeroC'].'</p></td><td><p>'.$b['NomePos'].'</p></td><td><button name="idjogador" type="submit" value="'.$b['IdJogador'].'"><i class="fa-solid fa-arrow-up-right-from-square"></i></button></td></tr>';
								echo '<input type="hidden" name="tipo" value="detalhesequipatreinador"></form>';
							}
						}
					}
					echo '</table></div><div class="botoesalterar">';
					echo '<button type="button" name="subs" onclick="mostrarsubs()">Substituir</button>';
					echo '<button type="button" name="troc" onclick="mostrartroc()">Trocar Posição</button></div>';
					echo '</div>';
				}else{
					echo 'No results';
				}
				$con->close();
			}
		?>
		</div>
		<div class="divsubstituicao">
			<form method="POST" action="">
				<div class="headsubs">
					<h2>Substituição</h2>
					<button type="button" name="out" onclick="mostrarsubs()" class="btnfirst"><i class="fa-solid fa-xmark"></i></button>
				</div>
				<div class="subs">
					<div>
						<h3>Titular</h3>
						<img src="../img/noprofile.svg" id="imagemtit" height="100px" width="70px" alt="Imagem Indisponível">
						<select name="titular" id="tit" onchange="onchangetitular()">
							<option value="" selected>-</option>
							<?php
								require "../config/conecta.php";
								$sql="SELECT j.*, je.*, i.* FROM jogadorequipa AS je
								INNER JOIN jogador AS j ON j.IdJogador = je.IdJogador
								LEFT JOIN imagem AS i ON j.IdImagemJog = i.IdImagem
								WHERE je.Idequipa = $ideq and je.Atividade = 'titular' ORDER BY j.NomeC";
								$d=$con->query($sql);
								if($d->num_rows>0){
									while($b=$d->fetch_assoc()){
										if ($b['ConteudoImg'] != null){
											echo '<option value="'.$b['IdJogador'].'" data-info1="data:'.$b['TipoImg'].';base64,'.base64_encode($b['ConteudoImg']).'">';
									    }else{
									    	echo '<option value="'.$b['IdJogador'].'" data-info1="../img/aaa.svg">';
									    }
										echo $b['NomeC'].'</option>';
					  				}
					  			}
				  				$con->close();
							?>
						</select>
					</div>
					<div>
						<button type="submit" name="substituir"><i class="fa-solid fa-repeat"></i></button>
					</div>
					<div>
						<h3>Suplente</h3>
						<img src="../img/noprofile.svg" id="imagemsubs" height="100px" width="70px" alt="Imagem Indisponível">
						<select name="suplente" id="sup" onchange="onchangesuplente()">
							<option value="" selected>-</option>
							<?php
								require "../config/conecta.php";
								$sql="SELECT j.*, je.*, i.* FROM jogadorequipa AS je
								INNER JOIN jogador AS j ON j.IdJogador = je.IdJogador
								LEFT JOIN imagem AS i ON j.IdImagemJog = i.IdImagem
								WHERE je.Idequipa = $ideq and je.Atividade = 'banco' ORDER BY j.NomeC";
								$r=$con->query($sql);
								if($r->num_rows>0){
									while($n=$r->fetch_assoc()){
										if ($n['ConteudoImg'] != null){
											echo '<option value="'.$n['IdJogador'].'" data-info1="data:'.$n['TipoImg'].';base64,'.base64_encode($n['ConteudoImg']).'">';
									    }else{
									    	echo '<option value="'.$n['IdJogador'].'" data-info1="../img/aaa.svg">';
									    }
										echo $n['NomeC'].'</option>';
					  				}
					  			}
				  				$con->close();
							?>
						</select>
					</div>
				</div>
			</form>
		</div>
		<div class="divtrocarposicao">
			<form method="POST" action="">
				<div class="headtroc">
					<h2>Trocar Posição</h2>
					<button type="button" name="out" onclick="mostrartroc()" class="btnfirst"><i class="fa-solid fa-xmark"></i></button>
				</div>
				<div class="troc">
					<div>
						<h3>Jogador</h3>
						<img src="../img/noprofile.svg" id="imagemtroc" height="100px" width="70px" alt="Imagem Indisponível">
						<select name="trocar" id="tro" onchange="onchangetrocar()">
							<option value="" selected>-</option>
							<?php
								require "../config/conecta.php";
								$sql="SELECT j.*, je.*, i.*, p.* FROM jogadorequipa AS je
								INNER JOIN jogador AS j ON j.IdJogador = je.IdJogador
								LEFT JOIN imagem AS i ON j.IdImagemJog = i.IdImagem
								INNER JOIN posicao AS p ON je.CodigoPos = p.CodigoPos
								WHERE je.Idequipa = $ideq ORDER BY j.NomeC";
								$r2=$con->query($sql);
								if($r2->num_rows>0){
									while($nn=$r2->fetch_assoc()){
										if ($nn['ConteudoImg'] != null){
											echo '<option value="'.$nn['IdJogador'].'" data-info1="data:'.$nn['TipoImg'].';base64,'.base64_encode($nn['ConteudoImg']).'" data-info2="'.$nn['NomePos'].'">';
									    }else{
									    	echo '<option value="'.$nn['IdJogador'].'" data-info1="../img/aaa.svg" data-info2="'.$nn['NomePos'].'">';
									    }
										echo $nn['NomeC'].'</option>';
					  				}
					  			}
				  				$con->close();
							?>
						</select>
						<span id="spanposition">Posição</span>
						<select name="posicao">
							<option value="" selected>-</option>
							<?php
								require "../config/conecta.php";
								$sql="SELECT * FROM posicao ORDER BY posicao.NomePos";
								$p=$con->query($sql);
								if($p->num_rows>0){
									while($c=$p->fetch_assoc()){
										echo '<option value="'.$c['CodigoPos'].'">'.$c['NomePos'].'</option>';
					  				}
					  			}
				  				$con->close();
							?>
						</select>
						<button class="btntroca" type="submit" name="trocarposicao">Trocar</button>
					</div>
				</div>
			</form>
		</div>
	</body>
</html>