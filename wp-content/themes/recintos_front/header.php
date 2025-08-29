<!doctype html>
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
	
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-74033176-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-74033176-1');
</script>	
	
		
	
	
	<meta charset="utf-8">
	<title><?php
	/*
	 * Print the <title> tag based on what is being viewed.
	 */
	global $page, $paged;

	wp_title( '|', true, 'right' );

	
	?>Museo de la Memoria</title>
    <link rel="shortcut icon" href="https://intranet.museodelamemoria.cl/images/favicon-96x96.png" />
	<meta name="description" content="">
	<meta name="author" content="">

	<meta name="viewport" content="width=device-width">
    
	<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_url'); ?>/css/estilo.css">
    <link href='https://fonts.googleapis.com/css?family=Ruda:400,700,900&subset=latin,latin-ext' rel='stylesheet' type='text/css'>
     	
    <script src="https://code.jquery.com/jquery-1.8.2.js"></script>
	<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/jquery.js"></script>
    <script type="text/javascript" src=	"http://memoriaaudiovisual.cl/wp-content/themes/memoria_audiovisual_front/js/slides.min.jquery.js"></script> 
    <script>
		var contador = 0;
		var retorno = 0;
		var mapa = $(".mapa iframe").attr("src");
		jQuery(document).ready(function(){
			
			function getUrlVars() {
			    var vars = {};
			    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi, function(m,key,value) {
			        vars[key] = value;
			    });
			    return vars;
			}
			
			var region = getUrlVars()["region"];
			var recinto = getUrlVars()["recinto"];
			
			
			if(region !== undefined && recinto !== undefined ){
				region = "http://interactivos.museodelamemoria.cl/recintos/?cat="+region;
				recinto = "http://interactivos.museodelamemoria.cl/recintos/?p="+recinto;
				console.log('region: ' + region + " - recinto: " + recinto);
				cargarRegion(region);
				cargarRecinto(recinto);
			}
		
			$(".region a").click(function(e) {
				cargarRegion($(this).attr("id"));
				//console.log($(this).attr("id"));
			});
			$(".memorialdetalle").click(function(e) {
				cargarRecinto($(this).attr("id"));
			});
			
			function cargarRegion(id){
				var carga = id;
				//console.log('Listado recintos');
				$.ajax({
					url: carga,
					success: function(data){
					$('.listaMemoriales').html(data);
					$('.detalleMemorial').html('');
					//$('.detalleMemorial').css('display','none');
					$('#slides').slides({
						preload: true,
						play: 5000,
						pause: 2500,
						generateNextPrev: true
					});
					}
				})
				var newid = '.region li a#'+carga+'';
				var newtitle = document.getElementById(carga).title;
				$('.mapaPais img').replaceWith('<img class="m01 map" src="https://interactivos.museodelamemoria.cl/recintos/wp-content/themes/recintos_front/mapa/'+newtitle+'.png" />');
				$('.region li a').css("color","#FFF");
				document.getElementById(carga).style.color = "#009ca6";
				$('.intro').css("display","none");
			}
			
			function cargarRecinto(id){
				//console.log('listado single');
				var carga2 = id;
				//alert(carga2)
				$.ajax({
					url: carga2,
					success: function(data){
					$('.detalleMemorial').html(data);
					$('#slides').slides({
						preload: true,
						play: 5000,
						pause: 2500,
						generateNextPrev: true
					});
					}
				})
				var newid = '.region li a#'+carga2+'';
				$('.memorial li').css("background-color","#464646");
				$('.memorial li').css("color","#BFBFBF");
				//document.getElementById(carga2).style.backgroundColor = "red";
				//document.getElementById(carga2).style.color = "#FFF";
				console.log('single');
			}
			
			$('.contactoabre').click(function(){
		        $('.contactoContenedor').slideDown('400');
				$('.contactoCaja').delay('600').fadeIn("slow");
				$('.cerrar').delay('1000').fadeIn("slow");
		    })
				
			$('.cerrar').click(function(){
				$('.contactoCaja').fadeOut("fast");
				$('.cerrar').fadeOut("fast");
		        $('.contactoContenedor').delay('200').fadeOut("fast");
		    })
				
			$('.memorial li').live("click",function(){   
				$('.memorial li').css("background-color","#464646");
				$('.memorial li').css("color","#BFBFBF");
				$(this).css("background-color","#009ca6");
				$(this).css("color","#FFF");
				
			})
				
			/*
			$('.region li a').click(function(){  
				$('.mapaPais img').replaceWith('<img class="m01 map" src="<?php bloginfo('template_url'); ?>/mapa/'+$(this).attr('title')+'.png" />');
				$('.region li a').css("color","#FFF");
				$(this).css("color","#009ca6");
				$('.intro').css("display","none");
			})
			*/
		
		});
	</script>
</head>