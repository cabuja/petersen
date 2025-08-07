<?php
$objNews = new News();
$rs = $objNews->getPagesNews();

$paginaActual = $objNews->paginaActual;
$cantPaginas = $objNews->cantPaginas;
$regsPorPagina = $objNews->regsPorPagina;

while ($row = $rs->fetchObject()) {
	$guid_news = $row->newsId_news;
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
			<h2><?php echo "<a href='detalle.php?id=$guid_news' target='_self'>".$title_news."</a>"; ?></h2>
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