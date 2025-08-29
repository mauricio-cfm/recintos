<script type="text/javascript">
$(document).ready(function(){
	function getUrlVars() {
	    var vars = {};
	    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi, function(m,key,value) {
	        vars[key] = value;
	    });
	    return vars;
	}
	
	var region = getUrlVars()["region"];
	var recinto = getUrlVars()["recinto"];
	
	
	if(region == undefined && recinto == undefined ){
		setTimeout("alerta()",100);
	} else {
		var rec = "http://interactivos.museodelamemoria.cl/recintos/?p="+recinto;
		var carga2 = rec;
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
		console.log('single interno');
		var newid = '.region li a#'+carga2+'';
		$('.memorial li').css("background-color","#464646");
		$('.memorial li').css("color","#BFBFBF");
		//document.getElementById(carga2).style.backgroundColor = "#009ca6";
		//document.getElementById(carga2).style.color = "#FFF";
		console.log('single');
	}
}); 

function alerta(){
	$(".primero").trigger("click");
}
</script>

<?php is_tag(); ?>
 <?php if (have_posts()) : ?>

  <?php $post = $posts[1000]; // ?>
  
  <?php $i=0; ?>

 <?php while (have_posts()) : the_post(); ?>
 
 	<ul class='memorial'>
		 <?php if($i==0) { ?>
		 	<li class="memorialdetalle primero" id="<?php the_permalink(); ?>"><?php the_title(); ?></li>
		 <?php $i++; } else { ?>
		 	<li class="memorialdetalle" id="<?php the_permalink(); ?>"><?php the_title(); ?></li>
		 <?php } ?>
	 </ul>

 <?php endwhile; ?>
 
 <?php else : ?>

 <div class="noMemorial">
</div><!-- /noFoto -->
<?php endif; ?>

<script>
	$(".memorialdetalle").click(function(e) {
		
		var carga2 = $(this).attr("id");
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
		
		$('.memorial li').css("background-color","#464646");
		$('.memorial li').css("color","#BFBFBF");
		
	});
			
</script>