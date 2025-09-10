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
			
			'controller'			=> 'Slider,Background,Logo',
					
			
			'linum'					=> [5,'Background','range','linum','Number of Slider','style',"'px'"],
			'interval'				=> [3,'Background','range','interval','Slider Intervall in secs','style'],
			'bg_height'				=> [570,'Background','range','bg_height','Banner height','style.height',"'px'"],
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			'main_color'			=> ['#000000','Background','Color','main_color', 'Main Color','style.color'],
			
					
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],			
			'logo_margin_hor'		=> [10,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [10,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [130,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
			
			
		);
		
for ($i = 1; $i <= $wpd_insert_basic['linum'][0]; $i++) 
{
	
    $wpd_insert_basic['sliderimage_'.$i] = [
        'https://wp-display.com/wp-content/uploads/mountainbike.webp',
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
        'Slider Title',
        'Slidertitle'.$i,
        'text',
        'slidertitle'.$i,
        'Title Slider '.$i,
        'innerHTML'
    ];

    
        $wpd_insert_basic['slidertitle'. $i .'_margin_ver'] = [
        '140',
        'Slidertitle'.$i,
        'range',
        'slidertitle'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['slidertitle'. $i .'_margin_hor'] = [
        '140',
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
        'heart_beat',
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
        '240',
        'Slidersubtitle'.$i,
        'range',
        'slidersubtitle'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['slidersubtitle'. $i .'_margin_hor'] = [
        '140',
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
        'heart_beat',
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
        '340',
        'Sliderbutton'.$i,
        'range',
        'sliderbutton'. $i .'_margin_ver',
        'Margin vertical','style.top',"'px'"
        
    ];

        $wpd_insert_basic['sliderbutton'. $i .'_margin_hor'] = [
        '140',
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
        '',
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
        'heart_beat',
        'Sliderbutton'.$i,
        'select',
        'sliderbutton'.$i.'_animation',
        'Button Animation','',''
        
    ];    
    
			
			
}		
		
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
?>


<?php
	$ident_var = 'simpleslider117';
	$ident = str_shuffle($ident_var).date('H');
	
	
	
	?>

  <style>
	.wpd-slider{position:relative;overflow:hidden;height: 100%;}
	.wpd-slider-track{display:flex;transition:transform .4s ease;will-change:transform}
	.wpd-slide{flex:0 0 100%;position:relative;background-size:cover;}
	.wpd-prev,.wpd-next{
	  position:absolute;top:50%;transform:translateY(-50%);
	  z-index:20;border:0;background:rgba(0,0,0,.4);color:#fff;
	  width:36px;height:36px;border-radius:18px;cursor:pointer
	}
	.wpd-prev{left:8px; font-size: 1.5em;}
	.wpd-next{right:8px; font-size: 1.5em;}
	.wpd-dots{position:absolute;left:50%;bottom:12px;transform:translateX(-50%);
	  display:flex;gap:8px;z-index:20}
	.wpd-dots .dot{width:10px;height:10px;border-radius:50%;border:0;background:#bbb;cursor:pointer}
	.wpd-dots .dot[aria-current="true"]{background:#222}
	
	.wpd_overlay{position:absolute;inset:0;z-index:5}
	.wpd_slider_button {transition: all 0.5s;}
	.wpd_slider_button:hover {opacity: 0.6;}
	.wpd_slider_moblie_description {display: none;}
	
	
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
  
  <div id="simple_slider_<?php echo $ident; ?>" class="wpd_sample_display">

	<div class="wpd_banner_preview_container wpd_slider_container" id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
			height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
			width: 100%;
			overflow: hidden;
			position: relative;
				
			
				">
	
			
		<div class="wpd-slider" 
			     data-interval="<?php echo $wpd_insert_basic['interval'][0] * 1000; ?>" 
			     data-autoplay="true" 
			     data-pause-on-hover="true"
			>
			
			<div class="wpd-slider-track" id="wpd-slider-track" >
			  
			<?php					
				for($i = 1; $i <= $wpd_insert_basic['linum'][0]; $i++)
				{	
					
					?>
			
				    <div class="wpd-slide" id="Slider-<?php echo $i;?>_PREVIEW"
					    style="
						    background-image: url(<?php echo   $wpd_insert_basic['sliderimage_'.$i][0]; ?>);
							height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
							overflow: hidden;
							background-repeat: no-repeat;
							background-position: <?php echo $wpd_insert_basic['sliderimage'.$i.'_bg_pos'][0];?>;
						    ">
							    							  
								<div class="wpd_slider_title <?php echo $wpd_insert_basic['slidertitle'.$i.'_animation'][0].'_'.$ident;?>" id="Slidertitle<?php echo $i;?>_PREVIEW" 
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
								      
								      
								<div class="wpd_slider_sub_title <?php echo $wpd_insert_basic['slidersubtitle'.$i.'_animation'][0].'_'.$ident;?>" id="Slidersubtitle<?php echo $i;?>_PREVIEW" 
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
								
										<a class="wpd_slider_button wpd_button <?php echo $wpd_insert_basic['sliderbutton'.$i.'_animation'][0].'_'.$ident;?>" id="Sliderbutton<?php echo $i;?>_PREVIEW" 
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
									<div class="wpd_slider_moblie_description">
										<div class="wpd_slider_mobile_img"
										    style="
											    background-image: url(<?php echo   $wpd_insert_basic['sliderimage_'.$i][0]; ?>);
												background-repeat: no-repeat;
												background-position: <?php echo $wpd_insert_basic['sliderimage'.$i.'_bg_pos'][0];?>;
											    ">
										</div>
								
										<div class="wpd_slider_mobile_title"
											style="
												font-size:1.2em;
												color: <?php echo   $wpd_insert_basic['main_color'][0];?> !important;
												line-height: 1.2em;
												padding: 10px;
											">
											<?php echo  $wpd_insert_basic['slidertitle'.$i][0] ?>
									
										</div>
										<div class="wpd_slider_mobile_sub_title"
											style="
												font-size: 1em;
												color: <?php echo   $wpd_insert_basic['main_color'][0];?> !important;
												line-height: 1.2em;
												padding: 10px;
												margin-bottom: 10px;
											">
											<?php echo  $wpd_insert_basic['slidersubtitle'.$i][0] ?>
										</div>
										
										<?php
											if(!empty($wpd_insert_basic['sliderbutton'.$i.'_link'][0]))
											{
												?>
													<a class="wpd_slider_mobile_button" 
														style="
															font-family: <?php echo   $wpd_insert_basic['sliderbutton'.$i.'_fontfamily'][0];?>;
															color: <?php echo   $wpd_insert_basic['sliderbutton'. $i .'_color'][0];?> !important;
															background: <?php echo  $wpd_insert_basic['sliderbutton'. $i .'_bg'][0];?> !important;  
															padding: 5px;  	  
															text-decoration: none;
															line-height: 1.2em;
															font-size: 1em;
															margin: 10px;
															
														"
														href="<?php echo  $wpd_insert_basic['sliderbutton'.$i.'_link'][0]; ?>"
														>
														<?php echo  $wpd_insert_basic['sliderbuttontitle'.$i][0] ?> <i class="<?php echo  $wpd_insert_basic['sliderbutton'.$i.'_icon'][0]; ?>"></i>
														
													</a>
												
												<?php
											}
										?>	
											
									</div>
				      
				      
				    </div>
					 <?php
				 }
				 ?>   
					 
			</div>
		
			<button class="wpd-prev" type="button" aria-label="Previous slide">‹</button>
			<button class="wpd-next" type="button" aria-label="Next slide">›</button>
			<div class="wpd-dots" aria-label="Slide pagination"></div>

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
  
  
  
  
  
	


		
	
