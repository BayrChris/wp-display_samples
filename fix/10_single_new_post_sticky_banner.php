<?php
	
			/*
		Array 
		
		0 = value
		1 = controller
		2 = inputtype
		3 = CSS ID
		4 = Title of Input
		5 = js_variante
		6 = Style Maßeinheit
		
		*/
		

	
	require '../functions.php';
	//require '../admin.js';
	
		$wpd_insert_basic = array(
			
			'controller'			=> 'Title,Background,Posttitle',
			
		
			'image_1'					=>['https://wp-display.com/wp-content/uploads/mountain_qu.jpg'],
			'post_title_1'				=> ['Mountain Bike'],
			'post_desc_sub_1'			=> ['$ 999.99'],
			'cat_1'						=> ['Category'],
			
			'title'				=> ['Latest arrival: ','Title','text','title','Title','innerHTML'],
			'title_background'	=> ['#714B23','Title','color','title_background','Title background color','style.background'],
			'title_font_size'	=> [11,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#FFFFFF','Title','color','title_color','Title font color','style.color'],
			'title_line_height'	=> [12,'Title','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'title_height'		=> [20,'Title','range','title_height','Title height','style.height',"'px'"],
						
			'bg'					=> ['#d6810c','Background','color','bg','Background color','style.background'],
						
			
			'protitle_font_size'		=> [18,'Producttitle','range','protitle_font_size','Title font size','style.fontSize',"'px'"],
			'protitle_line_height'		=> [18,'Producttitle','range','protitle_line_height','Title line height','style.lineHeight',"'px'"],
			'protitle_font_family' 	=> ['Tahoma, sans-serif','Producttitle','select','protitle_font_family','Title font family','style.fontFamily','Font_family'],
			'protitle_color'			=> ['#ffffff','Producttitle','color','protitle_color','Title font color','style.color'],			
			
		);


		//debug($wpd_insert_basic);
		
	array_walk_recursive($wpd_insert_basic, function(&$v) {
	    if (is_string($v)) {
	        $v = mb_convert_encoding($v, 'UTF-8', 'auto');
	    }
	});
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);		
	
	echo $ser_wpd_insert_basic;
		
		
    $cat_title = 'Pro Category';
    $src_title = 'Stapelbett mit Lenkrollen ';
    $src_image_url = 'https://demo.wsfp.at/wp-content/uploads/2025/05/stapelbett-mit-lenkrollen-150x150.png';
    $src_price = ' €33,90 <br>
inkl. Ust	';


	
		
?>



<?php
	$ident_var = 'poststickysingle';
	$ident = str_shuffle($ident_var).date('H');
	
	?>




<style>
	.wpd_section_container_<?php echo $ident; ?> {
	position: relative !important;
	width: 100%;
	}
	
	
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
	@keyframes slideInFromTop_<?php echo $ident; ?>
	{
	  from {
	    transform: translateY(-200%); 
	    opacity: 0; 
	  }
	  to {
	    transform: translateY(0); 
	    opacity: 1; 
	    transform: rotate(-25deg);
	  }
	}
	
	@keyframes slideInFromLeft_<?php echo $ident; ?>
	{
	  from {
	    transform: translateX(-100%); 
	    opacity: 0; 
	  }
	  to {
	    transform: translateX(0); 
	    opacity: 1; 
	  }
	 } 
	 
	@keyframes slideInFromRight_<?php echo $ident; ?> 
	{
	  0% {
	    transform: translateX(100%); 
	    opacity: 0; 
	  }
	  
	  70% {
	    transform: translateX(50%); 
	    opacity: 0; 
	  }
	  
	  100% {
	    transform: translateX(0); 
	    opacity: 1; 
	  }
	 } 
	 
	  
	@keyframes blinkBeforeAppear_<?php echo $ident; ?> {
	  0% {
	    opacity: 0; 
	  }
	  20% {
	    opacity: 1; 
	  }
	  40% {
	    opacity: 0; 
	  }
	  60% {
	    opacity: 1; 
	  }
	  80% {
	    opacity: 0; 
	  }
	  100% {
	    opacity: 1; 
	  }
	}
	
	@keyframes heartbeat_<?php echo $ident; ?>
	{
	  0%
	  {
	    transform: scale( 0.75 );
	  }
	  20%
	  {
	    transform: scale( 1 );
	  }
	  40%
	  {
	    transform: scale( 0.75 );
	  }
	  60%
	  {
	    transform: scale( 1 );
	  }
	  80%
	  {
	    transform: scale( 0.75 );
	  }
	  100%
	  {
	    transform: scale( 0.75 );
	  }
	}	
		
	.blink_before_appear_<?php echo $ident; ?> {
	  opacity: 0; 
	  animation: blinkBeforeAppear_<?php echo $ident; ?> 2s ease-out forwards; /* Gesamtdauer der Animation: 2 Sekunden */
	}
	
	.slide_in_from_left_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromLeft_<?php echo $ident; ?> 1s ease-out 0.5s forwards; 
	}
	
	.slide_in_from_right_<?php echo $ident; ?> {
		opacity: 0;
		animation: slideInFromRight_<?php echo $ident; ?> 1s ease-out 0.5s forwards;
	}
		
	.slide_in_from_top_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromTop_<?php echo $ident; ?> 2s ease-out 0.5s forwards; 
	}
	
	.heart_beat_<?php echo $ident; ?> {
		animation: heartbeat_<?php echo $ident; ?> 1.3s 5;
	}
	
	.wpd_banner_sticky_close {
		position: absolute;
		background: #666666;
		color: #fff;
		left: -15px;
		top: -20px;
		font-size: 16px;
		z-index: 9999;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 50%;
		line-height: 16px;
		cursor: pointer;
		width: 25px;
		height: 25px;
	}

	.wpd_screen_tablet .wpd_banner_sticky_close {
		left: unset;
		right: 10px;
	}

	.wpd_banner_sticky_container_<?php echo $ident; ?> {
		position: fixed;
		right: 0px;
		top: 20%;

	}
	

	
	.wpd_screen_tablet .wpd_banner_sticky_container_<?php echo $ident; ?> {
		position: fixed;
		right: inherit;
		bottom: 0px;
		top: inherit;
		left: 0px;
		width: 100%;
	}
	
	.wpd_banner_sticky_<?php echo $ident; ?> {
		height: 350px;
		width: 150px;	
		overflow: hidden;
	}
	
	
	.wpd_screen_tablet .wpd_banner_sticky_<?php echo $ident; ?> {
		width: 100%;
		height: 100px;
		overflow: visible;
	}
		
	
	.wpd_10_img  {
		width: 150px;
		height: auto;
	}
	
	.wpd_10_title, .wpd_10_cat_title
	{
		width: 100%;
		padding: 5px;
	}
	
	.wpd_screen_tablet .wpd_10_cat_title {
		display: none;
	}
	
	.wpd_screen_tablet .wpd_banner_sticky_<?php echo $ident; ?> {
		display: flex;
	}
	
	.wpd_screen_tablet .wpd_10_title {
		width: auto;
		padding: 5px;
		position: absolute;
		top: -20px;
	}
	
	.wpd_screen_tablet .wpd_10_img  {
		width: auto	;
		height: 100px;
	}
	
	.wpd_10_post_desc {
		text-align: left !important;
		font-size: 12px; 
		line-height: 14px;
		margin-top: 10px;
		width: 140px;
		height: 60px;
		overflow: hidden;
	}
	
	.wpd_screen_tablet .wpd_10_post_desc {
		position: absolute;
		right: 30px;
		top: 10px;
	}
	
	.wpd_screen_tablet .wpd_10_pro_title, .wpd_screen_tablet .wpd_10_desc_bg, .wpd_screen_tablet .wpd_10_pro_price {
		width: 100% !important;
	}
	
	.wpd_screen_tablet .wpd_10_pro_price {
		margin-top: 10px !important;
	}
	
	.wpd_screen_mobile .wpd_10_post_desc {
		display: none;
	}
	
	.wpd_banner_sticky_container_<?php echo $ident; ?>.wpd_10_no {
		display: none !important;
	}
	
	.wpd_preview_end_row .wpd_banner_sticky_container_<?php echo $ident; ?>, .wpd_preview_end_row .wpd_screen_tablet .wpd_banner_sticky_container_<?php echo $ident; ?> {
		position: absolute;
	}	
		
</style>

<div id="wpd_banner_sticky_row_<?php echo $ident; ?>">
	<div class="wpd_banner_sticky_container_<?php echo $ident; ?>" id="wpd_banner_sticky_container_<?php echo $ident; ?>">
		<div class="wpd_banner_sticky_close  slide_in_from_right_<?php echo $ident; ?>" id="wpd_banner_sticky_close_<?php echo $ident; ?>" onclick="wpd_10_close_<?php echo $ident; ?>()">✘</div>	
		
		<div class="wpd_banner_sticky_<?php echo $ident; ?> slide_in_from_right_<?php echo $ident; ?>" id="Background_PREVIEW" 
			style="
				background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 				
					">
						
			<div id="Title_PREVIEW"  class="wpd_10_title"
				style="
					font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
					background: <?php echo $wpd_insert_basic["title_background"][0];?> !important;
					color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
					font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
					line-height: <?php echo $wpd_insert_basic["title_line_height"][0];?>px !important;
					text-align: left !important;
					">
					
					
					<?php echo $wpd_insert_basic["title"][0]; ?>
			</div>
					
					
					
			
			<img class="wpd_10_img" src="<?php echo $wpd_insert_basic["image_1"][0]; ?>" id="Image_PREVIEW" />

			
			<div class="wpd_10_desc_bg"
				style="
					padding: 10px;
					width: 150px;
				";>
					
				<div id="Producttitle_PREVIEW"
					
					 class="wpd_10_pro_title" 
						style="
							color: <?php echo $wpd_insert_basic["protitle_color"][0];?> !important;
							font-family: <?php echo $wpd_insert_basic["protitle_font_family"][0];?> !important;
							text-align: left !important;
							font-size: <?php echo $wpd_insert_basic["protitle_font_size"][0];?>px !important; 
							line-height: <?php echo $wpd_insert_basic["protitle_line_height"][0];?>px !important;
							width: 140px;
							
							">
							
							
					<?php echo $wpd_insert_basic["post_title_1"][0]; ?>
								
				</div>	
				
				
				<div id="Postdescriptionsub_PREVIEW"
					 class="wpd_10_pro_price" 
						style="
							color: <?php echo $wpd_insert_basic["protitle_color"][0];?> !important;
							font-family: <?php echo $wpd_insert_basic["protitle_font_family"][0];?> !important;
							text-align: left !important;
							font-size: 16px !important; 
							line-height: 18px !important;
							margin-top: 30px;
							width: 140px;
							">
							
							
					<?php echo $wpd_insert_basic["post_desc_sub_1"][0]; ?>
					
				</div>	
			</div>
			
			<div  class="wpd_10_cat_title slide_in_from_right_<?php echo $ident; ?>"
				style="
					font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
					background: <?php echo $wpd_insert_basic["title_background"][0];?> !important;
					color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
					font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
					line-height: <?php echo $wpd_insert_basic["title_line_height"][0];?>px !important;
					text-align: left !important;
					padding: 5px;
					">
					
					<?php echo $wpd_insert_basic["cat_1"][0]; ?>
					
			</div>
						
				
			<?php
				if(!empty($wpd_insert_basic["link_1"][0]))
				{
					?>
						<div class="wpd_overlay"><a href="	<?php echo $wpd_insert_basic["link_1"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
					<?php
				}
			?>	
			
		</div>
		
			
	</div>
</div>


<script>
	
 
 const targetDiv = document.getElementById('wpd_banner_sticky_row_<?php echo $ident; ?>');
    

    function checkWidthAndToggleClass() {
      const width = targetDiv.getBoundingClientRect().width;
      if (width < 375) {
        targetDiv.classList.add("wpd_screen_mobile");
      } else {
        targetDiv.classList.remove("wpd_screen_mobile");
      }
      
      if (width < 650) {
        targetDiv.classList.add("wpd_screen_tablet");
      } else {
        targetDiv.classList.remove("wpd_screen_tablet");
      }

    }

    window.addEventListener('resize', checkWidthAndToggleClass);
    window.addEventListener('load', checkWidthAndToggleClass);

    const resizeObserver = new ResizeObserver(() => {
      checkWidthAndToggleClass();
    });

    resizeObserver.observe(targetDiv);
    
    
 function wpd_10_close_<?php echo $ident; ?>()
 {
	document.getElementById('wpd_banner_sticky_container_<?php echo $ident; ?>').classList.add("wpd_10_no");
 } 
    
      
  </script>

