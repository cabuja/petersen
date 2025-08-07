<?php
session_start();
include "get/getAccess.php";
?>
<!DOCTYPE html>
<html>
<head>
	<title>MB Panel</title>
	<meta name="robots" content="NOINDEX,NOFOLLOW,NOARCHIVE,NOODP,NOSNIPPET">
	<link rel="shortcut icon" href="<?php echo $_SESSION["path"]; ?>images/favicon.png">
	<link rel="stylesheet" type="text/css" href="<?php echo $_SESSION["path"]; ?>css/main.css">
	<link rel="stylesheet" type="text/css" href="<?php echo $_SESSION["path"]; ?>css/dashboard.css">
	<link rel="stylesheet" type="text/css" href="<?php echo $_SESSION["path"]; ?>css/products.css">
	<!-- ICON FONTS -->
	<link rel="stylesheet" href="<?php echo $_SESSION["path"]; ?>css/font-awesome.min.css">
<script type="text/javascript">
function submitForm() {
	document.form.submit();
}
</script>
</head>
<body>
	<header>
		<div class="floatTop">
			<section>
				<?php
					$logo = $_SESSION["path"]."inc/logo.php";
					include('inc/logo.php');
					if (!empty($_SESSION["id_access"]) OR !empty($_COOKIE["id_access"])) {
						include "inc/topHeader.php";
						include "inc/keypad.php";
					}
				?>
			</section>
		</div>
	</header>
	<section>
		<?php
		//echo $_SESSION["id_access"];
		if (empty($_SESSION["id_access"]) AND empty($_COOKIE["id_access"])) {
			include "inc/formLogin.php";
		}
		else {
			include "inc/dashboard.php";
		}
		?>
	</section>
</body>
</html>