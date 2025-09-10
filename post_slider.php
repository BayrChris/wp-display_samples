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
	
			'controller'			=> 'Background,Logo,Post-Content,Post-Title,Post-Description-Sub,Post-Description',

			'image_1'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_1'				=> ['Hometrainer'],
			'post_desc_1'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],
			'post_desc_sub_1'			=> ['$ 249.0'],
			'link_1'					=> ['https://google.com'],
			
			'image_2'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_2'				=> ['Row machine'],
			'post_desc_2'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],			
			'post_desc_sub_2'			=> ['$ 1 499.0'],
			'link_2'					=> ['#'],
			
			'image_3'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_3'				=> ['Dumbbell'],
			'post_desc_3'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],			
			'post_desc_sub_3'			=> ['$ 49.9'],
			'link_3'					=> ['#'],
			
			'image_4'					=>['https://wp-display.com/wp-content/uploads/mountainbike.webp'],
			'post_title_4'				=> ['Mountain bike'],
			'post_desc_4'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],			
			'post_desc_sub_4'			=> ['$ 769.9'],
			'link_4'					=> ['#'],
			
			'image_5'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_5'				=> ['Hometrainer'],
			'post_desc_5'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],			
			'post_desc_sub_5'			=> ['$ 449.9'],
			'link_5'					=> ['#'],
			
			'image_6'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_6'				=> ['Dumbbell set'],
			'post_desc_6'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes,'],			
			'post_desc_sub_6'			=> ['$ 99.9'],
			'link_6'					=> ['#'],
			
			'bg_height'				=> [670,'Background','range','bg_height','Banner height','style.height',"'px'"],
						
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			
			'slide_background_pos'	=> [-50,'Slider-Background','range','slide_background_pos','Slider BG position','style.backgroundPositionY',"'px'"],
			
			'post_bg'				=> ['#000000','Post-Content','color','post_bg','Post Background color','style.background'],
			'post_bg_padding'		=> [15,'Post-Content','range','post_bg_padding','Post Background padding','style.padding',"'px'"],
						
			'post_title_font_size'	=> [28,'Post-Title','range','post_title_font_size','Title font size','style.fontSize',"'px'"],
			'post_title_font_family' => ['Tahoma, sans-serif','Post-Content','select','post_title_font_family','Title font family','style.fontFamily','Font_family'],
			'post_title_color'		=> ['#ffffff','Post-Title','color','post_title_color','Title font color','style.color'],
			'post_title_margin_ver'	=> [40,'Post-Title','range','post_title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'post_title_text_stroke' => [0,'Slider-Title','range','title_text_stroke', 'Title Text Stroke','style.webkitTextStrokeWidth',"'px'"],
			'post_title_line_height'	=>[2,'Slider-Title','range','post_title_line_height','Title Line height','style.lineHeight'],
			
			'post_desc_font_size'	=> [14,'Post-Description','range','post_desc_font_size','Desc 2 font size','style.fontSize',"'px'"],
			'post_desc_margin_ver'	=> [20,'Post-Description-Sub','range','post_desc_margin_ver','Desc 2 vertical margin','style.marginTop',"'px'"],
			
			'post_desc_sub_font_size'	=> [30,'Post-Description-Sub','range','post_desc_sub_font_size','Desc 2 font size','style.fontSize',"'px'"],
			'post_desc_sub_margin_ver'	=> [20,'Post-Description-Sub','range','post_desc_sub_margin_ver','Desc 2 vertical margin','style.marginTop',"'px'"],
			
			'logo'						=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [81,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'%'"],
			'logo_margin_ver'		=> [80,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'%'"],
			'logo_width'			=> [200,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);
		
		
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	//echo $ser_wpd_insert_basic;
		
?>


<?php
	$ident_var = 'abcdemno';
	$ident = str_shuffle($ident_var).date('H');
	
	$slinum = 6;
	$id = 99999;
	
	?>
 <style>
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
    .slider-container {
      position: relative;
      width: 100%;
      height: 400px;
      overflow: hidden;
    }

    .slider-track {
      display: flex;
      height: 100%;
      width: 80%;
      transition: transform 0.5s ease;
    }

    .slide {
      flex: 0 0 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
    }

	.slider_text_container {
		position: absolute;
		z-index: 2;
		pointer-events: none;
		top: 0px;
		padding: 20px;
		color: #fff;
		background: #000;
		height: 100%;
		width: 20%;
		left: 77%;
	}
		
    .slider-text h2,
    .slider-text p {
      transition: opacity 0.3s ease;
    }

    .slider-text p + p {
      margin-top: 10px;
    }

    .dots {
      position: absolute;
      bottom: 15px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 8px;
      z-index: 3;
    }

    .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #888;
      cursor: pointer;
    }

    .dot.active {
      background: #fff;
    }

	.arrow {
		position: absolute;
		bottom: -20px;
		transform: translateY(-50%);
		font-size: 2rem;
		color: #fff;
		background: rgba(0, 0, 0, 0.4);
		border: none;
		cursor: pointer;
		z-index: 3;
	}

	.arrow.left {
		left: 40%;
	}
	
    .arrow.right {
      right: 40%;
    }
    
  </style>
<div id="post_slider_<?php echo $ident; ?>">
	<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
			height: <?php echo $wpd_insert_basic["bg_height"][0];?>px;
			width: 100%;
			overflow: hidden;
			position: relative;
				
			
				">

		<div class="slider-container">
		
		<div class="slider_text_container" id="Post-Content_PREVIEW"
			style="
					background: <?php echo $wpd_insert_basic["post_bg"][0]; ?>; 
					height: 100%;
					width: 20%;
					left: 78%;
					top: 0;
					padding: <?php echo $wpd_insert_basic["post_bg_padding"][0];?>px;
					border-right: 10px solid <?php echo $wpd_insert_basic["post_bg"][0]; ?>; 
					">
		    <div class="slider-text">
		     
		      <div id="Post-Title_PREVIEW" 
			      style="
					font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0]; ?>px; 
					font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0]; ?>; 
					color: <?php echo $wpd_insert_basic["post_title_color"][0]; ?>; 
					margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0]; ?>px; 
					-webkit-text-stroke-width: <?php echo $wpd_insert_basic["post_title_text_stroke"][0]; ?>px;
					line-height: <?php echo $wpd_insert_basic["post_title_line_height"][0]; ?>px; 

				      ">Titel 1</div>
				      
				      
		      <div id="subtitle1" 
			      style="
					font-size: <?php echo $wpd_insert_basic["post_desc_font_size"][0]; ?>px; 
					font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0]; ?>; 
					color: <?php echo $wpd_insert_basic["post_title_color"][0]; ?>; 
					margin-top: <?php echo $wpd_insert_basic["post_desc_margin_ver"][0]; ?>px; 
					line-height: <?php echo $wpd_insert_basic["post_desc_font_size"][0] + 5; ?>px; 
						
				      ">Untertitel 1a</div>
				      
		      <p id="subtitle2">Untertitel 1b</p>
		    </div>
		</div>
				   
		<div class="slider-track" id="track">
		<?php 
			for($im = 1; $im <= $slinum; $im++)
			{
				?>
					<div class="slide" style="background-image: url(<?php echo $wpd_insert_basic["image_".$im][0]; ?>);"
						data-title="<?php echo $wpd_insert_basic["post_title_".$im][0]; ?>" 
						data-subtitle1="<?php echo $wpd_insert_basic["post_desc_".$im][0]; ?>" 
						data-subtitle2="<?php echo $wpd_insert_basic["post_desc_sub_".$im][0]; ?>">
					
						<?php
							if(empty($wpd_insert_basic["link_".$im][0]))
							{
								?>
									<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_".$im][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
								<?
							}
						?>	
					
					</div>
				  <?php  
		    }
		   ?> 
		   </div>
		
		<!-- Pfeile -->
		<button class="arrow left">‹</button>
		<button class="arrow right">›</button>		
		
		<!-- Dots -->
		<div class="dots" id="dots"></div>
			<div id="Logo_PREVIEW" class="wpd_logo_container_<?php echo $ident; ?>"
				style="
					left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>% !important;
					top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>% !important;
					width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
					height: auto;
					position: absolute;	
					z-index: 999;
					">
				<img  style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
			</div>
			
			<div class="wpd_logo_container_mobile_<?php echo $ident; ?>">
				<img src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
			</div>
		</div>
	</div>
</div>

<script>
  const track = document.getElementById('track');
  const slides = track.children;
  const titleEl = document.getElementById('Post-Title_PREVIEW');
  const subtitle1El = document.getElementById('subtitle1');
  const subtitle2El = document.getElementById('subtitle2');
  const dotsContainer = document.getElementById('dots');
  const sliderContainer = document.querySelector('.slider-container');
  let current = 0;
  let timer;

  // Dots erstellen
  for (let i = 0; i < slides.length; i++) {
    const dot = document.createElement('div');
    dot.className = 'dot';
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => moveTo(i));
    dotsContainer.appendChild(dot);
  }

  const dots = dotsContainer.children;

  function updateText(index) {
    titleEl.style.opacity = 0;
    subtitle1El.style.opacity = 0;
    subtitle2El.style.opacity = 0;
    setTimeout(() => {
      const slide = slides[index];
      titleEl.textContent = slide.dataset.title;
      subtitle1El.textContent = slide.dataset.subtitle1;
      subtitle2El.textContent = slide.dataset.subtitle2;
      titleEl.style.opacity = 1;
      subtitle1El.style.opacity = 1;
      subtitle2El.style.opacity = 1;
    }, 200);
  }

  function moveTo(index) {
    track.style.transform = `translateX(-${index * 100}%)`;
    dots[current].classList.remove('active');
    dots[index].classList.add('active');
    updateText(index);
    current = index;
  }

  function next() {
    let nextIndex = (current + 1) % slides.length;
    moveTo(nextIndex);
  }

  function prev() {
    let prevIndex = (current - 1 + slides.length) % slides.length;
    moveTo(prevIndex);
  }

  function startTimer() {
    timer = setInterval(next, 5000);
  }

  function stopTimer() {
    clearInterval(timer);
  }

  // Hover-Events
  sliderContainer.addEventListener('mouseenter', stopTimer);
  sliderContainer.addEventListener('mouseleave', startTimer);

  // Pfeil-Buttons
	document.querySelector('.arrow.left')?.addEventListener('click', () => {
	  prev();
	  stopTimer();
	  startTimer();
	});
	
	document.querySelector('.arrow.right')?.addEventListener('click', () => {
	  next();
	  stopTimer();
	  startTimer();
	});

  // Initial
  updateText(0);
  startTimer();
  
   const targetDiv = document.getElementById('post_slider_<?php echo $ident; ?>');
    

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
