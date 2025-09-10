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
			
			'controller'			=> 'Slider 1,Slider 2,Slider 3,Slider-Background,Background,Logo,Slider-Content,Slider-Title,Slider-Description',
					
			
			'bg_height'				=> [570,'Background','range','bg_height','Banner height','style.height',"'px'"],
			
			
			
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			
			'slide_content_bg'		=> ['#000000','Slider-Content','color','slide_content_bg','Slider Content Background','style.background'],
			'slide_content_hor'		=> [20,'Slider-Content','range','slide_content_hor','Margin horizontal','style.left',"'%'"],
			'slide_content_ver'		=> [80,'Slider-Content','range','slide_content_ver','Margin vertical','style.top',"'%'"],
			'slide_content_padding'	=> [15,'Slider-Content','range','slide_content_padding','Padding','style.padding',"'px'"],
			'slide_content_opacity'	=> [0.8,'Slider-Content','range','slide_content_opacity','Slider Content opacity','style.opacity'],
			
			'slide_background_pos'	=> [-50,'Slider-Background','range','slide_background_pos','Slider BG position','style.backgroundPositionY',"'px'"],
			

			'post_title_font_size'	=> [40,'Slider-Title','range','post_title_font_size','Title font size','style.fontSize',"'px'"],
			'post_title_font_family' => ['Tahoma, sans-serif','Slider-Title','select','post_title_font_family','Title font family','style.fontFamily','Font_family'],
			'post_title_color'		 => ['#ffffff','Slider-Title','color','post_title_color','Title font color','style.color'],
			'post_title_text_stroke' => [2,'Slider-Title','range','title_text_stroke', 'Title Text Stroke','style.webkitTextStrokeWidth',"'px'"],
			'post_title_line_height'	=>[2,'Slider-Title','range','post_title_line_height','Title Line height','style.lineHeight'],
			
			'post_desc_sub_font_size'	=> [18,'Slider-Description','range','post_desc_sub_font_size','Desc 2 font size','style.fontSize',"'px'"],
			
			'logo'						=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [80,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'%'"],
			'logo_margin_ver'		=> [80,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'%'"],
			'logo_width'			=> [200,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);
		
for ($i = 1; $i <= 3; $i++) {
    $wpd_insert_basic['cs_image_'.$i] = [
        'https://wp-display.com/wp-content/uploads/mountainbike.webp',
        'Slider '.$i,
        'button',
        'cs_image_'.$i,
        'Image Slider '.$i
    ];
    
    $wpd_insert_basic['cs_title_'.$i] = [
        'Slider Title'.$i,
        'Slider '.$i,
        'text',
        'cs_title_'.$i,
        'Title Slider '.$i,
        'innerHTML'
    ];
    
    $wpd_insert_basic['cs_desc_sub_'.$i] = [
        'Slider Description',
        'Slider '.$i,
        'text',
        'cs_desc_sub_'.$i,
        'Description Slider '.$i,
        'innerHTML'
    ];
    
    $wpd_insert_basic['cs_link_'.$i] = [
        '#',
        'Slider '.$i,
        'text',
        'cs_link_'.$i,
        'Link Slider '.$i
    ];
}		
		
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
	
	
		
?>





<?php
	$ident_var = 'abcdfluoxyz';
	$ident = str_shuffle($ident_var).date('H');
	
	$slinum = 3;
	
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
       
    .slide-description {
      transform: translateY(40px);
      transition: opacity 0.9s ease, transform 0.9s ease;
      line-height: 2.5em;
    }

    .slide.active .slide-description {
      opacity: 1;
      transform: translateY(-60px) !important;
    }

    .slide-description.exit {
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
	
	.no_ani .slide-description.exit, .no_ani .slide.active .slide-description  {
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
	
	.wpd_screen_mobile .slide-description {
		width: 100% !important;
		margin: 0px !important;
		position: unset !important;
		margin-top: 100% !important;
	}
		
  </style>
  
  <div id="custom_slider_<?php echo $ident; ?>">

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
				for($im = 1; $im <= $slinum; $im++)
				{	
					
					$title_font_max = $wpd_insert_basic["post_title_font_size"][0] .'px';
					$title_font_min = $wpd_insert_basic["post_title_font_size"][0] * 0.6 .'px';
					
					$desc_font_max = $wpd_insert_basic["post_desc_sub_font_size"][0] .'px';
					$desc_font_min = $wpd_insert_basic["post_desc_sub_font_size"][0] * 0.6 .'px';
					?>
			
				    <div class="slide" <?php echo ($im == 1) ? 'id="Slider-Background_PREVIEW"' : ''; ?>
					    style="
						    background-image: url(<?php echo $wpd_insert_basic["cs_image_".$im][0]; ?>);
							height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
							background-position-y:  <?php echo $wpd_insert_basic["slide_background_pos"][0];?>px;
						    ">
				      <div class="slide-description" id="Slider-Content_PREVIEW"
					    style="
						    padding: <?php echo $wpd_insert_basic["slide_content_padding"][0];?>px !important; 
							background-color: <?php echo $wpd_insert_basic["slide_content_bg"][0];?> !important;  
							top: <?php echo $wpd_insert_basic["slide_content_ver"][0];?>% !important;  	  
							left: <?php echo $wpd_insert_basic["slide_content_hor"][0];?>% !important;  
							opacity:  <?php echo $wpd_insert_basic["slide_content_opacity"][0];?> !important; 
							position: absolute;
							width: initial;
							height: auto;
								
							    ">
					      
							<div <?php echo ($im == 1) ? 'id="Slider-Title_PREVIEW"' : ''; ?> style="
								font-size: clamp( <?php echo  $title_font_min; ?>, 2vw, <?php echo  $title_font_max; ?>);
								font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
								color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
								-webkit-text-stroke-width: <?php echo $wpd_insert_basic["post_title_text_stroke"][0];?>px !important;
								line-height: <?php echo $wpd_insert_basic["post_title_line_height"][0];?> !important;
									
							"><?php echo $wpd_insert_basic["cs_title_".$im][0]; ?>
							</div>
							      
							      
							<div <?php echo ($im == 1) ? 'id="Slider-Description_PREVIEW"' : ''; ?>  style="
								font-size: clamp( <?php echo  $desc_font_min; ?>, 2vw, <?php echo  $desc_font_max; ?>);
								font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
								color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
									
							"><?php echo $wpd_insert_basic["cs_desc_sub_".$im][0]; ?>
							</div>
			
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
				left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>% !important;
				top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>% !important;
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
  const track = document.getElementById('sliderTrack_<?php echo $ident; ?>');
  const dotsContainer_<?php echo $ident; ?> = document.getElementById('dotsContainer_<?php echo $ident; ?>');
  const slider = document.getElementById('slider_<?php echo $ident; ?>');
  const slides = track.children;
  const totalSlides = slides.length;

  slides[0].classList.add('active');

  let currentIndex = 0;
  window.interval = null;

  for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => moveToSlide(i));
    dotsContainer_<?php echo $ident; ?>.appendChild(dot);
  }

  const dots = dotsContainer_<?php echo $ident; ?>.children;

    function moveToSlide(index) {
      const currentSlide = slides[currentIndex];
      const nextSlide = slides[index];
      const currentDescription = currentSlide.querySelector('.slide-description');
      const nextDescription = nextSlide.querySelector('.slide-description');

      if (currentDescription) {
        currentDescription.classList.add('exit');
      }

      setTimeout(() => {
        track.style.transform = `translateX(-${index * 100}%)`;

        dots[currentIndex].classList.remove('active');
        dots[index].classList.add('active');

        currentSlide.classList.remove('active');
        nextSlide.classList.add('active');

        if (nextDescription) {
          nextDescription.classList.remove('exit');
        }

        currentIndex = index;
      }, 700);

      resetInterval();
    }

  function nextSlide() {
    const nextIndex = (currentIndex + 1) % totalSlides;
    moveToSlide(nextIndex);
  }

  function prevSlide() {
    const prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
    moveToSlide(prevIndex);
  }

  function resetInterval() {
    clearInterval(interval);
    interval = setInterval(nextSlide, 5000);
  }

  resetInterval();

  document.getElementById('nextBtn_<?php echo $ident; ?>').addEventListener('click', nextSlide);
  document.getElementById('prevBtn_<?php echo $ident; ?>').addEventListener('click', prevSlide);

  slider.addEventListener('mouseenter', () => clearInterval(interval));
  slider.addEventListener('mouseleave', resetInterval);

 
 
 const targetDiv = document.getElementById('custom_slider_<?php echo $ident; ?>');
    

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
    
      
  </script>

		
	
