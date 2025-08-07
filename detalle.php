<?php
	include "class/News.class.php";

	$id=$_GET["id"];
	$objNew = new News();
	$rs = $objNew->getDetGuidNews($id);

	if ($row=$rs->fetchObject()) {
		$guid_news = $row->newsId_news;
		$date_news = $row->fecha_news;
		$title_news = ucwords(strtolower($row->name_news));
		$title_news=utf8_encode($title_news);
		$txt_news = $row->txt_news;
		$txt_news=$txt_news;
		$date = explode("-", $date_news);
		$dia = $date[2];
		$meses = $date[1];

		switch ($meses) {
			case '1':
				$mes = "ENE";
				break;
			case '2':
				$mes = "FEB";
				break;
			case '3':
				$mes = "MAR";
				break;
			case '4':
				$mes = "ABR";
				break;
			case '5':
				$mes = "MAY";
				break;
			case '6':
				$mes = "JUN";
				break;
			case '7':
				$mes = "JUL";
				break;
			case '8':
				$mes = "AGO";
				break;
			case '9':
				$mes = "SEP";
				break;
			case '10':
				$mes = "OCT";
				break;
			case '11':
				$mes = "NOV";
				break;
			case '12':
				$mes = "DIC";
				break;
		}
	}
?>
<!DOCTYPE html>
<html lang="es-AR">
<head>
	<title><?php echo $title_news; ?></title>
	<link rel="shortcut icon" href="http://albertopetersen.com.ar/images/favicon.png">
	<meta name="google-site-verification" content="Nl9yXFR_SZSkwgTSA0mZPl2PregsVPETU3wiAiKoLhU" />
	<meta charset="utf-8">
	<meta name="Subject" content="InfoTech Sistemas">
	<meta name="Keywords" content="Guantes de vuelo, campera de vuelo, buzo de vuelo, Herramientas aeronáuticas, estructurales, neumáticas, de corte y diagnostico,  Indumentaria táctica, Guantes tácticos, Lentes y antiparras, Equipamiento táctico, Linternas tácticas, sistemas lumínicos, Refugios de despliegue rápido, shelter,  Representantes STAHLWILLE, USATCO, PAN AMERICAN,equipo tactico militar "/>
	<meta name="description" content="Venta mayorista, asesoramiento y desarrollo de proyectos a industrias. 
	Nos distinguen mas de 30 años de excelente atención, postventa, calidad y compromiso con nuestros clientes. Representamos en forma directa a las siguientes Marcas: PAN AMERICAN - STAHLWILLE - USATCO. 
	" />
	<meta name="description" content="<?php echo $txt_news; ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<link rel="stylesheet" type="text/css" href="css/products.css">
	<link rel="stylesheet" type="text/css" href="css/news.css">
	<!-- ICON FONTS -->
<link rel="stylesheet" href="css/font-awesome.min.css">
<!-- MATERIELIZE CSS -->
<!-- Compiled and minified CSS -->
  <link rel="stylesheet" href="css/materialize.css">
<!-- SLIDER -->
	<script type="text/javascript" src="fancybox/jquery-1.10.1.min.js"></script>
	<link rel="stylesheet" href="css/responsiveslides.css" />
	<script src="js/responsiveslides.js"></script>
	<script>
    $(function () {
      $("#slider").responsiveSlides({
        auto: true,
        pager: true,
        nav: true,
        speed: 500,
        namespace: "centered-btns"
      });
    });
  </script>
<!-- ====== -->
<!-- FANCYBOX -->
<!-- Add mousewheel plugin (this is optional) -->
<script type="text/javascript" src="fancybox/jquery.mousewheel-3.0.6.pack.js"></script>
<!-- Add fancyBox main JS and CSS files -->
<script type="text/javascript" src="fancybox/jquery.fancybox.js?v=2.1.5"></script>
<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox.css?v=2.1.5" media="screen" />
<!-- Add Button helper (this is optional) -->
<link rel="stylesheet" type="text/css" href="fancybox/helpers/jquery.fancybox-buttons.css?v=1.0.5" />
<script type="text/javascript" src="fancybox/helpers/jquery.fancybox-buttons.js?v=1.0.5"></script>
<!-- Add Thumbnail helper (this is optional) -->
<link rel="stylesheet" type="text/css" href="fancybox/helpers/jquery.fancybox-thumbs.css?v=1.0.7" />
<script type="text/javascript" src="fancybox/helpers/jquery.fancybox-thumbs.js?v=1.0.7"></script>
<!-- Add Media helper (this is optional) -->
<script type="text/javascript" src="fancybox/helpers/jquery.fancybox-media.js?v=1.0.6"></script>
<script type="text/javascript">
	$(document).ready(function() {
		/*
		 *  Simple image gallery. Uses default settings
		 */

		$('.fancybox').fancybox();

		/*
		 *  Different effects
		 */

		// Change title type, overlay closing speed
		$(".fancybox-effects-a").fancybox({
			helpers: {
				title : {
					type : 'outside'
				},
				overlay : {
					speedOut : 0
				}
			}
		});

		// Disable opening and closing animations, change title type
		$(".fancybox-effects-b").fancybox({
			openEffect  : 'none',
			closeEffect	: 'none',

			helpers : {
				title : {
					type : 'over'
				}
			}
		});

		// Set custom style, close if clicked, change title type and overlay color
		$(".fancybox-effects-c").fancybox({
			wrapCSS    : 'fancybox-custom',
			closeClick : true,

			openEffect : 'none',

			helpers : {
				title : {
					type : 'inside'
				},
				overlay : {
					css : {
						'background' : 'rgba(238,238,238,0.85)'
					}
				}
			}
		});

		// Remove padding, set opening and closing animations, close if clicked and disable overlay
		$(".fancybox-effects-d").fancybox({
			padding: 0,

			openEffect : 'elastic',
			openSpeed  : 150,

			closeEffect : 'elastic',
			closeSpeed  : 150,

			closeClick : true,

			helpers : {
				overlay : null
			}
		});

		/*
		 *  Button helper. Disable animations, hide close button, change title type and content
		 */

		$('.fancybox-buttons').fancybox({
			openEffect  : 'none',
			closeEffect : 'none',

			prevEffect : 'none',
			nextEffect : 'none',

			closeBtn  : false,

			helpers : {
				title : {
					type : 'inside'
				},
				buttons	: {}
			},

			afterLoad : function() {
				this.title = 'Image ' + (this.index + 1) + ' of ' + this.group.length + (this.title ? ' - ' + this.title : '');
			}
		});


		/*
		 *  Thumbnail helper. Disable animations, hide close button, arrows and slide to next gallery item if clicked
		 */

		$('.fancybox-thumbs').fancybox({
			prevEffect : 'none',
			nextEffect : 'none',

			closeBtn  : false,
			arrows    : false,
			nextClick : true,

			helpers : {
				thumbs : {
					width  : 50,
					height : 50
				}
			}
		});

		/*
		 *  Media helper. Group items, disable animations, hide arrows, enable media and button helpers.
		*/
		$('.fancybox-media')
			.attr('rel', 'media-gallery')
			.fancybox({
				openEffect : 'none',
				closeEffect : 'none',
				prevEffect : 'none',
				nextEffect : 'none',

				arrows : false,
				helpers : {
					media : {},
					buttons : {}
				}
			});

		/*
		 *  Open manually
		 */

		$("#fancybox-manual-a").click(function() {
			$.fancybox.open('1_b.jpg');
		});

		$("#fancybox-manual-b").click(function() {
			$.fancybox.open({
				href : 'iframe.html',
				type : 'iframe',
				padding : 5
			});
		});

		$("#fancybox-manual-c").click(function() {
			$.fancybox.open([
				{
					href : '1_b.jpg',
					title : 'My title'
				}, {
					href : '2_b.jpg',
					title : '2nd title'
				}, {
					href : '3_b.jpg'
				}
			], {
				helpers : {
					thumbs : {
						width: 75,
						height: 50
					}
				}
			});
		});


	});
</script>
<!-- MENU TREE -->
<link rel="stylesheet" href="css/styles.css">
<script src="js/script.js"></script>
<!-- MENU HAMBURGER -->
<link rel="stylesheet" type="text/css" href="css/menu.css" />
<script src="js/hamburgersMenu.js"></script>
<!-- GOOGLE ICONS FONTS -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons"
      rel="stylesheet">
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDwCSZ8kXmgjKhTxjJmGwVoJxs1xIqlUcc"></script>
<link rel="stylesheet" type="text/css" href="css/responsive.css">
</head>
<body>
<?php
include_once("analyticstracking.php");
include "inc/menuHamburger.php";
?>
<header>
	<?php
	include "inc/header.php";
	?>
</header>
<div class="gradientLinear"></div>
<section>
	<div class="contentService">
		<div class="title" style="margin-bottom: 0px;">
			<h2><?php echo $title_news; ?></h2>
		</div>
		<a href="novedades.php" target="_self">
			<div class="btnVolverAtras"><i class="fa fa-angle-left" aria-hidden="true"></i></div>
		</a>
		<a href="javascript:history.back(1)" target="_self">
			<div class="btnVolverAtras"><i class="fa fa-angle-left" aria-hidden="true"></i></div>
		</a>
		<div class="center">
			<div class="contentNotice">
				<div class="titles" id="<?php echo $title_news; ?>">
					<div class="datePrensa" style="margin-top:20px;"><i class="fa fa-calendar-o" aria-hidden="true"></i> <?php echo $dia." ".$mes; ?></div>
				</div>
				<div class="contentGral">
					<p class="pCenter">
						<?php $txt_news=html_entity_decode($txt_news); echo strip_tags($txt_news);?>
					</p>
				</div>
				<div class="floatImgPrensa">
				<?php
					$objImgNews = new News();
					$rsImg = $objImgNews->getImgNews($guid_news);

					while ($rowImg = $rsImg->fetchObject()) {
						$file_uploads = $rowImg->name_imgnews;
						echo "
						<div class=\"imgNotice\">
							<img src=\"../mbpanel/images/news/$file_uploads\" alt=\"$title_news\" width='438'/>
						</div>";
					}
					echo "</div>";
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
</body>
</html>