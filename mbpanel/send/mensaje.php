<?php  
session_start(); 
if(isset($_SESSION['carro'])) 
$carro=$_SESSION['carro'];else $carro=false; 
	
	if (isset($_COOKIE["userId"])) {
		$userId = $_COOKIE["userId"];
		$email_usuario = $_COOKIE["usuario"];
		$ApeyNom_usuario = $_COOKIE["apeynom"];
	} else {
		$userId = $_SESSION["userId"];
		$email_usuario = $_SESSION["usuario"];
		$ApeyNom_usuario = $_SESSION["apeynom"];
	}

	$fecha=date("d/m/y - H:i");
$mensaje = "
<style type='text/css'>
	@import url(http://fonts.googleapis.com/css?family=Roboto+Condensed:400,300);
	
	caption {
		font-family: 'Roboto Condensed', sans-serif, Arial;
	}
	.contentTable {
		width:100%; 
		height:auto;  
		font-family: 'Roboto Condensed', sans-serif, Arial;
		font-size: 14px;
		font-weight: 300;
	}
</style>
<center>
<table border='0' cellspacing='0' cellpadding='0' class='contentTable'>
<tr>
<img src='http://infotechsistemas.com.ar/Imagenes/logo.png' alt='#' />
</tr>
</table>
<caption style='font-family: 'Roboto Condensed', sans-serif, Arial;'>
Resumen de compra realizada<br /><br />
<strong> $fecha </strong><br /><br />
<strong>Numero de pedido: </strong>$this->id_det_ped <br /><br />
<strong>Comprador: </strong>$ApeyNom_usuario <br /><br />
</caption>
	<table border='1' frame='border' cellspacing='0' cellpadding='0' class='contentTable'>
		<tr bgcolor='#73AA29' height='35' align='center' style='color:#FFF; font-size: 18px;'>
			<th align='center'>C&oacute;digo</th>
			<th align='center'>Detalle</th>
			<th align='center'>Cant.</th>
		</tr>";

		foreach($carro as $k => $v){ 
			$subto=$v['cantidad']*$v['precio']; 
			$suma=$suma+$subto; 
			$contador++;

			$mensaje .="
			<tr align='center' height='30'>
				<td>$v[cod]</td>
				<td>$v[producto]</td>
				<td>$v[cantidad]</td>
			</tr>
			";
		}

	$mensaje .="</table>
</center>";
?>