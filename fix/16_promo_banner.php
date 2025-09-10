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
		

	$id = 1;
	require '../functions.php';
	require '../admin.js';

		$wpd_insert_basic = array(
			
			'controller'			=> 'Slider,Background,Logo,Cover,Covertitle,Cover-Subtitle',
					
			
			'linum'					=> [2,'Background','range','linum','Number of Slider','style',"'px'"],
			'interval'				=> [5,'Background','range','interval','Slider Intervall in secs','style'],
			'bg_height'				=> [250,'Background','range','bg_height','Banner height','style.height',"'px'"],
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			'main_color'			=> ['#000000','Background','Color','main_color', 'Main Color','style.color'],
			
					
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],			
			'logo_margin_hor'		=> [10,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [220,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [130,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
			
			'cover_bg'				=> ['#000000','Cover','color','cover_bg','Cover color','style.background'],
			'cover_width'			=> [330,'Cover','range','cover_width','Cover width','style.width',"'px'"],
			'cover_height'			=> [250,'Cover','range','cover_height','Cover height','style.height',"'px'"],
			'cover_oblique'			=> ['80','Cover','range','cover_oblique','Cover oblique','style.clipPath',"'%'"],
			
			
			'cover_title'				=> ['Cover Title','Covertitle','text','cover_title','Cover Title','innerHTML'],			
			'cover_title_margin_hor'	=> [20,'Covertitle','range','cover_title_margin_hor','Margin horizontal','style.left',"'px'"],
			'cover_title_margin_ver'	=> [120,'Covertitle','range','cover_title_margin_ver','Margin vertical','style.top',"'px'"],
			'cover_title_font_family'	=> ['Tahoma, sans-serif','Covertitle','select','cover_title_font_family','Cover title font family' ,'style.fontFamily','Font_family'],
			'cover_title_font_size'		=> [20,'Covertitle','range','cover_title_font_size','Cover title font size','style.fontSize',"'px'"],
			'cover_title_color'			=> ['#FFFFFF','Covertitle','color','cover_title_color','Cover title font color','style.color'],
			
			
			
			'cover_sub_title'				=> ['Cover Sub Title','Cover-Subtitle','text','cover_sub_title','Cover Sub title','innerHTML'],			
			'cover_sub_title_margin_hor'	=> [20,'Cover-Subtitle','range','cover_sub_title_margin_hor','Margin horizontal','style.left',"'px'"],
			'cover_sub_title_margin_ver'	=> [160,'Cover-Subtitle','range','cover_sub_title_margin_ver','Margin vertical','style.top',"'px'"],
			'cover_sub_title_font_family'	=> ['Tahoma, sans-serif','Cover-Subtitle','select','cover_sub_title_font_family','Cover Sub title font family' ,'style.fontFamily','Font_family'],
			'cover_sub_title_font_size'		=> [14,'Cover-Subtitle','range','cover_sub_title_font_size','Cover Sub title font size','style.fontSize',"'px'"],
			'cover_sub_title_color'			=> ['#FFFFFF','Cover-Subtitle','color','cover_sub_title_color','Cover Sub title font color','style.color'],
			
			
			
		);
		
for ($i = 1; $i <= $wpd_insert_basic['linum'][0]; $i++) 
{
	
    $wpd_insert_basic['sliderimage_'.$i] = [
        'https://wp-display.com/wp-content/uploads/dumbbell_bench.jpg',
        'Slider-'.$i,
        'button',
        'sliderimage_'.$i,
        'Image Slider '.$i
    ];
    
    
    $wpd_insert_basic['sliderimage'.$i.'_bg_pos'] = [
        'center',
        'Slider-'.$i,
        'select',
        'sliderimage'.$i.'_bg_pos',
        'Background Position','style.backgroundPosition'
    ];
    
    
    
        
    
        $wpd_insert_basic['slidertitle'.$i] = [
        'Slider Title'.$i,
        'Slidertitle'.$i,
        'text',
        'slidertitle'.$i,
        'Title Slider '.$i,
        'innerHTML'
    ];

    
        $wpd_insert_basic['slidertitle'. $i .'_margin_ver'] = [
        '30',
        'Slidertitle'.$i,
        'range',
        'slidertitle'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['slidertitle'. $i .'_margin_hor'] = [
        '320',
        'Slidertitle'.$i,
        'range',
        'slidertitle'. $i .'_margin_hor',
        'Margin horihontal','style.left',"'px'"
        
    ];
    
    
    
        $wpd_insert_basic['slidertitle'. $i .'_color'] = [
        '#000000',
        'Slidertitle'.$i,
        'color',
        'slidertitle'. $i .'_color',
        'Title font color','style.color'
        
    ];
    
	    $wpd_insert_basic['slidertitle'.$i.'_fontfamily'] = [
        'Tahoma, sans-serif',
        'Slidertitle'.$i,
        'select',
        'slidertitle'.$i.'_fontfamily',
        'Title Font Family','style.fontFamily','Font_family'
        
    ];
    
	    $wpd_insert_basic['slidertitle'.$i.'_font_size'] = [
        '40',
        'Slidertitle'.$i,
        'range',
        'slidertitle'.$i.'_font_size',
        'Title font size','style.fontSize',"'px'"
        
    ];
    
	    $wpd_insert_basic['slidertitle'.$i.'_bg'] = [
        '#ffffff',
        'Slidertitle'.$i,
        'color',
        'slidertitle'.$i.'_bg',
        'Background color','style.background'
    ];    
    			
    	
	    $wpd_insert_basic['slidertitle'.$i.'_padding'] = [
        '5',
        'Slidertitle'.$i,
        'range',
        'slidertitle'.$i.'_padding',
        'Title padding','style.padding',"'px'"
        
    ]; 
    
    
	    $wpd_insert_basic['slidertitle'.$i.'_animation'] = [
        'slide_in_from_left',
        'Slidertitle'.$i,
        'select',
        'slidertitle'.$i.'_animation',
        'Title Animation','',''
        
    ];    
    	
    
    
    	 			
    			
    			
        $wpd_insert_basic['slidersubtitle'.$i] = [
        'Slider Sub Title',
        'Slidersubtitle'.$i,
        'text',
        'slidersubtitle'.$i,
        'Sub Title Slider '.$i,
        'innerHTML'
    ];

    
        $wpd_insert_basic['slidersubtitle'. $i .'_margin_ver'] = [
        '100',
        'Slidersubtitle'.$i,
        'range',
        'slidersubtitle'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['slidersubtitle'. $i .'_margin_hor'] = [
        '320',
        'Slidersubtitle'.$i,
        'range',
        'slidersubtitle'. $i .'_margin_hor',
        'Margin horihontal','style.left',"'px'"
        
    ];
    
    
    
        $wpd_insert_basic['slidersubtitle'. $i .'_color'] = [
        '#000000',
        'Slidersubtitle'.$i,
        'color',
        'slidersubtitle'. $i .'_color',
        'Title font color','style.color'
        
    ];
    
    
    
	    $wpd_insert_basic['slidersubtitle'.$i.'_fontfamily'] = [
        'Tahoma, sans-serif',
        'Slidersubtitle'.$i,
        'select',
        'slidersubtitle'.$i.'_fontfamily',
        'Title Font Family','style.fontFamily','Font_family'
        
    ];
    
    
	    $wpd_insert_basic['slidersubtitle'.$i.'_font_size'] = [
        '30',
        'Slidersubtitle'.$i,
        'range',
        'slidersubtitle'.$i.'_font_size',
        'Title font size','style.fontSize',"'px'"
        
    ];
    
	    $wpd_insert_basic['slidersubtitle'.$i.'_bg'] = [
        '#ffffff',
        'Slidersubtitle'.$i,
        'color',
        'slidersubtitle'.$i.'_bg',
        'Background color','style.background'
    ];    
    
	    $wpd_insert_basic['slidersubtitle'.$i.'_padding'] = [
        '5',
        'Slidersubtitle'.$i,
        'range',
        'slidersubtitle'.$i.'_padding',
        'Sub Title padding','style.padding',"'px'"
        
    ];    
    
    
	    $wpd_insert_basic['slidersubtitle'.$i.'_animation'] = [
        'slide_in_from_left',
        'Slidersubtitle'.$i,
        'select',
        'slidersubtitle'.$i.'_animation',
        'Sub Title Animation','',''
        
    ];    
    
    
    
    
    
    
    
        $wpd_insert_basic['sliderbuttontitle'.$i] = [
        'Sliderbutton Title',
        'Sliderbutton'.$i,
        'text',
        'sliderbuttontitle'.$i,
        'Button Slider '.$i,
        'innerHTML'
    ];

    
        $wpd_insert_basic['sliderbutton'. $i .'_margin_ver'] = [
        '200',
        'Sliderbutton'.$i,
        'range',
        'sliderbutton'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['sliderbutton'. $i .'_margin_hor'] = [
        '440',
        'Sliderbutton'.$i,
        'range',
        'sliderbutton'. $i .'_margin_hor',
        'Margin horihontal','style.left',"'px'"
        
    ];
    
    
    
        $wpd_insert_basic['sliderbutton'. $i .'_color'] = [
        '#ffffff',
        'Sliderbutton'.$i,
        'color',
        'sliderbutton'. $i .'_color',
        'Button font color','style.color'
        
    ];
    
    
    
	    $wpd_insert_basic['sliderbutton'.$i.'_fontfamily'] = [
        'Tahoma, sans-serif',
        'Sliderbutton'.$i,
        'select',
        'sliderbutton'.$i.'_fontfamily',
        'Button Font Family','style.fontFamily','Font_family'
        
    ];
    
	    $wpd_insert_basic['sliderbutton'.$i.'_font_size'] = [
        '18',
        'Sliderbutton'.$i,
        'range',
        'sliderbutton'.$i.'_font_size',
        'Button font size','style.fontSize',"'px'"
        
    ];    
    
    
	    $wpd_insert_basic['sliderbutton'.$i.'_bg'] = [
        '#000000',
        'Sliderbutton'.$i,
        'color',
        'sliderbutton'.$i.'_bg',
        'Background color','style.background'
        
    ];    
    
    
	    $wpd_insert_basic['sliderbutton'.$i.'_link'] = [
        '#',
        'Sliderbutton'.$i,
        'url',
        'sliderbutton'.$i.'_link',
        'Button Link','Landingpage'
        
    ]; 
    
	    $wpd_insert_basic['sliderbutton'.$i.'_padding'] = [
        '5',
        'Sliderbutton'.$i,
        'range',
        'sliderbutton'.$i.'_padding',
        'Title padding','style.padding',"'px'"
        
    ];    
       
			
	    $wpd_insert_basic['sliderbutton'.$i.'_icon'] = [
        'fas fa-chevron-right',
        'Sliderbutton'.$i,
        'select',
        'sliderbutton'.$i.'_icon',
        'Button icon','InnerHtml'
        
    ];    
    
	    $wpd_insert_basic['sliderbutton'.$i.'_animation'] = [
        'slide_in_from_left',
        'Sliderbutton'.$i,
        'select',
        'sliderbutton'.$i.'_animation',
        'Button Animation','',''
        
    ];    
    
			
			
}		
		
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	//echo $ser_wpd_insert_basic;
		
?>


<?php
	$ident_var = 'promobanner';
	$ident = str_shuffle($ident_var).date('H');
	
	
	
	?>

  <style>
	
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
	 
	  
	@keyframes blinkBeforeAppear_<?php echo $ident; ?> 
	{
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
		
	.is-active .blink_before_appear_<?php echo $ident; ?> {
	  opacity: 0; 
	  animation: blinkBeforeAppear_<?php echo $ident; ?> 2s ease-out forwards; /* Gesamtdauer der Animation: 2 Sekunden */
	}
	
	.is-active .slide_in_from_left_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromLeft_<?php echo $ident; ?> 1s ease-out 0.5s forwards; 
	}
	
	.is-active .slide_in_from_right_<?php echo $ident; ?> {
		opacity: 0;
		animation: slideInFromRight_<?php echo $ident; ?> 1s ease-out 0.5s forwards;
	}
		
	.is-active .slide_in_from_top_<?php echo $ident; ?> {
	  opacity: 0;
	  animation: slideInFromTop_<?php echo $ident; ?> 2s ease-out 0.5s forwards; 
	}
	
	.is-active .heart_beat_<?php echo $ident; ?> {
		animation: heartbeat_<?php echo $ident; ?> 1.3s 5;
	}

  </style>
  
  <style>
	.fade-slider {
		position: relative;
		display: block;
		user-select: none;
	}
	
	.fade-slider .fs-track {
		position: relative;
		overflow: hidden;
		width: 100%;
	}
	
	.fade-slider .fs-slide {
		position: absolute;
		inset: 0;
		opacity: 0;
		transition: opacity 0.5s ease;
		pointer-events: none;
		display: grid;
		place-items: center;
		background: #111;             
		color: #fff;
		width: 100%;
		background-size: cover;
	}
	
	.fade-slider .fs-slide.is-active {
		opacity: 1;
		pointer-events: auto;
	}
	
	.fade-slider .fs-prev, .fade-slider .fs-next {
		position: absolute;
		top: 50%;
		transform: translateY(-50%);
		z-index: 3;
		border: 0;
		background: rgba(0,0,0,0.45);
		color: #fff;
		width: 40px;
		height: 40px;
		border-radius: 999px;
		cursor: pointer;
	}
	
	.fade-slider .fs-prev { left: .5rem; }
	.fade-slider .fs-next { right: .5rem; }
	
	/* Dots */
	.fade-slider .fs-dots {
		position: absolute;
		right: .5rem; 
		bottom: .5rem;
		display: flex; 
		gap: .5rem; 
		justify-content: center; 
		z-index: 3;
	}
	
	.fade-slider .fs-dot {
		width: 10px; height: 10px; border-radius: 50%;
		border: 0; background: rgba(255,255,255,.45); cursor: pointer;
	}
	.fade-slider .fs-dot.is-active { background: #fff; }
	
	.fade-slider[data-autoplay="true"]:hover .fs-track { cursor: pause; }
	
	.wpd_promo_banner_container
	{
		width: 100%;
		display: flex;
		justify-content: center;
	}
	
	.wpd_promo_banner
	{
		max-width: 1300px;
		
	}
	
	.wpd_slider_moblie_description {
		display: none;
	}
	
	
	.wpd_screen_tablet .wpd_promo_banner {
		height: 370px !important;
	}
	
	.wpd_screen_tablet .fs_slider_cover {
		width: 100% !important;
		clip-path: none !important;
		bottom: 20px !important;
		height: 100px !important;
		top: unset !important;
	}
	
	
	.wpd_screen_tablet .wpd_slider_logo {
		top: unset !important;
		bottom: 10px !important;
		right: 10px !important;
		width: 100px !important;
		height: auto !important;
		left: unset !important;
	}
	
	.wpd_screen_tablet  .fs_slider_cover_title {
		font-size: 20px !important;
		top: unset !important;
		bottom: 60px !important;
	}
	
	.wpd_screen_tablet  .fs_slider_cover_sub_title {
		font-size: 16px !important;
		top: unset !important;
		bottom: 30px !important;
	}
	
	.wpd_screen_tablet .fs_slider_title {
		left: 10px !important;
		right: unset !important;
		top: 40px !important;
		font-size: 20px !important;
	}
	
	.wpd_screen_tablet .fs_slider_sub_title {
		left: 10px !important;
		right: unset !important;
		top: 80px !important;
		font-size: 14px !important;
	}
		
	.wpd_screen_tablet .fs_slider_button {
		left: 10px !important;
		font-size: 16px !important;
	}
	
	.wpd_screen_tablet .fs-slide, .wpd_screen_tablet .fs-track {
		height: 250px !important;
	}
		
  </style>
  
  <div id="promo_banner_<?php echo $ident; ?>" class="wpd_promo_banner_container wpd_sample_display">

	<div class="wpd_banner_preview_container wpd_promo_banner " id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
			height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
			width: 100%;
			overflow: hidden;
			position: relative;
				
			
				">
	
		<div class="fade-slider" 
			     data-interval="<?php echo $wpd_insert_basic['interval'][0] * 1000; ?>" 
			     data-autoplay="true" 
				 aria-label="Galerie <?php echo $ident; ?> "
			>
			
			<div class="fs-track" 
				style="
						height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
				
					">
			  
			<?php					
				for($i = 1; $i <= $wpd_insert_basic['linum'][0]; $i++)
				{	
					
					?>
			
				    <div class="fs-slide" id="Slider-<?php echo $i;?>_PREVIEW"
					    style="
						    background-image: url(<?php echo   $wpd_insert_basic['sliderimage_'.$i][0]; ?>);
							height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
							overflow: hidden;
							background-repeat: no-repeat;
							background-position: <?php echo $wpd_insert_basic['sliderimage'.$i.'_bg_pos'][0];?>;
						    ">
							    							  
								<div class="fs_slider_title <?php echo $wpd_insert_basic['slidertitle'.$i.'_animation'][0].'_'.$ident;?>" id="Slidertitle<?php echo $i;?>_PREVIEW" 
									style="
										font-size: <?php echo $wpd_insert_basic['slidertitle'.$i.'_font_size'][0];?>px;
										font-family: <?php echo   $wpd_insert_basic['slidertitle'.$i.'_fontfamily'][0];?>;
										color: <?php echo   $wpd_insert_basic['slidertitle'. $i .'_color'][0];?>;
										position: absolute;
										top: <?php echo  $wpd_insert_basic['slidertitle'. $i .'_margin_ver'][0];?>px;  	  
										left: <?php echo  $wpd_insert_basic['slidertitle'. $i .'_margin_hor'][0];?>px;  
										background: <?php echo $wpd_insert_basic['slidertitle'.$i.'_bg'][0]; ?>;	
										padding: <?php echo $wpd_insert_basic['slidertitle'.$i.'_padding'][0]; ?>px;  
										line-height: 1.2em;
									">
									<?php echo  $wpd_insert_basic['slidertitle'.$i][0] ?>
							
								</div>
								      
								      
								<div class="fs_slider_sub_title <?php echo $wpd_insert_basic['slidersubtitle'.$i.'_animation'][0].'_'.$ident;?>" id="Slidersubtitle<?php echo $i;?>_PREVIEW" 
									style="
										font-size: <?php echo $wpd_insert_basic['slidersubtitle'.$i.'_font_size'][0];?>px;
										font-family: <?php echo   $wpd_insert_basic['slidersubtitle'.$i.'_fontfamily'][0];?>;
										color: <?php echo   $wpd_insert_basic['slidersubtitle'. $i .'_color'][0];?>;
										position: absolute;
										top: <?php echo  $wpd_insert_basic['slidersubtitle'. $i .'_margin_ver'][0];?>px;  	  
										left: <?php echo  $wpd_insert_basic['slidersubtitle'. $i .'_margin_hor'][0];?>px;
										background: <?php echo $wpd_insert_basic['slidersubtitle'.$i.'_bg'][0]; ?>;	
										padding: <?php echo $wpd_insert_basic['slidersubtitle'.$i.'_padding'][0]; ?>px;  
										line-height: 1.2em;
										
									">
									<?php echo  $wpd_insert_basic['slidersubtitle'.$i][0] ?>
							
								</div>
								<?php
									if(!empty($wpd_insert_basic['sliderbutton'.$i.'_link'][0]))
									{
								?>		
								
										<a class="fs_slider_button <?php echo $wpd_insert_basic['sliderbutton'.$i.'_animation'][0].'_'.$ident;?>" id="Sliderbutton<?php echo $i;?>_PREVIEW" 
											style="
												font-size: <?php echo $wpd_insert_basic['sliderbutton'.$i.'_font_size'][0];?>px;
												font-family: <?php echo   $wpd_insert_basic['sliderbutton'.$i.'_fontfamily'][0];?>;
												color: <?php echo   $wpd_insert_basic['sliderbutton'. $i .'_color'][0];?> !important;
												position: absolute;
												top: <?php echo  $wpd_insert_basic['sliderbutton'. $i .'_margin_ver'][0];?>px;  	  
												left: <?php echo  $wpd_insert_basic['sliderbutton'. $i .'_margin_hor'][0];?>px; 
												background: <?php echo  $wpd_insert_basic['sliderbutton'. $i .'_bg'][0];?> !important;  
												padding: <?php echo  $wpd_insert_basic['sliderbutton'. $i .'_padding'][0];?>px;  	  
												text-decoration: none;
												line-height: 1.2em;
												
											"
											href="<?php echo  $wpd_insert_basic['sliderbutton'.$i.'_link'][0] ?>"
											>
											<?php echo  $wpd_insert_basic['sliderbuttontitle'.$i][0] ?> <i class="<?php echo  $wpd_insert_basic['sliderbutton'.$i.'_icon'][0]; ?>"></i>
											
										</a>
								<?php		
									}	
								?>	
				      
				      
				    </div>
					 <?php
				 }
				 ?>   
					 
			</div>
		
			<div class="fs-dots" aria-label="Navigation"></div>

		</div>
		
		
		<div class="fs_slider_cover"
			style="
					background: <?php echo $wpd_insert_basic["cover_bg"][0]; ?>; 
					width: <?php echo $wpd_insert_basic["cover_width"][0];?>px;
					height: <?php echo $wpd_insert_basic["cover_height"][0];?>px;
					clip-path: polygon(0 0, 100% 0,<?php echo $wpd_insert_basic["cover_oblique"][0];?>% 100%, 0% 100%);
					position: absolute;
					top: 0px;
			">
			<div id="Covertitle_PREVIEW" class="fs_slider_cover_title"
				style="
						font-size: <?php echo $wpd_insert_basic["cover_title_font_size"][0];?>px ; 
						color: <?php echo $wpd_insert_basic["cover_title_color"][0];?> !important;
						top: <?php echo $wpd_insert_basic["cover_title_margin_ver"][0];?>px ;
						left: <?php echo $wpd_insert_basic["cover_title_margin_hor"][0];?>px ;
						font-family: <?php echo $wpd_insert_basic["cover_title_font_family"][0];?> !important;
						line-height: 1.2em;
						position: absolute !important;
					
					">
						
					<?php echo  $wpd_insert_basic['cover_title'][0]; ?>
			</div>
			
			<div id="Cover-Subtitle_PREVIEW" class="fs_slider_cover_sub_title"
				style="
						font-size: <?php echo $wpd_insert_basic["cover_sub_title_font_size"][0];?>px ; 
						color: <?php echo $wpd_insert_basic["cover_sub_title_color"][0];?> !important;
						top: <?php echo $wpd_insert_basic["cover_sub_title_margin_ver"][0];?>px ;
						left: <?php echo $wpd_insert_basic["cover_sub_title_margin_hor"][0];?>px ;
						font-family: <?php echo $wpd_insert_basic["cover_sub_title_font_family"][0];?> !important;
						line-height: 1.2em;
						position: absolute !important;
						">
					
					<?php echo $wpd_insert_basic['cover_sub_title'][0]; ?>
				
			</div>
				
			
			<div id="Logo_PREVIEW" class="wpd_slider_logo"
				style="
					left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px ;
					top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px ;
					width: <?php echo $wpd_insert_basic["logo_width"][0];?>px;
					height: auto;
					position: absolute;	
					">
				<img  style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
			</div>
		</div>
				
	</div>	
  </div>  
  
<script>
class FadeSlider {
  constructor(root) {
    this.root = root;
    this.track = root.querySelector('.fs-track');
    this.slides = Array.from(root.querySelectorAll('.fs-slide'));
    this.prevBtn = root.querySelector('.fs-prev');
    this.nextBtn = root.querySelector('.fs-next');
    this.dotsWrap = root.querySelector('.fs-dots');

    this.index = 0;
    this.autoplay = (root.dataset.autoplay || 'false') === 'true';
    this.interval = parseInt(root.dataset.interval || '4000', 10);
    this.timer = null;

    this.setupA11y();
    this.buildDots();
    this.bindEvents();
    this.show(0, false);
    if (this.autoplay) this.play();
  }

  setupA11y() {
    this.root.setAttribute('role', 'region');
    this.root.setAttribute('aria-roledescription', 'carousel');
    this.slides.forEach((el, i) => {
      el.setAttribute('role', 'group');
      el.setAttribute('aria-label', `Slide ${i+1} von ${this.slides.length}`);
    });
  }

  buildDots() {
    this.dots = this.slides.map((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'fs-dot';
      b.setAttribute('aria-label', `Zu Slide ${i+1}`);
      b.addEventListener('click', () => this.show(i));
      this.dotsWrap.appendChild(b);
      return b;
    });
  }

  bindEvents() {
    this.prevBtn?.addEventListener('click', () => this.prev());
    this.nextBtn?.addEventListener('click', () => this.next());

    // Pause/Resume bei Hover (nur wenn autoplay)
    if (this.autoplay) {
      this.root.addEventListener('mouseenter', () => this.pause());
      this.root.addEventListener('mouseleave', () => this.play());
      document.addEventListener('visibilitychange', () => {
        document.hidden ? this.pause() : this.play();
      });
    }

    // Keyboard (links/rechts)
    this.root.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') { e.preventDefault(); this.prev(); }
      if (e.key === 'ArrowRight') { e.preventDefault(); this.next(); }
    });
    this.root.tabIndex = 0;

    // Touch/Pointer Swipe (einfach)
    let startX = 0, isPointer = false;
    const onStart = (e) => { isPointer = true; startX = (e.touches ? e.touches[0].clientX : e.clientX); };
    const onMove  = (e) => { if (!isPointer) return; };
    const onEnd   = (e) => {
      if (!isPointer) return;
      const x = (e.changedTouches ? e.changedTouches[0].clientX : e.clientX);
      const dx = x - startX;
      if (Math.abs(dx) > 40) dx < 0 ? this.next() : this.prev();
      isPointer = false;
    };
    this.track.addEventListener('pointerdown', onStart);
    this.track.addEventListener('pointerup', onEnd);
    this.track.addEventListener('touchstart', onStart, {passive:true});
    this.track.addEventListener('touchend', onEnd);
  }

  show(i, restartAuto = true) {
    if (i < 0) i = this.slides.length - 1;
    if (i >= this.slides.length) i = 0;
    this.slides.forEach((el, idx) => el.classList.toggle('is-active', idx === i));
    if (this.dots) this.dots.forEach((d, idx) => d.classList.toggle('is-active', idx === i));
    this.index = i;
    if (restartAuto && this.autoplay) { this.pause(); this.play(); }
  }

  next() { this.show(this.index + 1); }
  prev() { this.show(this.index - 1); }

  play() {
    if (this.timer) return;
    this.timer = setInterval(() => this.next(), this.interval);
  }
  pause() {
    clearInterval(this.timer);
    this.timer = null;
  }
}

// Init für alle Instanzen auf der Seite
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.fade-slider').forEach(el => new FadeSlider(el));
});





</script>
  
<script>


const targetDiv_<?php echo $ident; ?> = document.getElementById('promo_banner_<?php echo $ident; ?>');


function checkWidthAndToggleClass_<?php echo $ident; ?>() {
  const width = targetDiv_<?php echo $ident; ?>.getBoundingClientRect().width;
  if (width < 375) {
    targetDiv_<?php echo $ident; ?>.classList.add("wpd_screen_mobile");
  } else {
    targetDiv_<?php echo $ident; ?>.classList.remove("wpd_screen_mobile");
  }
  
  if (width < 650) {
    targetDiv_<?php echo $ident; ?>.classList.add("wpd_screen_tablet");
  } else {
    targetDiv_<?php echo $ident; ?>.classList.remove("wpd_screen_tablet");
  }

}

window.addEventListener('resize', checkWidthAndToggleClass_<?php echo $ident; ?>);
window.addEventListener('load', checkWidthAndToggleClass_<?php echo $ident; ?>);

const resizeObserver_<?php echo $ident; ?> = new ResizeObserver(() => {
  checkWidthAndToggleClass_<?php echo $ident; ?>();
});

resizeObserver_<?php echo $ident; ?>.observe(targetDiv_<?php echo $ident; ?>);

    
  
</script>

	


		
	
