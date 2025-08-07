<!DOCTYPE html>
<html lang="es-AR">
<head>
	<title>Alberto Petersen - Contactenos</title>
	<link rel="shortcut icon" href="http://albertopetersen.com.ar/images/favicon.png">
	<meta name="google-site-verification" content="Nl9yXFR_SZSkwgTSA0mZPl2PregsVPETU3wiAiKoLhU" />
	<meta charset="utf-8">
	<meta name="Subject" content="InfoTech Sistemas">
	<meta name="Keywords" content="Guantes de vuelo, campera de vuelo, buzo de vuelo, Herramientas aeronáuticas, estructurales, neumáticas, de corte y diagnostico,  Indumentaria táctica, Guantes tácticos, Lentes y antiparras, Equipamiento táctico, Linternas tácticas, sistemas lumínicos, Refugios de despliegue rápido, shelter,  Representantes STAHLWILLE, USATCO, PAN AMERICAN,equipo tactico militar "/>
	<meta name="description" content="Venta mayorista, asesoramiento y desarrollo de proyectos a industrias. 
	Nos distinguen mas de 30 años de excelente atención, postventa, calidad y compromiso con nuestros clientes. Representamos en forma directa a las siguientes Marcas: PAN AMERICAN - STAHLWILLE - USATCO. 
	" />
	<meta name="Language" content="Spanish"/>
	<meta name="Revisit" content="4 days"/>
	<meta name="Distribution" content="Global"/>
	<meta name="Robots" content="All"/>

	<script type="text/javascript">

	  var _gaq = _gaq || [];
	  _gaq.push(['_setAccount', 'UA-11097146-7']);
	  _gaq.push(['_trackPageview']);

	  (function() {
	    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
	    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
	    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
	  })();

	</script>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<!-- ICON FONTS -->
<link rel="stylesheet" href="css/font-awesome.min.css">
<!-- MATERIELIZE CSS -->
<!-- Compiled and minified CSS -->
<link rel="stylesheet" href="css/materialize.css">
<!-- Compiled and minified JavaScript -->
<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="js/materialize.min.js"></script>
<!-- ====== -->
<!-- MENU HAMBURGER -->
<link rel="stylesheet" type="text/css" href="css/menu.css" />
<script src="js/hamburgersMenu.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDwCSZ8kXmgjKhTxjJmGwVoJxs1xIqlUcc"></script>
<!-- GOOGLE ICONS FONTS -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/responsive.css">
</head>
<body>
<?php
include_once("analyticstracking.php");
include "inc/menuHamburger.php";
?>
<?php
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
if ($_POST["name"]!="" and $_POST["correo"]!="" and $_POST["consulta"]!="") {

	// grab recaptcha library
	require_once "recaptchalib.php";
	// your secret key
	$secret = "6Le5S5wUAAAAAMuxps1QtmuoZ9QExYVBnI03jna6";
	// empty response
	$response = null;
	// check secret key
	$reCaptcha = new ReCaptcha($secret);
	// if submitted check response
	if ($_POST["g-recaptcha-response"]) {
	    $response = $reCaptcha->verifyResponse(
	        $_SERVER["REMOTE_ADDR"],
	        $_POST["g-recaptcha-response"]
	    );
	}
	if ($response != null && $response->success) {
	    require("class/class.phpmailer.php");
	    //SEGURIDAD
	    $name=addslashes($_POST["name"]);
	    $correo=addslashes($_POST["correo"]);
	    $empresa=addslashes($_POST["empresa"]);
	    $consulta=$_POST["consulta"];
	    $tel=$_POST["tel"];
	    
	    $empresa=htmlspecialchars($empresa);
	    $name=htmlspecialchars($name);
	    $correo=htmlspecialchars($correo);
	    $tel=htmlspecialchars($tel);
	    $consulta=$consulta;
	    
	    function replace_filename($str,$min = 0) {
	      $str = preg_replace("[^a-zA-Z0-9.]",'_',$str);
	      return ($min == 1) ? strtolower($str) : $str;
	    }
	          
	    $name=replace_filename($name);
	    $correo=replace_filename($correo);
	    $consulta=$consulta;
	    // -----------
	    /* NUEVO ENVIO */

	    $email_admin="info@albertopetersen.com.ar";
		$mail = new PHPMailer();
		$mail->Host = "localhost";
		$mail->From = $email_admin;
		$mail->FromName = "Alberto Petersen";;
		$mail->Subject = "Formulario de Contacto web";
		$mail->AddAddress($email_admin); // email de la empresa
		if ($varname != "") {
		$mail->AddAttachment($vartemp, $varname);
		}
		$fecha=date("d/m/y - H:i");
		$body = "<h3><strong>Nuevo eMail desde el sitio web</strong></h3><br>";
	    $body.= "<strong>Fecha y Hora: </strong>" . $fecha . "<br>";
	    $body.= "<strong>Nombre: </strong>" . $name . "<br>";
	    $body.= "<strong>Email: </strong>" . $correo . "<br>";
	    $body.= "<strong>Tel.: </strong>" . $tel . "<br>";
	    $body.= "<strong>Empresa.: </strong>" . $empresa . "<br>";
	    $body.= $consulta."<br>";
		$mail->Body = $body;
		$mail->IsHTML(true);
		$send=$mail->Send();

	 	if(!$send) {
			echo "Error al enviar el mensaje: " . $mail­>ErrorInfo;
		} else {
			echo "<script>alert('Muchas gracias por su consulta, le responderemos a la brevedad')</script>";
		}
	}
	else
	{
		echo "<script>alert('Debe completar el Captcha del formulario')</script>";
	}  
    
   // echo "<script>alert('Muchas gracias por su consulta, le responderemos a la brevedad')</script>";    
  
  } else {
    $enviar=htmlspecialchars($_GET["enviar"]);  
    if($enviar!="") {
      echo "<script>alert('Debe Completar todos los campos marcados Obligatorios')</script>";
      }
}
?>
<header>
	<?php
	include "inc/header.php";
	?>
</header>
<div class="gradientLinear"></div>
<section>
	<div class="contentService">
		<div class="center">
			<div class="columnLeftPedidos">
				<div class="titleLeftPedidos">
					<div class="titlePage"><h2>Contacto</h2></div>
					<p>
						<font style="font-size:14px; color:#666;">Complete el siguiente formulario, le responderemos a la brevedad</font>
					</p>
				</div>
				<div class="row">
				    <form class="col s12" action="" method="post">
				      <div class="row">
				        <div class="input-field col s12">
				          <i class="material-icons prefix" style="color:#666;">account_circle</i>
				          <input id="icon_prefix" type="text" name="name" class="validate" required>
				          <label for="icon_prefix">Nombre</label>
				        </div>
				        <div class="input-field col s12">
				         <i class="material-icons prefix" style="color:#666;">account_circle</i>
				          <input id="icon_prefix" name="empresa" type="text" class="validate">
	          			  <label for="textarea1">Empresa</label>
				        </div>
				        <div class="input-field col s12">
				          <i class="material-icons prefix" style="color:#666;">phone</i>
				          <input id="icon_telephone" type="tel" name="tel" class="validate" required>
				          <label for="icon_telephone">Tel&eacute;fono</label>
				        </div>
				        <div class="input-field col s12">
				          <i class="material-icons prefix" style="color:#666;">mail</i>
				          <input id="email" name="correo" type="email" class="validate" required>
	          			  <label for="textarea1">Email</label>
				        </div>
				        
				        <div class="input-field col s12">
				          <i class="material-icons prefix" style="color:#666;">mode_edit</i>
				          <textarea id="textarea1" name="consulta" class="materialize-textarea"></textarea>
				          <label for="textarea1">Consulta</label>
				        </div>
				        <div class="input-field col s6" style="margin-left: 25%;">
				          <div class="g-recaptcha" data-sitekey="6Le5S5wUAAAAAMDqtUIIOoUBhQHyKOY1KxUM_IhY"></div>
				        </div>
				      	<div class="input-field col s12">
							<button class="btn waves-effect waves-light" type="submit" name="action">ENVIAR
							    <i class="material-icons right">send</i>
							</button>
						</div>
				      </div>
				    </form>
				  </div>
			</div>
			<div class="columnLeftPedidos">
				<?php
				include  "inc/ubicacion.php";
				?>
			</div>
		</div>
	</div>
</section>
<?php
include "inc/footer.php";
?>
<script>
materialDesignHamburger();
</script>
<!-- CAPTCHA -->
<script src='https://www.google.com/recaptcha/api.js?hl=es'></script>
</body>
</html>