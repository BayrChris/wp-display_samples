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
		7 = transform value
		
		*/
		

	
	require 'functions.php';


		$wpd_insert_basic = array(
			
		'controller'			=> 'Link,Background,Title,Image,Logo,Logo-Background,Post-Content,Post-Title,Post-Description,Post-Description-Sub',

			'image_1'					=>['https://wp-display.com/wp-content/uploads/mountainbike.webp'],
			'post_title_1'				=> ['Mountain Bike'],
			'post_desc_1'				=> ['Discover high-quality mountain bikes built for every rider.'],
			'post_desc_sub_1'			=> ['$ 999.99'],
			
			
			'width'	 				=> 160,
			'height'				=> 600,
			
			
			
			'link'					=> ['','Link','url','link','Landingpage'],
			
			'bg'					=> ['#ffa800','Background','color','bg','Background color','style.background'],
			
			'title'					=> ['SALE','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [26,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#ffffff','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'		=> ['#cc0000','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'		=> [20,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'		=> [80,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'			=> [14,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'		=> [26,'Title','range','title_line_height','Title line height','style.lineHeight'],
			'title_width'			=> [80,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_animation'		=> ['heart_beat','Title','select','title_animation','Title animation','',''],
			

			'image_size'			=> [650,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_margin_hor'		=> [-200,'Image','range','image_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'image_margin_ver'		=> [0,'Image','range','image_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'image_width'			=> [230,'Image','range','image_width','Image width','style.width',"'%'"],
			'image_height'			=> [188,'Image','range','image_height','Image height','style.height',"'%'"],
			'image_rotate'			=> [0,'Image','range','image_rotate','Image rotate','style.transform',"'deg'",'rotate'],
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_size'				=> [93,'Logo','range','logo_size','Logo Size','style.backgroundSize',"'px'"],
			'logo_margin_hor'		=> [9,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'		=> [-75,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'			=> [90,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			'logo_height'			=> [100,'Logo','range','logo_height','Logo height','style.height',"'px'"],
			
			'logo_bg'				=> ['#ffc888','Logo-Background','color','logo_bg','Logo Background color','style.background'],
			'logo_bg_height'		=> [100,'Logo-Background','range','logo_bg_height','Logo Background height','style.height',"'%'"],
			'logo_bg_width'			=> [150,'Logo-Background','range','logo_bg_width','Logo Background width','style.width',"'%'"],
			'logo_bg_borderradius'	=> [20,'Logo-Background','range','logo_bg_borderradius','Logo Background borderradius','style.borderRadius'],
			'logo_bg_margin_hor'	=> [1,'Logo-Background','range','logo_bg_margin_hor','Logo Background horizontal margin','style.marginLeft',"'px'"],
			'logo_bg_margin_ver'	=> [-36,'Logo-Background','range','logo_bg_margin_ver','Logo Background vertical margin','style.marginTop',"'px'"],
			

			'post_bg'				=> ['#ffc888','Post-Content','color','post_bg','Post Background color','style.background'],
			'post_bg_height'		=> [70,'Post-Content','range','post_bg_height','Post Background height','style.height',"'%'"],
			'post_bg_width'			=> [100,'Post-Content','range','post_bg_width','Post Background width','style.width',"'%'"],
			'post_bg_borderradius'	=> [0,'Post-Content','range','post_bg_borderradius','Post Background borderradius','style.borderRadius'],
			'post_bg_margin_hor'	=> [0,'Post-Content','range','post_bg_margin_hor','Post Background horizontal margin','style.marginLeft',"'px'"],
			'post_bg_margin_ver'	=> [-30,'Post-Content','range','post_bg_margin_ver','Post Background vertical margin','style.marginTop',"'px'"],

			'post_title_font_size'	=> [18,'Post-Title','range','post_title_font_size','Title font size','style.fontSize',"'px'"],
			'post_title_font_family' => ['Tahoma, sans-serif','Post-Content','select','post_title_font_family','Title font family','style.fontFamily','Font_family'],
			'post_title_color'		=> ['#000000','Post-Title','color','post_title_color','Title font color','style.color'],
			'post_title_margin_hor'	=> [10,'Post-Title','range','post_title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'post_title_margin_ver'	=> [1,'Post-Title','range','post_title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			
			'post_desc_font_size'	=> [12,'Post-Description','range','post_desc_font_size','Desc 1 font size','style.fontSize',"'px'"],
			'post_desc_margin_hor'	=> [10,'Post-Description','range','post_desc_margin_hor','Desc 1 horizontal margin','style.marginLeft',"'px'"],
			'post_desc_margin_ver'	=> [30,'Post-Description','range','post_desc_margin_ver','Desc 1 vertical margin','style.marginTop',"'px'"],
			
			
			'post_desc_sub_font_size'	=> [24,'Post-Description-Sub','range','post_desc_sub_font_size','Desc 2 font size','style.fontSize',"'px'"],
			'post_desc_sub_margin_hor'	=> [10,'Post-Description-Sub','range','post_desc_sub_margin_hor','Desc 2 horizontal margin','style.marginLeft',"'px'"],
			'post_desc_sub_margin_ver'	=> [100,'Post-Description-Sub','range','post_desc_sub_margin_ver','Desc 2 vertical margin','style.marginTop',"'px'"],
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>



<?php
	$ident_var = 'abderqflxyz';
	$ident = str_shuffle($ident_var).date('H');
	
	?>




<style>
	.wpd_section_container_<?php echo $ident; ?> {
	position: relative;
	height: 33%;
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



<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"];?>px;
		overflow: hidden;
		position: relative;
		
			">
	<div class="wpd_image wpd_section_container_<?php echo $ident; ?>" id="wpd_start_image_container">
		<div id="Image_PREVIEW" 
			style="
				background-image: url(<?php echo $wpd_insert_basic["image_1"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				margin-top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
				transform: rotate(<?php echo $wpd_insert_basic["image_rotate"][0];?>deg) !important;
				background-repeat: no-repeat;
				background-position: left; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>%!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>%!important;
				position: absolute;	
				">
		</div>		
		
	</div>
	
	<div class="wpd_section_container_<?php echo $ident; ?>" id="wpd_title_preview_container">
		<p id="Title_PREVIEW"  class="<?php echo $wpd_insert_basic["title_animation"][0];?>_<?php echo $ident; ?>"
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
	</div>
	
	<div class="wpd_section_container_<?php echo $ident; ?>" id="wpd_post_content_preview_container">
		<div id="Post-Content_PREVIEW"  
			style="
				background: <?php echo $wpd_insert_basic["post_bg"][0];?> !important; 
				height: <?php echo $wpd_insert_basic["post_bg_height"][0];?>%!important;
				width: <?php echo $wpd_insert_basic["post_bg_width"][0];?>%!important;
				border-radius: <?php echo $wpd_insert_basic["post_bg_borderradius"][0];?>%!important;
				margin-top: <?php echo $wpd_insert_basic["post_bg_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["post_bg_margin_hor"][0];?>px !important;
				position: absolute !important;
				z-index: 9999 !important;
				position: absolute;	
				">
		<p id="Post-Title_PREVIEW"
			style="
				font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0];?>px !important; 
				font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
				color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["post_title_margin_hor"][0];?>px !important;
				position: absolute !important;
				z-index: 9999 !important;
				position: absolute;	
				
				">
				<?php echo $wpd_insert_basic["post_title_1"][0]; ?>
		</p>
		
		<p id="Post-Description_PREVIEW"
			style="
				font-size: <?php echo $wpd_insert_basic["post_desc_font_size"][0];?>px !important; 
				font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
				color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["post_desc_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["post_desc_margin_hor"][0];?>px !important;
				position: absolute !important;
				z-index: 9999 !important;
				position: absolute;	
						">
				<?php echo $wpd_insert_basic["post_desc_1"][0]; ?>
		</p>	
		
		<p id="Post-Description-Sub_PREVIEW"
			style="
				font-size: <?php echo $wpd_insert_basic["post_desc_sub_font_size"][0];?>px !important; 
				font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
				color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["post_desc_sub_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["post_desc_sub_margin_hor"][0];?>px !important;
				position: absolute !important;
				z-index: 9999 !important;
				position: absolute;	
						">
				<?php echo $wpd_insert_basic["post_desc_sub_1"][0]; ?>
		</p>				
				
		</div>
	</div>
	
	
	<div class="wpd_logo wpd_section_container_<?php echo $ident; ?>" id="wpd_logo_image_container">
		<div id="Logo-Background_PREVIEW"
			style="
				background-color: <?php echo $wpd_insert_basic["logo_bg"][0];?>;
				height: <?php echo $wpd_insert_basic["logo_bg_height"][0];?>%!important;
				width: <?php echo $wpd_insert_basic["logo_bg_width"][0];?>%!important;
				border-radius: <?php echo $wpd_insert_basic["logo_bg_borderradius"][0];?>%!important;
				margin-top: <?php echo $wpd_insert_basic["logo_bg_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["logo_bg_margin_hor"][0];?>px !important;
			";>
			
			<div id="Logo_PREVIEW"
				style="
					background-image: url(<?php echo $wpd_insert_basic["logo"][0];?>);
					margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
					margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
					background-size: <?php echo $wpd_insert_basic["logo_size"][0];?>% !important;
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
