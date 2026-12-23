<?php
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			    if (isset($_POST['x']) && isset($_POST['y'])) {
			        $x = $_POST['x'];
			        $y = $_POST['y'];
			        echo "Coordenadas recebidas: x = $x, y = $y";
			    } else {
			        echo "Dados de x e y não foram recebidos corretamente!";
			    }
			} else {
			    echo "Requisição não é do tipo POST!";
			}
		?>