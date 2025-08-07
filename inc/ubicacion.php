<div class="contentPage">
	<div class="titlePage"><h2>Ubicaci&oacute;n</h2></div>
	<script type="text/javascript">
	var contentString = '<b>Alberto Petersen</b><br>Tte. Aviador Matienzo 212 El Palomar, Bs.As.';

	  var infowindow = new google.maps.InfoWindow({
	    content: contentString
	  });

	var image = {
		url: 'images/pinMaps.png',
		// This marker is 20 pixels wide by 32 pixels high.
		size: new google.maps.Size(168, 90),
		// The origin for this image is (0, 0).
		origin: new google.maps.Point(0, 0),
		// The anchor for this image is the base of the flagpole at (0, 32).
		anchor: new google.maps.Point(0, 32)
	};

	function initialize() {

    var coordenadas = new google.maps.LatLng(-34.605600, -58.598849);
 
    var colores = [
        {
          featureType: "all",
          elementType: "all",
          stylers: [
            { saturation: -100 }
          ]
        }
    ];
 
    var opciones = {
        zoom: 16,
        center: coordenadas,
		scrollwheel: false,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    };
 
    var mapa = new google.maps.Map(document.getElementById('mi-mapa'), opciones);
 
    var estilo = new google.maps.StyledMapType(colores);
    mapa.mapTypes.set('mapa-bn', estilo);
    mapa.setMapTypeId('mapa-bn');
 
    var marcador = new google.maps.Marker({
        position: coordenadas,
        icon: image,
        map: mapa
    });
	marcador.addListener('click', function() {
		infowindow.open(mapa, marcador);
	});
}
 
google.maps.event.addDomListener(window, 'load', initialize);
</script>
<div id="mi-mapa"></div>
</div>
<div class="addressPage"><p>Tte. Aviador Matienzo 212 El Palomar, Bs.As.</p></div>