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
		

	
	require 'functions.php';


		$wpd_insert_basic = array(
			
		'controller'			=> 'Link,Background,Title,Image,Logo,Logo-Background,Post-Content,Post-Title,Post-Description-Sub',

			'image_1'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_1'				=> ['Home trainer'],
			'post_desc_sub_1'			=> ['$ 249.0'],
			'link_1'					=> ['#'],
			
			'image_2'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_2'				=> ['Top row machine'],
			'post_desc_sub_2'			=> ['$ 1 499.0'],
			'link_2'					=> ['#'],
			
			'image_3'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_3'				=> ['High quality dumbbells'],
			'post_desc_sub_3'			=> ['$ 49.9'],
			'link_3'					=> ['#'],
			
			'width'	 				=> 728,
			'height'				=> [150,'Background','range','bg_height','Banner height','style.height',"'px'"],
			
			
			
			'link'					=> ['','Link','url','link','Landingpage'],
			
			'bg'					=> ['#ffa800','Background','color','bg','Background color','style.background'],
			
			'title'					=> ['MY SHOP','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [20,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'		=> ['#ffa800','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'		=> [22,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'		=> [20,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'			=> [10,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'		=> [16,'Title','range','title_line_height','Title line height','style.lineHeight'],
			'title_width'			=> [80,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_animation'		=> ['heart_beat','Title','select','title_animation','Title animation','',''],
			

			'image_size'			=> [325,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_width'			=> [180],
			'image_height'			=> [180,'Image','range','image_height','Image height','style.height',"'px'"],
			
			'post_bg'				=> ['#000000','Post-Content','color','post_bg','Post Background color','style.background'],
			'post_bg_height'		=> [80,'Post-Content','range','post_bg_height','Post Background height','style.height',"'px'"],
			'post_bg_width'			=> [180,'Post-Content','range','post_bg_width','Post Background width','style.width',"'px'"],
			'post_bg_opacity'		=> [0.8,'Post-Content','range','post_bg_opacity','Post opacity','style.opacity'],
			'post_bg_margin_hor'	=> [0,'Post-Content','range','post_bg_margin_hor','Post Background horizontal margin','style.marginLeft',"'px'"],
			'post_bg_margin_ver'	=> [110,'Post-Content','range','post_bg_margin_ver','Post Background vertical margin','style.marginTop',"'px'"],
			

			'post_title_font_size'	=> [14,'Post-Title','range','post_title_font_size','Title font size','style.fontSize',"'px'"],
			'post_title_font_family' => ['Tahoma, sans-serif','Post-Content','select','post_title_font_family','Title font family','style.fontFamily','Font_family'],
			'post_title_color'		=> ['#ffffff','Post-Title','color','post_title_color','Title font color','style.color'],
			'post_title_margin_hor'	=> [10,'Post-Title','range','post_title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'post_title_margin_ver'	=> [1,'Post-Title','range','post_title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
						
			'post_desc_sub_font_size'	=> [10,'Post-Description-Sub','range','post_desc_sub_font_size','Desc 2 font size','style.fontSize',"'px'"],
			'post_desc_sub_margin_hor'	=> [10,'Post-Description-Sub','range','post_desc_sub_margin_hor','Desc 2 horizontal margin','style.marginLeft',"'px'"],
			'post_desc_sub_margin_ver'	=> [21,'Post-Description-Sub','range','post_desc_sub_margin_ver','Desc 2 vertical margin','style.marginTop',"'px'"],
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line_w.png','Logo','button','logo','Logo image'],
			
			'logo_size'				=> [93,'Logo','range','logo_size','Logo Size','style.backgroundSize',"'px'"],
			'logo_margin_hor'		=> [9,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'		=> [50,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'			=> [90,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			'logo_height'			=> [100,'Logo','range','logo_height','Logo height','style.height',"'px'"],
			'logo_rotate'			=> [0,'Logo','range','logo_rotate','Logo rotate','transform',"'deg'"],
			
			'logo_bg'				=> ['#666666','Logo-Background','color','logo_bg','Logo Background color','style.background'],
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>



<?php
	$ident_var = 'derqfluoxyz';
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
	    opacity: 1; /
	  }
	}
	
	@keyframes heartbeat_<?php echo $ident; ?>
	{
	  0%
	  {
	    transform: scale( .75 );
	  }
	  20%
	  {
	    transform: scale( 1 );
	  }
	  40%
	  {
	    transform: scale( .75 );
	  }
	  60%
	  {
	    transform: scale( 1 );
	  }
	  80%
	  {
	    transform: scale( .75 );
	  }
	  100%
	  {
	    transform: scale( .75 );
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
	.blink-before-appear_<?php echo $ident; ?> {
	  opacity: 0; 
	  animation: blinkBeforeAppear_<?php echo $ident; ?> 2s ease-out forwards; /* Gesamtdauer der Animation: 2 Sekunden */
	}
	
	.slide-in-from-left_1_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromLeft_<?php echo $ident; ?> 1s ease-out 0.5s forwards; 
	}
	
	.slide-in-from-left_2_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromLeft_<?php echo $ident; ?> 1.5s ease-out 0.5s forwards; 
	}
	
	.slide-in-from-left_3_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromLeft_<?php echo $ident; ?> 2s ease-out 0.5s forwards; 
	}
	
	
	.screen-reader-text, .screen-reader-text span, .ui-helper-hidden-accessible {
		border: 0;
		clip: rect(1px,1px,1px,1px);
		clip-path: inset(50%);
		height: 1px;
		margin: -1px;
		overflow: hidden;
		padding: 0;
		position: absolute;
		width: 1px;
		word-wrap: normal !important;
	}
	
	@media(max-width: 728px)
	{
		.wpd_banner_preview_container_<?php echo $ident; ?> {
			display: none !important;
		}
	}

</style>



<div class="wpd_banner_preview_container_<?php echo $ident; ?>" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"][0];?>px;
		overflow: hidden;
		position: relative;
		display: flex;
		justify-content: start;
		
			">
				
		<div class="wpd_section_container_<?php echo $ident; ?>" style="background: #ffffff;">
			<div class="slide-in-from-left_1_<?php echo $ident; ?>" id="Image_PREVIEW" style="
				background-image: url(<?php echo $wpd_insert_basic["image_1"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				background-repeat: no-repeat;
				background-position: center;
				background-size: cover; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
				position: absolute;	
				box-shadow: -2px -7px 10px #000;	
						">
							
				<div id="Post-Content_PREVIEW" style="
					background: <?php echo $wpd_insert_basic["post_bg"][0];?> !important; 
					height: <?php echo $wpd_insert_basic["post_bg_height"][0];?>px!important;
					width: <?php echo $wpd_insert_basic["post_bg_width"][0];?>px!important;
					opacity: <?php echo $wpd_insert_basic["post_bg_opacity"][0];?>!important;
					margin-top: <?php echo $wpd_insert_basic["post_bg_margin_ver"][0];?>px !important;
					margin-left: <?php echo $wpd_insert_basic["post_bg_margin_hor"][0];?>px !important;
					position: absolute !important;
					z-index: 9999 !important;
					position: absolute;	
					">
						
					<p id="Post-Title_PREVIEW" style="
						font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_title_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_title_1"][0]; ?></p>
					
					<p id="Post-Description-Sub_PREVIEW" style="
						font-size: <?php echo $wpd_insert_basic["post_desc_sub_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_desc_sub_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_desc_sub_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_desc_sub_1"][0]; ?></p>
						
				</div>		
			</div>
			<?php
				if(!empty($wpd_insert_basic["link_1"][0]))
				{
					?>
						<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_1"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
					<?
				}
			?>	
			
		</div>
			
		<div class="wpd_section_container_<?php echo $ident; ?>" style="background: #ffffff;">
			<div class="slide-in-from-left_2_<?php echo $ident; ?>" style="
				background-image: url(<?php echo $wpd_insert_basic["image_2"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				background-repeat: no-repeat;
				background-position: center;
				background-size: cover; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
				position: absolute;	
				box-shadow: -2px -7px 10px #000;	
						">
							
				<div id="" style="
					background: <?php echo $wpd_insert_basic["post_bg"][0];?> !important; 
					height: <?php echo $wpd_insert_basic["post_bg_height"][0];?>px!important;
					width: <?php echo $wpd_insert_basic["post_bg_width"][0];?>px!important;
					opacity: <?php echo $wpd_insert_basic["post_bg_opacity"][0];?>!important;
					margin-top: <?php echo $wpd_insert_basic["post_bg_margin_ver"][0];?>px !important;
					margin-left: <?php echo $wpd_insert_basic["post_bg_margin_hor"][0];?>px !important;
					position: absolute !important;
					z-index: 9999 !important;
					position: absolute;	
					">
						
					<p id="" style="
						font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_title_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_title_2"][0]; ?></p>
					
					<p id="" style="
						font-size: <?php echo $wpd_insert_basic["post_desc_sub_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_desc_sub_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_desc_sub_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_desc_sub_2"][0]; ?></p>
						
				</div>		
			</div>
			<?php
				if(!empty($wpd_insert_basic["link_2"][0]))
				{
					?>
						<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_2"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
					<?
				}
			?>	
		</div>
			
		<div class="wpd_section_container_<?php echo $ident; ?>" style="background: #ffffff;">
			<div class="slide-in-from-left_3_<?php echo $ident; ?>" style="
				background-image: url(<?php echo $wpd_insert_basic["image_3"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				background-repeat: no-repeat;
				background-position: center;
				background-size: cover; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
				position: absolute;	
				box-shadow: -2px -7px 10px #000;
						">
							
				<div id="" style="
					background: <?php echo $wpd_insert_basic["post_bg"][0];?> !important; 
					height: <?php echo $wpd_insert_basic["post_bg_height"][0];?>px!important;
					width: <?php echo $wpd_insert_basic["post_bg_width"][0];?>px!important;
					opacity: <?php echo $wpd_insert_basic["post_bg_opacity"][0];?>!important;
					margin-top: <?php echo $wpd_insert_basic["post_bg_margin_ver"][0];?>px !important;
					margin-left: <?php echo $wpd_insert_basic["post_bg_margin_hor"][0];?>px !important;
					position: absolute !important;
					z-index: 9999 !important;
					position: absolute;	
					">
						
					<p id="" style="
						font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_title_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_title_3"][0]; ?></p>
					
					<p id="" style="
						font-size: <?php echo $wpd_insert_basic["post_desc_sub_font_size"][0];?>px !important; 
						font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
						color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["post_desc_sub_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["post_desc_sub_margin_hor"][0];?>px !important;
						position: absolute !important;
						z-index: 9999 !important;
						position: absolute;	
							
					"><?php echo $wpd_insert_basic["post_desc_sub_3"][0]; ?></p>
						
				</div>	
					
			</div>
			<?php
				if(!empty($wpd_insert_basic["link_3"][0]))
				{
					?>
						<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_3"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
					<?
				}
			?>	
		</div>
			
		<div class="wpd_logo " id="wpd_logo_image_container" style="
					position: relative;
					right: 0;
					width: 100%;
					
				
					">
			<div id="Logo-Background_PREVIEW"
				style="
					background-color: <?php echo $wpd_insert_basic["logo_bg"][0];?>;
					width: 180px;
					height: 100%;	
				";>
				
				<p id="Title_PREVIEW" class="<?php echo $wpd_insert_basic["title_animation"][0];?>_<?php echo $ident; ?>" 
					style="
						font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
						background: <?php echo $wpd_insert_basic["title_bg_color"][0];?> !important; 
						padding: <?php echo $wpd_insert_basic["title_padding"][0];?>px !important; 
						line-height: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important;
						color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
						margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
						margin-left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
						margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
						font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
						position: absolute !important;
						z-index: 9999 !important;
						text-align: center !important;
						position: absolute;	
						">
						
						
						<?php echo $wpd_insert_basic["title"][0]; ?>
				</p>
				
				
				<div id="Logo_PREVIEW" class=""
					style="
						background-image: url(<?php echo $wpd_insert_basic["logo"][0];?>);
						margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
						margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
						background-size: <?php echo $wpd_insert_basic["logo_size"][0];?>% !important;
						transform: rotate(<?php echo $wpd_insert_basic["logo_rotate"][0];?>deg) !important;
						background-repeat: no-repeat;
						background-position: right; 
						height: <?php echo $wpd_insert_basic["logo_height"][0];?>%!important;
						width: <?php echo $wpd_insert_basic["logo_width"][0];?>%!important;
						position: absolute;	
						">
				</div>
				
			</div>	
			
			
		</div>
			
		<?php
			if(!empty($wpd_insert_basic["link"][0]))
			{
				?>
					<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
				<?
			}
		?>	
</div>
