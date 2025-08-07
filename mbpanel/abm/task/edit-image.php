<?php
session_start();
include "../../get/getAccess.php";
include "../../functions/limpiaPost.php";
include "../../class/News.class.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="robots" content="NOINDEX,NOFOLLOW,NOARCHIVE,NOODP,NOSNIPPET">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?php echo $_SESSION["path"]; ?>images/favicon.png">
    <title>MB Panel by InfoTech Sistemas</title>
    <!-- Bootstrap core CSS -->

    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <link href="../../fonts/css/font-awesome.min.css" rel="stylesheet">
    <link href="../../css/animate.min.css" rel="stylesheet">

     <!-- editor -->
    <link href="http://netdna.bootstrapcdn.com/font-awesome/3.0.2/css/font-awesome.css" rel="stylesheet">
    <link href="../../css/editor/external/google-code-prettify/prettify.css" rel="stylesheet">
    <link href="../../css/editor/index.css" rel="stylesheet">

    <!-- select2 -->
    <link href="../../css/select/select2.min.css" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="../../css/switchery/switchery.min.css" />
    <!-- Custom styling plus plugins -->
    <link href="../../css/custom.css" rel="stylesheet">
    <link href="../../css/icheck/flat/green.css" rel="stylesheet">
    <link href="../../css/datatables/tools/css/dataTables.tableTools.css" rel="stylesheet">
    <link href="../../css/dropzone.css" rel="stylesheet">

    <script src="../../js/jquery.min.js"></script>

    <!--[if lt IE 9]>
        <script src="../assets/js/ie8-responsive-file-warning.js"></script>
        <![endif]-->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
<script src="../../js/ajax.js"></script>
<script type="text/javascript">
    
    function submitSearch() {
        document.formSearch.submit();
    }

    var xhr=null;

    function setUser(idCustomer,ApeyNom,userCustomer,passCustomer) {
        document.getElementById('nameCustomers').innerHTML = ApeyNom;
        document.getElementById('idCustomer').value = idCustomer;
        document.getElementById('email').value = userCustomer;
        document.getElementById('password').value = "";
    }

    function editCustomer() {
        var agree=confirm("Esta seguro que desea editar este Usuario");
        if (agree) {
            var cargando=document.getElementById('cargando');
            cargando.innerHTML="ACTUALIZANDO USUARIO&nbsp;&nbsp;<i class='fa fa-refresh fa-spin'></i>";
            cargando.style.display = "block";
            xhr=getXHR();
            var id = document.getElementById('idCustomer').value;
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;

            xhr.open('GET','ajax/editCustomer.php?idCust='+id+'&emailCust='+email+'&passCust='+password);
            xhr.onreadystatechange=callback; //cuando cambie la propiedad readychanged llama a callback
            xhr.send();
        }
        else
        {
            return false ;
        }
    }

    function callback(){
        if (xhr.readyState==4){ //ver pag. 35
            if(xhr.status==200){
                //alert(xhr.responseText);
                window.setTimeout('msgFinalizarPed()', 5000);
                var cargando=document.getElementById('cargando'); 
                cargando.style.display = "block";
                cargando.innerHTML="USUARIO ACTUALIZADO CON EXITO&nbsp;&nbsp;<i class='fa fa-check-circle'></i>";
                window.setTimeout(location.href="index.php", 20000);
            }
        }
    }
</script>
<script src="../../js/submitMsg.js"></script>
<script type="text/javascript">
    function submitNews() {
        //alert('Noticia Ingresada con exito');
        var cargando=document.getElementById('cargando');
        cargando.innerHTML="NOTICIA INGRESADA CON EXITO&nbsp;&nbsp;<i class='fa fa-check-circle'></i>";
        cargando.style.display = "block";
        window.setTimeout('cargando.style.display = "none";', 5000);
        location.href='alta.php';
    }
</script>
</head>
<body class="nav-md">
<!-- MSG CARGANDO -->
<div id="cargando"></div>
<div class="msgerror" id="msgerror"></div>
<!-- ========= -->
    <div class="container body">


        <div class="main_container">

            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">

                    <div class="navbar nav_title" style="border: 0;">
                        <?php
                        include "../../inc/dateItSistemas.php";
                        ?>
                    </div>
                    <div class="clearfix"></div>

                    <!-- menu prile quick info -->
                    <div class="profile">
                        <?php
                        include "../../inc/profile.php";
                        ?>
                    </div>
                    <!-- /menu prile quick info -->

                    <br />

                    <!-- sidebar menu -->
                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                        <?php
                        include "../../inc/menu.php";
                        ?>
                    </div>
                    <!-- /sidebar menu -->

                    <!-- /menu footer buttons -->
                    <div class="sidebar-footer hidden-small">
                        <?php
                        include "../../inc/iconFooter.php";
                        ?>
                    </div>
                    <!-- /menu footer buttons -->
                </div>
            </div>

            <!-- top navigation -->
            <div class="top_nav">
                <?php
                include "../../inc/topNav.php";
                ?>
            </div>
            <!-- /top navigation -->


            <!-- page content -->
                <div class="right_col" role="main">
                    <?php
                    include "inc/editImage.php";
                    ?>
                </div>
                <!-- footer content -->

                <footer style="position:fixed; bottom:0px; right:0px;">
                    <?php 
                    include "../../inc/footer.php";
                    ?>
                </footer>
                <!-- /footer content -->
            </div>
            <!-- /page content -->

        </div>

    </div>

    <div id="custom_notifications" class="custom-notifications dsp_none">
        <ul class="list-unstyled notifications clearfix" data-tabbed_notifications="notif-group">
        </ul>
        <div class="clearfix"></div>
        <div id="notif-group" class="tabbed_notifications"></div>
    </div>

    <script src="../../js/bootstrap.min.js"></script>

   <!-- chart js -->
        <script src="../../js/chartjs/chart.min.js"></script>
        <!-- bootstrap progress js -->
        <script src="../../js/progressbar/bootstrap-progressbar.min.js"></script>
        <script src="../../js/nicescroll/jquery.nicescroll.min.js"></script>
        <!-- icheck -->
        <script src="../../js/icheck/icheck.min.js"></script>

        <!-- tags -->
        <script src="../../js/tags/jquery.tagsinput.min.js"></script>
        <!-- switchery -->
        <script src="../../js/switchery/switchery.min.js"></script>
        <!-- daterangepicker -->
        <script type="text/javascript" src="../../js/moment.min2.js"></script>
        <script type="text/javascript" src="../../js/datepicker/daterangepicker.js"></script>
        <!-- richtext editor -->
        <script src="../../js/editor/bootstrap-wysiwyg.js"></script>
        <script src="../../js/editor/external/jquery.hotkeys.js"></script>
        <script src="../../js/editor/external/google-code-prettify/prettify.js"></script>
        <!-- select2 -->
        <script src="../../js/select/select2.full.js"></script>
        <!-- form validation -->
        <script type="text/javascript" src="../../js/parsley/parsley.min.js"></script>
        <!-- textarea resize -->
        <script src="../../js/textarea/autosize.min.js"></script>
        <script>
            autosize($('.resizable_textarea'));
        </script>
        <!-- Autocomplete -->
        <script type="text/javascript" src="../../js/autocomplete/countries.js"></script>
        <script src="../../js/autocomplete/jquery.autocomplete.js"></script>
        <script type="text/javascript">
            $(function () {
                'use strict';
                var countriesArray = $.map(countries, function (value, key) {
                    return {
                        value: value,
                        data: key
                    };
                });
                // Initialize autocomplete with custom appendTo:
                $('#autocomplete-custom-append').autocomplete({
                    lookup: countriesArray,
                    appendTo: '#autocomplete-container'
                });
            });
        </script>
        <script src="../../js/custom.js"></script>


        <!-- select2 -->
        <script>
            $(document).ready(function () {
                $(".select2_single").select2({
                    placeholder: "Select a state",
                    allowClear: true
                });
                $(".select2_group").select2({});
                $(".select2_multiple").select2({
                    maximumSelectionLength: 4,
                    placeholder: "With Max Selection limit 4",
                    allowClear: true
                });
            });
        </script>
        <!-- /select2 -->
        <!-- input tags -->
        <script>
            function onAddTag(tag) {
                alert("Added a tag: " + tag);
            }

            function onRemoveTag(tag) {
                alert("Removed a tag: " + tag);
            }

            function onChangeTag(input, tag) {
                alert("Changed a tag: " + tag);
            }

            $(function () {
                $('#tags_1').tagsInput({
                    width: 'auto'
                });
            });
        </script>
        <!-- /input tags -->
        <!-- form validation -->
        <script type="text/javascript">
            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form .btn').on('click', function () {
                    $('#demo-form').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });

            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form2 .btn').on('click', function () {
                    $('#demo-form2').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form2').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });
            try {
                hljs.initHighlightingOnLoad();
            } catch (err) {}
        </script>
        <!-- /form validation -->
        <!-- editor -->
        <script>

            $(document).ready(function () {
                $('.xcxc').on('keyup', function () {
                    $('#descr').val($('#editor').html());
                });
            });

            $(function () {
                function initToolbarBootstrapBindings() {
                    var fonts = ['Serif', 'Sans', 'Arial', 'Arial Black', 'Courier',
                'Courier New', 'Comic Sans MS', 'Helvetica', 'Impact', 'Lucida Grande', 'Lucida Sans', 'Tahoma', 'Times',
                'Times New Roman', 'Verdana'],
                        fontTarget = $('[title=Font]').siblings('.dropdown-menu');
                    $.each(fonts, function (idx, fontName) {
                        fontTarget.append($('<li><a data-edit="fontName ' + fontName + '" style="font-family:\'' + fontName + '\'">' + fontName + '</a></li>'));
                    });
                    $('a[title]').tooltip({
                        container: 'body'
                    });
                    $('.dropdown-menu input').click(function () {
                            return false;
                        })
                        .change(function () {
                            $(this).parent('.dropdown-menu').siblings('.dropdown-toggle').dropdown('toggle');
                        })
                        .keydown('esc', function () {
                            this.value = '';
                            $(this).change();
                        });

                    $('[data-role=magic-overlay]').each(function () {
                        var overlay = $(this),
                            target = $(overlay.data('target'));
                        overlay.css('opacity', 0).css('position', 'absolute').offset(target.offset()).width(target.outerWidth()).height(target.outerHeight());
                    });
                    if ("onwebkitspeechchange" in document.createElement("input")) {
                        var editorOffset = $('#editor').offset();
                        $('#voiceBtn').css('position', 'absolute').offset({
                            top: editorOffset.top,
                            left: editorOffset.left + $('#editor').innerWidth() - 35
                        });
                    } else {
                        $('#voiceBtn').hide();
                    }
                };

                function showErrorAlert(reason, detail) {
                    var msg = '';
                    if (reason === 'unsupported-file-type') {
                        msg = "Unsupported format " + detail;
                    } else {
                        console.log("error uploading file", reason, detail);
                    }
                    $('<div class="alert"> <button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong>File upload error</strong> ' + msg + ' </div>').prependTo('#alerts');
                };
                initToolbarBootstrapBindings();
                $('#editor').wysiwyg({
                    fileUploadError: showErrorAlert
                });
                window.prettyPrint && prettyPrint();
            });
        </script>
        <!-- /editor -->
        <!-- dropzone -->
        <script src="../../js/dropzone/dropzone.js"></script>
        <script type="text/javascript">
        $(document).ready(function()
        {
            Dropzone.autoDiscover = false;
            $("#dropzone").dropzone({
                url: "upload.php",
                addRemoveLinks: true,
                maxFileSize: 1,
                dictResponseError: "Ha ocurrido un error en el server",
                acceptedFiles: 'image/*,.jpeg,.jpg,.png,.gif,.JPEG,.JPG,.PNG,.GIF,.rar,application/pdf,.psd',
                complete: function(file)
                {
                    if(file.status == "success")
                    {
                        //alert("El siguiente archivo ha subido correctamente: " + file.name);
                    }
                },
                error: function(file)
                {
                    alert("Error subiendo el archivo " + file.name);
                },
                removedfile: function(file, serverFileName)
                {
                    var name = file.name;
                    //alert(name);
                    $.ajax({
                        type: "GET",
                        url: "upload.php?delete=true",
                        data: "filename="+name,
                        success: function(data)
                        {
                            var json = JSON.parse(data);
                            if(json.res == true)
                            {
                                var element;
                                (element = file.previewElement) != null ? 
                                element.parentNode.removeChild(file.previewElement) : 
                                false;
                                //alert("El elemento fué eliminado: " + name); 
                            }
                        }
                    });
                }
            });
        });
        </script>
</body>

</html>
