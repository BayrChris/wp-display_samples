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
			
			'controller'			=> 'Background,Logo,Posttitle',
			
			'width'	 				=> 160,
			'height'				=> [600,'Background','range','bg_height','Banner height','style.height',"'px'"],
		
			'image_1'					=>['https://wp-display.com/wp-content/uploads/mountain_qu.jpg'],
			'post_title_1'				=> ['Mountain Bike'],
			'post_desc_1'				=> ['Discover high-quality mountain bikes built for every rider.'],
			'post_desc_sub_1'			=> ['$ 999.99'],
			
						
			'bg'					=> ['#d6810c','Background','color','bg','Background color','style.background'],
						
			
			'posttitle_font_size'		=> [18,'Posttitle','range','posttitle_font_size','Title font size','style.fontSize',"'px'"],
			'posttitle_line_height'		=> [18,'Posttitle','range','posttitle_line_height','Title line height','style.lineHeight',"'px'"],
			'posttitle_font_family' 	=> ['Tahoma, sans-serif','Posttitle','select','posttitle_font_family','Title font family','style.fontFamily','Font_family'],
			'posttitle_color'			=> ['#ffffff','Posttitle','color','posttitle_color','Title font color','style.color'],			
			
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line_w.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [12,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [550,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [130,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);


		//debug($wpd_insert_basic);
		
	array_walk_recursive($wpd_insert_basic, function(&$v) {
	    if (is_string($v)) {
	        $v = mb_convert_encoding($v, 'UTF-8', 'auto');
	    }
	});
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);		
	
	echo $ser_wpd_insert_basic;
		
		
?>



<?php
	$ident_var = 'postskyscrapersingle125';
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

</style>



<div class="wpd_banner_preview_container_<?php echo $ident; ?> wpd_sample_display" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"][0];?>px;
		overflow: hidden;
		position: relative;
		
			">
				
		<div class="wpd_section_container_<?php echo $ident; ?> slide_in_from_top_<?php echo $ident; ?> wpd_05_img_bg"
			style="
				background: #303030;
				border-radius: 100px;
				height: 140px;
				width: 300px;
				padding: 10px;	
				">
			<img class="" src="<?php echo $wpd_insert_basic["image_1"][0];?>" id="Image_PREVIEW" 
				style="
					height: 97%;
					border-radius: 100px;
					border: 2px dotted #fff;
					transform: rotate(25deg);	
					margin: 0px;
					width: auto;
				"/>
							
		</div>
		
		<div class="wpd_05_desc_bg slide_in_from_left_<?php echo $ident; ?>"
			style="
				background: #303030;
				padding: 10px;
				width: 160px;
				margin-top: 70px;
			";>
				
			<div id="Posttitle_PREVIEW"
				
				 class="" 
					style="
						color: <?php echo $wpd_insert_basic["posttitle_color"][0];?> !important;
						font-family: <?php echo $wpd_insert_basic["posttitle_font_family"][0];?> !important;
						text-align: left !important;
						font-size: <?php echo $wpd_insert_basic["posttitle_font_size"][0];?>px !important; 
						line-height: <?php echo $wpd_insert_basic["posttitle_line_height"][0];?>px !important;
						width: 140px;
						
						">
						
						
						<?php echo $wpd_insert_basic["post_title_1"][0]; ?>
							
			</div>	
			
			<div id="Postdescription_PREVIEW"
				 class=">" 
					style="
						color: <?php echo $wpd_insert_basic["posttitle_color"][0];?> !important;
						font-family: <?php echo $wpd_insert_basic["posttitle_font_family"][0];?> !important;
						text-align: left !important;
						font-size: 12px; 
						line-height: 14px;
						margin-top: 30px;
						width: 140px;
						">
						
						
						<?php echo $wpd_insert_basic["post_desc_1"][0]; ?>
				
			</div>	
			
			<div id="Postdescriptionsub_PREVIEW"
				 class="" 
					style="
						color: <?php echo $wpd_insert_basic["posttitle_color"][0];?> !important;
						font-family: <?php echo $wpd_insert_basic["posttitle_font_family"][0];?> !important;
						text-align: left !important;
						font-size: 16px !important; 
						line-height: 18px !important;
						margin-top: 30px;
						width: 140px;
						">
						
						
						<?php echo $wpd_insert_basic["post_desc_sub_1"][0]; ?>
				
			</div>	
		</div>
	
			<div id="Logo_PREVIEW"
				
					style="
						top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
						left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
						width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
						height: auto;
						position: absolute;	
						">
					<img style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0]; ?>">
				
			</div>	
		
		
	<?php
		if(!empty($wpd_insert_basic["link_1"][0]))
		{
			?>
				<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_1"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
			<?php
		}
	?>	
	
</div>
		

			
