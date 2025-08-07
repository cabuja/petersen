function getXHR() {
	if (window.XMLHttpRequest){//activex para todos los navegadores menos explorer
		xhr=new XMLHttpRequest();
	}else if(window.ActiveXObject){
		xhr=new ActiveXObject("Microsoft.XMLHTTP");
	}
	return xhr;
}	