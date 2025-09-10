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
			
			'controller'			=> 'Background,Logo,Slider-1,Slider-2,Slider-3',
					
			
			'bg_height'				=> [570,'Background','range','bg_height','Banner height','style.height',"'px'"],
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			
					
			'slidertitle_font_family'	=> ['Tahoma, sans-serif','Slidertitle','select','slidertitle_font_family','Title font family','style.fontFamily','Font_family'],
			'slidertitle_color'		 	=> ['#ffffff','Slidertitle','color','slidertitle_color','Title font color','style.color'],
			'slidertitle_text_stroke'	=> [0,'Slidertitle','range','title_text_stroke', 'Title Text Stroke','style.webkitTextStrokeWidth',"'px'"],
			'slidertitle_line_height'	=> [20,'Slidertitle','range','slidertitle_line_height','Title Line height','style.lineHeight'],
			'slidertitle_width'			=> [140,'Slidertitle','range','slidertitle_width','Slider width','style.width',"'px'"],
			'slidertitle_height'		=> [30,'Slidertitle','range','slidertitle_height','Slider height','style.height',"'px'"],
			'slidertitle_hor'			=> [30,'Slidertitle','range','slidertitle_hor','Margin horizontal','style.left',"'px'"],
			'slidertitle_ver'			=> [40,'Slidertitle','range','slidertitle_ver','Margin vertical','style.top',"'px'"],

			'sliderdescription_font_size'		=> [14,'Sliderdescription','range','sliderdescription_font_size','Title font size','style.fontSize',"'px'"],
			'sliderdescription_font_family'		=> ['Tahoma, sans-serif','Sliderdescription','select','sliderdescription_font_family','Title font family','style.fontFamily','Font_family'],
			'sliderdescription_color'		 	=> ['#ffffff','Sliderdescription','color','sliderdescription_color','Title font color','style.color'],
			'sliderdescription_line_height'		=> [14,'Sliderdescription','range','sliderdescription_line_height','Title Line height','style.lineHeight'],
			'sliderdescription_width'			=> [140,'Sliderdescription','range','sliderdescription_width','Sliderdescription width','style.width',"'px'"],
			'sliderdescription_height'			=> [30,'Sliderdescription','range','sliderdescription_height','Sliderdescription height','style.height',"'px'"],
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [12,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [550,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [130,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
			'linum'				=> 3,
		);
		
for ($i = 1; $i <= $wpd_insert_basic['linum']; $i++) {
    $wpd_insert_basic['cs_image_'.$i] = [
        'https://wp-display.com/wp-content/uploads/mountainbike.webp',
        'Slider-'.$i,
        'button',
        'cs_image_'.$i,
        'Image Slider '.$i
    ];
    
    $wpd_insert_basic['cs_title_'.$i] = [
        'Slider Title'.$i,
        'Slider-'.$i,
        'text',
        'cs_title_'.$i,
        'Title Slider '.$i,
        'innerHTML'
    ];
    
    $wpd_insert_basic['cs_desc_sub_'.$i] = [
        'Slider Description'.$i,
        'Slider-'.$i,
        'text',
        'cs_desc_sub_'.$i,
        'Description Slider '.$i,
        'innerHTML'
    ];
    
    $wpd_insert_basic['cs_link_'.$i] = [
        '',
        'Slider-'.$i,
        'text',
        'cs_link_'.$i,
        'Link Slider '.$i
    ];
    
    $wpd_insert_basic['slidertitle_font_size_'.$i] = [
        '20',
        'Slider-'.$i,
        'range',
        'slidertitle_font_size_'.$i,
        'Title font size' .$i,
        'style.fontSize',
        "'px'"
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

    .slider-container {
      position: relative;
      width: 100%;
      overflow: hidden;
    }

    .cs_slider_track {
      display: flex;
      transition: transform 0.5s ease-in-out;
      height: 100%;
    }

	.slide {
	  flex: 0 0 100%; 
	  height: 100%;
	  position: relative;
	  display: flex;
	  justify-content: center;
	  align-items: center;
	  color: white;
	  background-repeat: no-repeat;
	  background-size: cover;
	  background-position: center;
	}
	
    .slide-title,
    .slide-subtext-1,
    .slide-subtext-2 {
      opacity: 0;
      transition: all 0.6s ease;
    }

    .slide-title {
      transform: translateX(-40px);
    }

    .slide.active .slide-title {
      transform: translateX(0);
      opacity: 1;
      transition-delay: 0.2s;
    }

    .slide-subtext-1 {
      transform: translateY(30px);
    }

    .slide.active .slide-subtext-1 {
      transform: translateY(0);
      opacity: 1;
      transition-delay: 0.7s;
    }

    .slide-subtext-2 {
      transform: translateX(40px);
    }

    .slide.active .slide-subtext-2 {
      transform: translateX(0);
      opacity: 1;
      transition-delay: 1.2s;
    }

    .dots {
      position: absolute;
      bottom: 15px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 10px;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: #999999;
      cursor: pointer;
    }

    .dot.active {
      background-color: #222222;
    }

    .nav-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      font-size: 2rem;
      background: rgba(0, 0, 0, 0.5);
      color: white;
      padding: 0.4em 0.6em;
      cursor: pointer;
      opacity: 0;
      transition: opacity 0.3s ease;
      user-select: none;
    }

    .slider-container:hover .nav-arrow {
      opacity: 1;
    }

    .nav-left {
      left: 10px;
    }

    .nav-right {
      right: 10px;
    }
       
    .wpd_slide_description {
      transform: translateY(40px);
      transition: opacity 0.9s ease, transform 0.9s ease;
      line-height: 2.5em;
      padding: 20px;
    }

    .slide.active .wpd_slide_description {
      opacity: 1;
      transform: translateY(-60px) !important;
    }

    .wpd_slide_description.exit {
      opacity: 0 !important;
      transform: translateY(40px) !important;
    }

    
    
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
	 .no_ani #slider_<?php echo $ident; ?> #sliderTrack_<?php echo $ident; ?> {
	  transform: translateX(0%) !important;
	}
	
	.no_ani #slider_<?php echo $ident; ?> #sliderTrack_<?php echo $ident; ?> .slide:not(:first-child) {
	  display: none !important;
	}
	
	.no_ani .wpd_slide_description.exit, .no_ani .slide.active .wpd_slide_description  {
		transform: translateY(-90px) !important;
	}
	
	.wpd_screen_tablet .wpd_logo_container_<?php echo $ident; ?> {
		display: none;
	}
	
	.wpd_logo_container_mobile_<?php echo $ident; ?> {
		display: none;
	}
	
	.wpd_screen_tablet .wpd_logo_container_mobile_<?php echo $ident; ?> {
		display: block; 
		position: absolute;
		top: 10px;
		left: 50%;
		transform: translate(-50%, 0);
		text-align: center;
	}
	
	.wpd_screen_tablet .wpd_logo_container_mobile_<?php echo $ident; ?> img {
		width: 50%;
		margin: auto;
	}
	
	.wpd_screen_mobile .wpd_logo_container_mobile_<?php echo $ident; ?> img {
		width: 80%;
		margin: auto;
	}
	
	.wpd_screen_mobile .wpd_slide_description {
		width: 100% !important;
		margin: 0px !important;
		position: unset !important;
		margin-top: 100% !important;
	}
		
  </style>
  
  <div id="custom_slider_<?php echo $ident; ?>" class="wpd_sample_display">

	<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
			height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
			width: 100%;
			overflow: hidden;
			position: relative;
				
			
				">
	
		<div class="slider-container" id="slider_<?php echo $ident; ?>">
			<div class="cs_slider_track" id="sliderTrack_<?php echo $ident; ?>">
			  
			<?php					
				for($im = 1; $im <= $wpd_insert_basic['linum']; $im++)
				{	
					
					?>
			
				    <div class="nr_<?php echo $im;?> slide" id="slider_<?php echo $ident; ?>"
					    style="
						    background-image: url(<?php echo $wpd_insert_basic["cs_image_".$im][0]; ?>);
							height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
						    ">
							    
				   	    
						  
							<div class="" id="Slider-<?php echo $im;?>_PREVIEW" 
								style="
									font-size: <?php echo $wpd_insert_basic["slidertitle_font_size_".$im][0];?>px !important;
									line-height: <?php echo $wpd_insert_basic["slidertitle_line_height"][0];?>px !important;
									font-family: <?php echo $wpd_insert_basic["slidertitle_font_family"][0];?> !important;
									color: <?php echo $wpd_insert_basic["slidertitle_color"][0];?> !important;
									width: <?php echo $wpd_insert_basic["slidertitle_width"][0];?>px !important;
									position: absolute;
									top: <?php echo $wpd_insert_basic["slidertitle_ver"][0];?>px !important;  	  
									left: <?php echo $wpd_insert_basic["slidertitle_hor"][0];?>px !important;  
									
								">
								<?php echo $im ?>
						
							</div>
							      
							      
							<div class="" <?php echo ($im == 1) ? 'id="Sliderdescription_PREVIEW"' : ''; ?>  
								style="
									font-size: <?php echo $wpd_insert_basic["sliderdescription_font_size"][0];?>px !important;
									line-height: <?php echo $wpd_insert_basic["sliderdescription_line_height"][0];?>px !important;
									font-family: <?php echo $wpd_insert_basic["sliderdescription_font_family"][0];?> !important;
									color: <?php echo $wpd_insert_basic["sliderdescription_color"][0];?> !important;
									width: <?php echo $wpd_insert_basic["sliderdescription_width"][0];?>px !important;
									height: <?php echo $wpd_insert_basic["sliderdescription_height"][0];?>px !important;
										
								">
									<?php echo $wpd_insert_basic["cs_desc_sub_".$im][0]; ?>
							</div>
						
						
				      
				      
					<?php
						if(!empty($wpd_insert_basic["cs_link_".$im][0]))
						{
							?>
								<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["cs_link_".$im][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
							<?php
						}
						
						?>
				    </div>
					 <?php
				 }
				 ?>   
					 
			</div>
		
			<div class="nav-arrow nav-left" id="prevBtn_<?php echo $ident; ?>">❮</div>
			<div class="nav-arrow nav-right" id="nextBtn_<?php echo $ident; ?>">❯</div>
			
			<div class="dots" id="dotsContainer_<?php echo $ident; ?>"></div>
		</div>
		<div id="Logo_PREVIEW" class="wpd_logo_container_<?php echo $ident; ?>"
			style="
				left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
				top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
				width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
				height: auto;
				position: absolute;	
				">
			<img  style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
		</div>
		
		<div class="wpd_logo_container_mobile_<?php echo $ident; ?>">
			<img src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
		</div>
		
	</div>	
  </div>
	

<script>
	const track_<?php echo $ident; ?> = document.getElementById('sliderTrack_<?php echo $ident; ?>');
	const dotsContainer_<?php echo $ident; ?> = document.getElementById('dotsContainer_<?php echo $ident; ?>');
	const slider_<?php echo $ident; ?> = document.getElementById('slider_<?php echo $ident; ?>');
	const slides_<?php echo $ident; ?> = track_<?php echo $ident; ?>.children;
	const totalSlides_<?php echo $ident; ?> = <?php echo $wpd_insert_basic['linum']; ?>;
	
	slides_<?php echo $ident; ?>[0].classList.add('active');
	
	let currentIndex_<?php echo $ident; ?> = 0;
	window['interval_<?php echo $ident; ?>'] = null;
	
	for (let i = 0; i < totalSlides_<?php echo $ident; ?>; i++) {
	  const dot_<?php echo $ident; ?> = document.createElement('div');
	  dot_<?php echo $ident; ?>.classList.add('dot');
	  if (i === 0) dot_<?php echo $ident; ?>.classList.add('active');
	  dot_<?php echo $ident; ?>.addEventListener('click', () => moveToSlide_<?php echo $ident; ?>(i));
	  dotsContainer_<?php echo $ident; ?>.appendChild(dot_<?php echo $ident; ?>);
	}
	
	const dots_<?php echo $ident; ?> = dotsContainer_<?php echo $ident; ?>.children;
	
	function moveToSlide_<?php echo $ident; ?>(index) {
	  const currentSlide_<?php echo $ident; ?> = slides_<?php echo $ident; ?>[currentIndex_<?php echo $ident; ?>];
	  const nextSlide_<?php echo $ident; ?> = slides_<?php echo $ident; ?>[index];
	  const currentDescription_<?php echo $ident; ?> = currentSlide_<?php echo $ident; ?>.querySelector('.wpd_slide_description');
	  const nextDescription_<?php echo $ident; ?> = nextSlide_<?php echo $ident; ?>.querySelector('.wpd_slide_description');
	
	  if (currentDescription_<?php echo $ident; ?>) {
	    currentDescription_<?php echo $ident; ?>.classList.add('exit');
	  }
	
	  setTimeout(() => {
	    track_<?php echo $ident; ?>.style.transform = `translateX(-${index * 100}%)`;
	
	    dots_<?php echo $ident; ?>[currentIndex_<?php echo $ident; ?>].classList.remove('active');
	    dots_<?php echo $ident; ?>[index].classList.add('active');
	
	    currentSlide_<?php echo $ident; ?>.classList.remove('active');
	    nextSlide_<?php echo $ident; ?>.classList.add('active');
	
	    if (nextDescription_<?php echo $ident; ?>) {
	      nextDescription_<?php echo $ident; ?>.classList.remove('exit');
	    }
	
	    currentIndex_<?php echo $ident; ?> = index;
	  }, 100);
	
	  resetInterval_<?php echo $ident; ?>();
	}
	
	function nextSlide_<?php echo $ident; ?>() {
	  const nextIndex_<?php echo $ident; ?> = (currentIndex_<?php echo $ident; ?> + 1) % totalSlides_<?php echo $ident; ?>;
	  moveToSlide_<?php echo $ident; ?>(nextIndex_<?php echo $ident; ?>);
	}
	
	function prevSlide_<?php echo $ident; ?>() {
	  const prevIndex_<?php echo $ident; ?> = (currentIndex_<?php echo $ident; ?> - 1 + totalSlides_<?php echo $ident; ?>) % totalSlides_<?php echo $ident; ?>;
	  moveToSlide_<?php echo $ident; ?>(prevIndex_<?php echo $ident; ?>);
	}
	
	function resetInterval_<?php echo $ident; ?>() {
	  clearInterval(window['interval_<?php echo $ident; ?>']);
	  window['interval_<?php echo $ident; ?>'] = setInterval(nextSlide_<?php echo $ident; ?>, 5000);
	}
	
	resetInterval_<?php echo $ident; ?>();
	
	document.getElementById('nextBtn_<?php echo $ident; ?>').addEventListener('click', nextSlide_<?php echo $ident; ?>);
	document.getElementById('prevBtn_<?php echo $ident; ?>').addEventListener('click', prevSlide_<?php echo $ident; ?>);
	

	function StopAnySlider()
	{
		clearInterval(window['interval_<?php echo $ident; ?>']);
	}
	
	function StartAnySlider()
	{
		resetInterval_<?php echo $ident; ?>();
	}
	
		slider_<?php echo $ident; ?>.addEventListener('mouseenter', () => clearInterval(window['interval_<?php echo $ident; ?>']));
		slider_<?php echo $ident; ?>.addEventListener('mouseleave', resetInterval_<?php echo $ident; ?>);
	
	console.log(touch);


 
	const targetDiv_<?php echo $ident; ?> = document.getElementById('custom_slider_<?php echo $ident; ?>');
    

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

    resizeObserver_<?php echo $ident; ?>.observe(targetDiv);
    
      
  </script>

		
	
