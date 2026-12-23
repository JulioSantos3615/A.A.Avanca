<html>
	<head>
		<title></title>
		<link rel="icon" href="../img/aaa.svg" type="image/svg+xml">
		<meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="../css/css.css">
		<script src="https://kit.fontawesome.com/390ddb5dac.js" crossorigin="anonymous"></script>
		<script>
			document.addEventListener('DOMContentLoaded', function() {
		        const passwordInput = document.getElementById('pswd');
		        const showPasswordButton = document.getElementById('showPassword');
		        const eyeIcon = document.getElementById('eye');

		        showPasswordButton.addEventListener('click', () => {
		            if (passwordInput.type == 'password') {
		                passwordInput.type = 'text';
		                eyeIcon.classList.remove('fa-eye');
		                eyeIcon.classList.add('fa-eye-slash');
		            } else {
		                passwordInput.type = 'password';
		                eyeIcon.classList.remove('fa-eye-slash');
		                eyeIcon.classList.add('fa-eye');
		            }
		        });
		    });

		    function confirm(a){
		        const div = document.querySelector('.confirmation').style;
		        if(div.display=='none'){
		            div.display='flex';
		            const foc = document.querySelector('.reqfocus');
		            foc.focus();
		        }else{
		            div.display='none';
		        }
		        const btn = document.querySelector('.precisade1nome');
		        const span = document.querySelector('.tipoutilizador');
		        switch (a){
		            case 1: btn.setAttribute('name', 'jogador'); span.textContent = 'Jogador'; break;
		            case 2: btn.setAttribute('name', 'treinador'); span.textContent = 'Treinador'; break;
		            case 3: btn.setAttribute('name', 'roupeiro'); span.textContent = 'Roupeiro'; break;
		            case 4: btn.setAttribute('name', 'admin'); span.textContent = 'Administrador'; break;
		        }
		    }
		</script>
	</head>
	<body>
		<div class="menulog_reg">
			<div><a href="inicio.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="entrada.php">VOLTAR</a></div>
		</div>
		<div class="confirmation">
			<form method="POST" action="">
				<div class="first">
					<h2>Código de Verificação</h2>
					<button type="button" name="out" onclick="confirm()" class="btnfirst"><i class="fa-solid fa-xmark"></i></button>
				</div>
				<div class="last">
					<span class="tipoutilizador"></span>
					<label class="pswrd">
						<div>
							<i class="fa-solid fa-lock"></i>
							<input type="password" id="pswd" name="cod" placeholder="Código" maxlength="20" class="reqfocus">
						</div>
						<button type="button" id="showPassword"><i id="eye" class="fa-solid fa-eye"></i></button>
					</label>
					<p>&nbsp;</p>
					<label class="enviarcod">
						<button type="submit" class="precisade1nome">Confirmar</button>
					</label>
				</div>
			</form>	
		</div>
		<div class="inicioposlogin">
			<?php
				if(!isset($_SESSION)){
					session_start();
				}
				require "../config/conecta.php";
				$id=mysqli_real_escape_string($con, $_SESSION['id']);
				$sql="SELECT jogador.NomeJog, treinador.NomeTre, admin.NomeA FROM utilizador LEFT JOIN jogador ON utilizador.id=jogador.idUtilizador LEFT JOIN treinador ON utilizador.id=treinador.idUtilizador LEFT JOIN admin ON utilizador.id=admin.idUtilizador WHERE utilizador.Id = $id";
				$r=$con->query($sql);
				if($r->num_rows==1){
					echo '<div>';
					$o=$r->fetch_assoc();
					if($o['NomeJog']!=null){
						echo '<div><button name="jogador" onclick="confirm(1)">Jogador</button></div>';
					}
					if($o['NomeTre']!=null){
						echo '<div><button name="treinador" onclick="confirm(2)">Treinador</button></div>';
					}
					echo '</div>';
					if($o['NomeA']!=null){
						echo '<div><div><button name="admin" onclick="confirm(4)">Administrador</button></div></div>';
					}
					//<div><button name="roupeiro" onclick="confirm(3)">Roupeiro</button></div>
				}
				$con->close();
			?>
			<center class="selecionartipo">
				<?php
					if(isset($_POST['jogador'])){
						require "../config/conecta.php";
						$cod=mysqli_real_escape_string($con, $_POST['cod']);
						$sql="SELECT utilizador.Nome FROM utilizador INNER JOIN jogador ON utilizador.id=jogador.idUtilizador WHERE utilizador.Id='$id' AND jogador.CodAcesso='$cod'";
						$r=$con->query($sql);
						if($r->num_rows==1){
							$_SESSION['acessojog']='validado';
							header('Location: jogador.php');
							close($con);
							exit();
						}else{
							echo "Codigo errado ou ainda<br>não é jogador!";
						}
					}
					if(isset($_POST['treinador'])){
						require "../config/conecta.php";
						$cod=mysqli_real_escape_string($con, $_POST['cod']);
						$sql="SELECT utilizador.Nome FROM utilizador INNER JOIN treinador ON utilizador.id=treinador.idUtilizador WHERE utilizador.Id='$id' AND treinador.CodAcesso='$cod'";
						$r=$con->query($sql);
						if($r->num_rows==1){
							$_SESSION['acessotre']='validado';
							header('Location: treinador.php');
							close($con);
							exit();
						}else{
							echo "Codigo errado ou ainda<br>não é treinador!";
						}
					}
					if(isset($_POST['roupeiro'])){
						echo "Tipo de utilizador ainda<br>não foi criado!";
					}
					if(isset($_POST['admin'])){
						require "../config/conecta.php";
						$cod=mysqli_real_escape_string($con, $_POST['cod']);
						$sql="SELECT utilizador.Nome FROM utilizador INNER JOIN admin ON utilizador.id=admin.idUtilizador WHERE utilizador.Id='$id' AND admin.CodAcesso='$cod'";
						$r=$con->query($sql);
						if($r->num_rows==1){
							$_SESSION['acessoadm']='validado';
							header('Location: administracao.php');
							close($con);
							exit();
						}else{
							echo "Codigo errado ou ainda não é<br>este tipo de utilizador!";
						}
					}
				?>
			</center>
		</div>
	</body>
</html>