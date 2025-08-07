var xhr=null;
function getListProducts(search,cat,page){
    xhr=getXHR();
    //alert(search);
    if (search=="this.value") {
    	var search=document.getElementById("search").value;
    }

    if (search==undefined) {
    	search="";
    }
    if (cat==undefined) {
    	cat="";
    }
    if (search!="") {
    	valueNameFilter=document.getElementById("valueNameFilter");
    	valueNameFilter.innerHTML="<i class='fa fa-search' aria-hidden='true'></i> B&uacute;squeda <i class='fa fa-angle-right' aria-hidden='true'></i> "+search;
    }
    else {
    	valueNameFilter=document.getElementById("valueNameFilter");
    	valueNameFilter.innerHTML="";
    }
    //alert(search+cat+page);

    xhr.open('GET','ajax/ajaxGetListProducts.php?search='+search+'&cat='+cat+"&page="+page);
    document.getElementById('search').value = "";
    document.getElementById("search").focus();
    xhr.onreadystatechange=callbackList; //cuando sscambie la propiedad readychanged llama a callback
    xhr.send(search);
}

function callbackList(search){
	if(xhr.readyState==1)
	{
	    //var cargando=document.getElementById('cargando');
	    //cargando.style.display = "block";
	    //contenedor.style.background = "url('../Imagenes/espera.gif') no-repeat center";
	} else {
		if (xhr.readyState==4) { // Readystate 4 significa que ya acabó de cargarlo
		    //var cargando=document.getElementById('cargando');
		        //cargando.style.display = "none";
		    if(xhr.status==200){
		    	var listAjax=document.getElementById('list');
                listAjax.innerHTML=xhr.responseText;
            }
        }
    }
}

function submitForm() {
    document.form.submit();
}

function confirmDelete(productId) {
    var agree=confirm("Esta seguro de eliminar el producto?");
    if (agree) {
        xhr=getXHR();
        xhr.open('GET','ajax/ajaxDelProduct.php?productId='+productId);
        document.getElementById("search").focus();
        message=document.getElementById("message").style;
        txtMessage=document.getElementById("txtMessage");

        txtMessage.innerHTML="PRODUCTO ELIMINADO CON EXITO&nbsp;&nbsp;<i class='fa fa-trash-o'></i>";
        message.display = "block";
        message.backgroundColor = "#FF1744";
        window.setTimeout('message.display = "none";', 5000);


        xhr.onreadystatechange=callbackList; //cuando sscambie la propiedad readychanged llama a callback
        xhr.send();
    }
    else
    {
        return false;
    }
}