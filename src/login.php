<?php
	/*if(!isset($_SESSION)){
		session_start();
	}

	if(isset($_SESSION['nome']) && isset($_SESSION['id'])){
		$idconf=$_SESSION['id'];
		$nomeconf=$_SESSION['nome'];
		require "../config/conecta.php";
		$sqli="SELECT * FROM users WHERE Id = '$idconf' and Nome = '$nomeconf'";
		$result = $con->query($sqli);
		$row = $result->num_rows;
		if($row==1){
			$utilizador=$result->fetch_assoc();
			if($utilizador['Tipo']=='cliente'){
				header("Location: casa.php");
				exit();
			}else{
				if($utilizador['Tipo']=='admin'){
					header("Location: inicio.php");
					exit();
				}
			}
		}
	}*/

	if(isset($_SESSION['acabadoderegistar']) and $_SESSION['acabadoderegistar']=='sim'){
		echo '<script>alert("Registado com Sucesso!");</script>';
		unset($_SESSION['acabadoderegistar']);
	}
?>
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
			<div><a href="login.php"><img src="../img/aaa.svg" class="logomenu2" height="50"> A. A. AVANCA</a></div>		
			<div class="login2"><a href="../index.html">VOLTAR</a></div>
		</div>
		<center>
		<div class="log">
		<form method="POST" action="">
			<h2>Login</h2>
			<label>
				<div>
					<i class="fa-solid fa-circle-user"></i>
					<input type="text" name="nome" placeholder="Nome" maxlength="50" required>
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
				<button type="submit" name="login">Entrar</button>
			</label>
			<a href="registo.php">Ainda não se registou? Registe-se!</a>
			<?php
				if(isset($_POST['login'])){
					if(!empty($_POST['nome']) and !empty($_POST['pass'])){
						require "../config/conecta.php";
						$nom=mysqli_real_escape_string($con, $_POST['nome']);
						$pas=mysqli_real_escape_string($con, $_POST['pass']);
						$pas=md5($pas);
						$sqli="SELECT Id, Nome FROM utilizador WHERE Nome='$nom' and Senha='$pas'";
						$result=$con->query($sqli);
						$row=$result->num_rows;
						if($row==1){
							$utilizador=$result->fetch_assoc();
							if(!isset($_SESSION)) {
								session_start();
							}
							$_SESSION['id']=$utilizador['Id'];
							$_SESSION['nome']=$utilizador['Nome'];
							header("Location: entrada.php");
						}else{
							echo '<p class="erro">Login Inválido!</p>';
						}
						$con->close();
					}else{
						echo '<p class="erro">Campos Vazios!</p>';
					}
				}
			?>
		</form>
		</div>
		</center>
	</body>
</html>