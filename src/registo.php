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
		</script>
	</head>
	<body>
		<div class="menulog_reg">
			<div><a href="registo.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>
			<div class="login2"><a href="../index.html">VOLTAR</a></div>
		</div>
		<center>
		<div class="log">
		<form method="POST" action="">
			<h2>Registo</h2>
			<label>
				<div>
					<i class="fa-solid fa-circle-user"></i>
					<input type="text" name="nome" placeholder="Nome" maxlength="50" required>
				</div>
				<i></i>
			</label>
			<label>
				<div>
					<i class="fa-solid fa-envelope"></i>
					<input type="text" name="email" placeholder="Email" maxlength="150" required>
				</div>
				<i></i>
			</label>
			<label>
				<div>
					<i class="fa-solid fa-key fa-sm"></i>
					<input type="password" id="pswd" name="pass" placeholder="Password" maxlength="20" required>
				</div>
				<button type="button" id="showPassword"><i id="eye" class="fa-solid fa-eye"></i></button>
			</label>
			<label class="loginbtn">
				<button type="submit" name="registo">Registar</button>
			</label>
			<a href="login.php">Já tem conta? Faça Login!</a>
			<?php
				if(isset($_POST['registo'])){
					if(!empty($_POST['nome']) and !empty($_POST['email']) and !empty($_POST['pass'])){
						require "../config/conecta.php";
						$nom=mysqli_real_escape_string($con, $_POST['nome']);
						$ema=mysqli_real_escape_string($con, $_POST['email']);
						$pas=mysqli_real_escape_string($con, $_POST['pass']);
						$erro=0;
						if(strlen($nom)>50 || preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $nom)){
							echo '<p class="erro">Nome Inválido!</p>';
							$erro=1;
						}
						if(strlen($ema)>150 || strstr($ema, " ") || (!strstr($ema, "@") && !strstr($ema, "."))){
							echo '<p class="erro">Email Inválido!</p>';
							$erro=1;
						}
						if(strlen($pas)<8){
							echo '<p class="erro">Password muito Pequena!</p>';
							$erro=1;
						}
						if(strstr($pas, " ") || strlen($pas)>20){
							echo '<p class="erro">Password Inválido!</p>';
							$erro=1;
						}else{
							$pas=md5($pas);
						}
						if($erro==0){
							$sql="SELECT * FROM utilizador WHERE Nome = '$nom'";
							$resul=$con->query($sql);
							$row=$resul->num_rows;
							if($row==1){
								echo '<p class="erro">Nome em Utilização!</p>';
								$erro=1;
							}else{
								if($row>1){
									//reportar problema
									$erro=1;
								}
							}
						}
						if($erro==0){
							$sq="SELECT * FROM utilizador WHERE Email = '$ema'";
							$resu=$con->query($sq);
							$ro=$resu->num_rows;
							if($ro==1){
								echo '<p class="erro">Email em Utilização!</p>';
								$erro=1;
							}else{
								if($ro>1){
									//reportar problema
									$erro=1;
								}
							}
						}
						if($erro==0){
							$sqli="INSERT INTO utilizador(Nome, Email, Senha)VALUES('$nom', '$ema', '$pas')";
							$result = $con->query($sqli);
							if(!isset($_SESSION)) {
								session_start();
							}
							$_SESSION['acabadoderegistar']='sim';
							header("Location: login.php");
							exit();
						}
						$con->close();
					}else{
						echo '<p class="erro">Campos Vazios!</p>';
					}	
				}
				/*verificação de email POR CÓDIGO*/
			?>
		</form>
		</div>
		</center>
	</body>
</html>