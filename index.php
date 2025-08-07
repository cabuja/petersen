<!DOCTYPE html>
<html lang="es-AR">
<head>
	<title>Alberto Petersen</title>
	<link rel="shortcut icon" href="http://albertopetersen.com.ar/images/favicon.png">
	<meta name="google-site-verification" content="Nl9yXFR_SZSkwgTSA0mZPl2PregsVPETU3wiAiKoLhU" />
	<meta charset="utf-8">
	<meta name="Subject" content="InfoTech Sistemas">
	<meta name="Keywords" content="Guantes de vuelo, campera de vuelo, buzo de vuelo, Herramientas aeronáuticas, estructurales, neumáticas, de corte y diagnostico,  Indumentaria tácticas de despliegue rápido, shelter,  Representantes STAHLWILLE, USATCO, PAN AMERICAN,equipo tactico militar "/>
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
	<link rel="stylesheet" type="text/css" href="css/products.css">
	<link rel="stylesheet" type="text/css" href="css/news.css">
	<!-- ICON FONTS -->
<link rel="stylesheet" href="css/font-awesome.min.css">
<!-- MATERIELIZE CSS -->
<!-- Compiled and minified CSS -->
  <link rel="stylesheet" href="css/materialize.css">
<!-- SLIDER -->
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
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
<script type="text/javascript">
$( function() {
    var targets = $('.mbt-hover'),
        target  = false,
        tooltip = $('.mbt-tooltip'),
        title   = false;
 
    targets.bind( 'mouseenter', function()
    {
        target  = $( this );
        tip     = target.children('.mbt-tooltip');
        tooltip = $( '<div id="tooltip"></div>' );
 
        if( !tip || tip == '' )
            return false;
        
        //target.remove('.mbt-tooltip');
        //target.removeAttr( 'title' );
        tooltip.css( 'opacity', 0 )
               
               .html( tip.clone().show() )

               .appendTo( 'body' );
 
        var init_tooltip = function()
        {
            if( $( window ).width() < tooltip.outerWidth() * 1.5 )
                tooltip.css( 'max-width', $( window ).width() / 2 );
            else
                tooltip.css( 'max-width', 340 );
 
            var pos_left = target.offset().left + ( target.outerWidth() / 2 ) - ( tooltip.outerWidth() / 2 ),
                pos_top  = target.offset().top - tooltip.outerHeight() - 20;
 
            if( pos_left < 0 )
            {
                pos_left = target.offset().left + target.outerWidth() / 2 - 20;
                tooltip.addClass( 'left' );
            }
            else
                tooltip.removeClass( 'left' );
 
            if( pos_left + tooltip.outerWidth() > $( window ).width() )
            {
                pos_left = target.offset().left - tooltip.outerWidth() + target.outerWidth() / 2 + 20;
                tooltip.addClass( 'right' );
            }
            else
                tooltip.removeClass( 'right' );
 
            if( pos_top < 0 )
            {
                var pos_top  = target.offset().top + target.outerHeight();
                tooltip.addClass( 'top' );
            }
            else
                tooltip.removeClass( 'top' );
 
            tooltip.css( { left: pos_left, top: pos_top } )
                   .animate( { top: '+=10', opacity: 1 }, 50 );
        };
 
        init_tooltip();
        $( window ).resize( init_tooltip );

 
       var remove_tooltip = function()
        {
            tooltip.animate( { top: '-=10', opacity: 0 }, 300, function()
            {
                $( this ).remove();
            });

            target.children('.mbt-tooltip', tip);

        };
        
        //**** ISSUE AREA ****//
        target.bind( 'mouseleave', remove_tooltip );
        tooltip.bind( 'click', remove_tooltip );
    });
});
</script>
<!-- MENU HAMBURGER -->
<link rel="stylesheet" type="text/css" href="css/menu.css" />
<script src="js/hamburgersMenu.js"></script>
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
<header>
	<?php
	include "inc/header.php";
	?>
</header>
<section>
	<?php include "inc/slide.php"; ?>
</section>
<div class="gradientLinear"></div>
<?php
include "class/News.class.php";
$objNews = new News();
$rs = $objNews->getNews();

while ($row = $rs->fetchObject()) {
	$guid_news = $row->newsId_news;
	$since_news = $row->since_news;
	$until_news = $row->until_news;
	$date=date("Y-m-d");
	if ($date>=$since_news AND $date<=$until_news) {
		$date_news = $row->fecha_news;
		$title_news = ucwords(strtolower($row->name_news));
		$title_news=$title_news;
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
	?>
	<div class="contentNotice">
		<div class="titles" id="<?php echo $title_news; ?>">
			<div class="datePrensa" style="margin-top:20px;"><i class="fa fa-calendar-o" aria-hidden="true"></i> <?php echo $dia." ".$mes; ?></div>
			<div class="titlePrensa" style="margin-top:20px;">
				<h2><?php echo "<a href='detalle.php?id=$guid_news' target='_self' style=\"color:#FF1744; font-weight: 700 !important;\">".$title_news."</a>"; ?></h2>
			</div>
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
		}
	?>
	</div>
<?php
	}
?>
<section>
	<div class="center">
		<div class="contentProducts">
			<?php
				include "get/productsHome.php";
			?>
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