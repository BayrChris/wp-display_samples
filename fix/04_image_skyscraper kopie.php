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
	require '../admin.js';


		$wpd_insert_basic = array(
			
			'controller'			=> 'Link,Background,Title,Toptext,Subtext,Image,Logo',

			
			'width'	 				=> 160,
			'height'				=> [600,'Background','range','bg_height','Banner height','style.height',"'px'"],
			
			
			
			'link'					=> ['','Link','url','link','Landingpage'],
			
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			
			'title'					=> ['50% OFF','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [30,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_line_height'		=> [30,'Title','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_margin_hor'		=> [0,'Title','range','title_margin_hor','Title horizontal margin','style.left',"'px'"],
			'title_margin_ver'		=> [365,'Title','range','title_margin_ver','Title vertical margin','style.top',"'px'"],
			'title_width'			=> [160,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_height'			=> [30,'Title','range','title_height','Title height','style.height',"'px'"],
			'title_animation'		=> ['heart_beat','Title','select','title_animation','Title animation','',''],
			'title_bg'				=> ['#ffc888','Title','color','title_bg','Title Background color','style.background'],
			
			'toptext'					=> ['ANY SPORTSEQUIPEMENT','Toptext','text','toptext','Top-Text','innerHTML'],
			'toptext_font_size'			=> [10,'Toptext','range','toptext_font_size','Top-Text font size','style.fontSize',"'px'"],
			'toptext_line_height'		=> [10,'Toptext','range','toptext_line_height','Top-Text line height','style.lineHeight',"'px'"],
			'toptext_font_family'		=> ['Tahoma, sans-serif','Toptext','select','toptext_font_family','Top-Text font family','style.fontFamily','Font_family'],
			'toptext_color'				=> ['#000000','Toptext','color','toptext_color','Top-Text font color','style.color'],
			'toptext_margin_hor'		=> [0,'Toptext','range','toptext_margin_hor','Top-Text horizontal margin','style.left',"'px'"],
			'toptext_margin_ver'		=> [330,'Toptext','range','toptext_margin_ver','Top-Text vertical margin','style.top',"'px'"],
			'toptext_width'				=> [160,'Toptext','range','toptext_width','Top-Text width','style.width',"'px'"],
			'toptext_height'			=> [30,'Toptext','range','toptext_height','Top-Text height','style.height',"'px'"],
			
			'subtext'					=> ['Until the last of the month','Subtext','text','subtext','Subtext','innerHTML'],
			'subtext_font_size'			=> [14,'Subtext','range','subtext_font_size','Sub-Text font size','style.fontSize',"'px'"],
			'subtext_line_height'		=> [14,'Subtext','range','subtext_line_height','Sub-Text line height','style.lineHeight',"'px'"],
			'subtext_font_family'		=> ['Tahoma, sans-serif','Subtext','select','subtext_font_family','Sub-Text font family','style.fontFamily','Font_family'],
			'subtext_color'				=> ['#000000','Subtext','color','subtext_color','Sub-Text font color','style.color'],
			'subtext_margin_hor'		=> [0,'Subtext','range','subtext_margin_hor','Sub-Text horizontal margin','style.left',"'px'"],
			'subtext_margin_ver'		=> [420,'Subtext','range','subtext_margin_ver','Sub-Text vertical margin','style.top',"'px'"],
			'subtext_width'				=> [160,'Subtext','range','subtext_width','Sub-Text width','style.width',"'px'"],
			'subtext_height'			=> [63,'Subtext','range','subtext_height','Sub-Text height','style.height',"'px'"],

			'image'					=>['https://wp-display.com/wp-content/uploads/mountainbike.webp','Image','button','image','Image'],
			'image_size'			=> [540,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_width'			=> [180,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'			=> [330,'Image','range','image_height','Image height','style.height',"'px'"],
			'image_margin_hor'		=> [-20,'Image','range','image_margin_hor','Margin horizontal','style.left',"'px'"],
			'image_margin_ver'		=> [-20,'Image','range','image_margin_ver','Margin vertical','style.top',"'px'"],
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [12,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [550,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [130,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>



<?php
	$ident_var = 'iamgeskysraper';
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

</style>



<div class="wpd_banner_preview_container_<?php echo $ident; ?> wpd_sample_display" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"][0];?>px;
		overflow: hidden;
		position: relative;
		display: flex;
		justify-content: start;
		
			">
				
		<div class="wpd_section_container_<?php echo $ident; ?>">
			<div class="slide-in-from-left_1_<?php echo $ident; ?>" id="Image_PREVIEW" style="
				background-image: url(<?php echo $wpd_insert_basic["image"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				background-repeat: no-repeat;
				background-position: center;
				background-size: cover; 
				top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
				left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
				height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
				position: absolute;	
						">
							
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
		
		<div id="Toptext_PREVIEW"
			 class="auto-font_<?php echo $ident; ?>" 
				style="
					color: <?php echo $wpd_insert_basic["toptext_color"][0];?> !important;
					top: <?php echo $wpd_insert_basic["toptext_margin_ver"][0];?>px !important;
					left: <?php echo $wpd_insert_basic["toptext_margin_hor"][0];?>px !important;
					font-family: <?php echo $wpd_insert_basic["toptext_font_family"][0];?> !important;
					position: absolute !important;
					text-align: center !important;
					position: absolute;	
					width: <?php echo $wpd_insert_basic["toptext_width"][0];?>px!important;
					height: <?php echo $wpd_insert_basic["toptext_height"][0];?>px!important;
					font-size: <?php echo $wpd_insert_basic["toptext_font_size"][0];?>px !important; 
					line-height: <?php echo $wpd_insert_basic["toptext_font_size"][0];?>px !important;
					">
					
					
					<?php echo $wpd_insert_basic["toptext"][0]; ?>
			
		</div>	
					
				
		<div id="Title_PREVIEW"
			
			 class=" auto-font_<?php echo $ident; ?> <?php echo $wpd_insert_basic["title_animation"][0];?>_<?php echo $ident; ?>" 
				style="
					color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
					top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
					left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
					font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
					position: absolute !important;
					text-align: center !important;
					position: absolute;	
					width: <?php echo $wpd_insert_basic["title_width"][0];?>px!important;
					height: <?php echo $wpd_insert_basic["title_height"][0];?>px!important;
					font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
					line-height: <?php echo $wpd_insert_basic["title_line_height"][0];?>px !important;
					background: <?php echo $wpd_insert_basic["title_bg"][0];?> !important; 
					">
					
					
					<?php echo $wpd_insert_basic["title"][0]; ?>
						
		</div>	
		
		<div id="Subtext_PREVIEW"
			
			 class="auto-font_<?php echo $ident; ?>" 
				style="
					color: <?php echo $wpd_insert_basic["subtext_color"][0];?> !important;
					top: <?php echo $wpd_insert_basic["subtext_margin_ver"][0];?>px !important;
					left: <?php echo $wpd_insert_basic["subtext_margin_hor"][0];?>px !important;
					font-family: <?php echo $wpd_insert_basic["subtext_font_family"][0];?> !important;
					position: absolute !important;
					text-align: center !important;
					position: absolute;	
					width: <?php echo $wpd_insert_basic["subtext_width"][0];?>px!important;
					height: <?php echo $wpd_insert_basic["subtext_height"][0];?>px!important;
					font-size: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important; 
					line-height: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important;
					">
					
					
					<?php echo $wpd_insert_basic["subtext"][0]; ?>
			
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
			if(!empty($wpd_insert_basic["link"][0]))
			{
				?>
					<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
				<?
			}
		?>	
</div>


