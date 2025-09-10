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
			
		'controller'			=> 'Background,Title,Image,Logo,Post-Content,Post-Title,Post-Description-Sub',

			'image_1'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_1'				=> ['Specimen product'],
			'post_desc_sub_1'			=> ['$ 249.0'],
			'link_1'					=> ['#'],
			
			'image_2'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_2'				=> ['Specimen product'],
			'post_desc_sub_2'			=> ['$ 1 499.0'],
			'link_2'					=> ['#'],
			
			'image_3'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_3'				=> ['Specimen product'],
			'post_desc_sub_3'			=> ['$ 49.9'],
			'link_3'					=> ['#'],
			
			'image_4'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_4'				=> ['Specimen product'],
			'post_desc_sub_4'			=> ['$ 69.9'],
			'link_4'					=> ['#'],
			
			'image_5'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_5'				=> ['Specimen product'],
			'post_desc_sub_5'			=> ['$ 449.9'],
			'link_5'					=> ['#'],
			
			'image_6'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_6'				=> ['Specimen product'],
			'post_desc_sub_6'			=> ['$ 19.9'],
			'link_6'					=> ['#'],
			
			
			
			
			
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
			
			'title'					=> ['Webshop Name','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [14,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'		=> ['#ffa800','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'		=> [22,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'		=> [20,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'			=> [10,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'		=> [16,'Title','range','title_line_height','Title line height','style.lineHeight'],
			'title_width'			=> [80,'Title','range','title_width','Title width','style.width',"'px'"],
			
			

			'image_size'			=> [325,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_margin_hor'		=> [0,'Image','range','image_margin_hor','Image Background horizontal margin','style.backgroundPositionX',"'px'"],
			'image_margin_ver'		=> [0,'Image','range','image_margin_ver','Image Background vertical margin','style.backgroundPositionY',"'px'"],
			'image_border_radius'	=> [10,'Image','range','image_border_radius','Border Radius','style.borderRadius',"'%'"],
			
			
			'post_bg'				=> ['#000000','Post-Content','color','post_bg','Post Background color','style.background'],
			'post_bg_height'		=> [60,'Post-Content','range','post_bg_height','Post Background height','style.height',"'px'"],
			'post_bg_width'			=> [250,'Post-Content','range','post_bg_width','Post Background width','style.width',"'px'"],
			'post_bg_opacity'		=> [0.8,'Post-Content','range','post_bg_opacity','Post opacity','style.opacity'],
			'post_bg_margin_hor'	=> [0,'Post-Content','range','post_bg_margin_hor','Post Background horizontal margin','style.marginLeft',"'px'"],
			'post_bg_margin_ver'	=> [120,'Post-Content','range','post_bg_margin_ver','Post Background vertical margin','style.marginTop',"'px'"],
			

			'post_title_font_size'	=> [14,'Post-Title','range','post_title_font_size','Title font size','style.fontSize',"'px'"],
			'post_title_font_family' => ['Tahoma, sans-serif','Post-Content','select','post_title_font_family','Title font family','style.fontFamily','Font_family'],
			'post_title_color'		=> ['#ffffff','Post-Title','color','post_title_color','Title font color','style.color'],
			'post_title_margin_hor'	=> [10,'Post-Title','range','post_title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'post_title_margin_ver'	=> [1,'Post-Title','range','post_title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
						
			'post_desc_sub_font_size'	=> [20,'Post-Description-Sub','range','post_desc_sub_font_size','Desc 2 font size','style.fontSize',"'px'"],
			'post_desc_sub_margin_hor'	=> [60,'Post-Description-Sub','range','post_desc_sub_margin_hor','Desc 2 horizontal margin','style.marginLeft',"'px'"],
			'post_desc_sub_margin_ver'	=> [21,'Post-Description-Sub','range','post_desc_sub_margin_ver','Desc 2 vertical margin','style.marginTop',"'px'"],
			
			'logo'						=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [0,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'%'"],
			'logo_margin_ver'		=> [20,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'			=> [300,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
	
	
		
?>




<?php
	$ident_var = 'abcdemnoyz';
	$ident = str_shuffle($ident_var).date('H');
	
	
	?>

<style>	
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
	.wpd_post_carousel_container {
	  margin: 0 auto;
	  width: 250px;
	  height: 200px;
	  position: relative;
	  perspective: 1000px;
	  overflow: visible;
	}
	
	.wpd_post_carousel {
	  height: 100%;
	  width: 100%;
	  position: absolute;
	  transform-style: preserve-3d;
	  transition: transform 1s;
	}
	
	.wpd_post_c_item {
	  position: absolute;
	  background: #fff;
	  overflow: hidden !important;
	}
	
	.no_ani .wpd_post_carousel {
	transform: rotateY(0deg) !important;
	}

	.post_c_bg {
		height: 350px;
	}
	
	.wpd_screen_tablet .wpd_post_carousel_container {
	    height: 300px;
	    perspective: 1500px;
	  }
	
	.wpd_screen_tablet .wpd_post_slide {
	    transform-origin: center center;
	  }
	  
	.wpd_screen_tablet .post_c_bg {
		height: 800px;
		padding-top: 150px !important;
	}
	
	.post_c_logo {
		text-align: center;
	}
	
	.wpd_screen_tablet .post_c_logo {
		padding-top: 150px; 
		
	}
	
	.wpd_screen_mobile .wpd_post_carousel {
		transform-origin: center center !important;
	}
	
	.wpd_screen_mobile .wpd_post_c_item {
		transform-origin: center center !important;
	}

	.wpd_post_c_item {
	  top: 50%;
	  left: 50%;
	  transform-origin: center center;
	  transform: translate(-50%, -50%);
	}
	
</style>



<div id="3d_post_slider_<?php echo $ident; ?>">
	<div id="Background_PREVIEW" class="post_c_bg wpd_banner_preview_container"
			style="
				background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
				margin: 0 auto;
				padding-top: 50px;
				width: 100%;
				box-sizing: border-box;
				position: relative;
				">
					
					
		<div class="wpd_post_carousel_container" id="wpd_post_slider_carousel_container">
			<div class="wpd_post_carousel" id="wpd_post_carousel">
				<?php					
					for($im = 1; $im <= 6; $im++)
					{					
						?>
						 <div class="wpd_post_c_item wpd_c_<?php echo $im;?>" <?php echo ($im == 1) ? 'id="Image_PREVIEW"' : ''; ?> 
						 style="
							 	background-image: url(<?php echo $wpd_insert_basic["image_".$im][0];?>);
								height: 180px!important;
								width: 250px;
								background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
								background-repeat: no-repeat;
								background-position: center;
								background-position-x: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
								background-position-y: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
								border-radius: <?php echo $wpd_insert_basic["image_border_radius"][0];?>% !important;

						 	">
							<div <?php echo ($im == 1) ? 'id="Post-Content_PREVIEW"' : ''; ?> style="  
								background: <?php echo $wpd_insert_basic["post_bg"][0];?> !important; 
								height: <?php echo $wpd_insert_basic["post_bg_height"][0];?>px!important;
								width: <?php echo $wpd_insert_basic["post_bg_width"][0];?>px!important;
								opacity: <?php echo $wpd_insert_basic["post_bg_opacity"][0];?>!important;
								margin-top: <?php echo $wpd_insert_basic["post_bg_margin_ver"][0];?>px !important;
								margin-left: <?php echo $wpd_insert_basic["post_bg_margin_hor"][0];?>px !important;
								position: absolute !important;
								z-index: 9999 !important;
								border-bottom-left-radius: <?php echo $wpd_insert_basic["image_border_radius"][0];?>% !important;
								border-bottom-right-radius: <?php echo $wpd_insert_basic["image_border_radius"][0];?>% !important;
								">
									
								<p <?php echo ($im == 1) ? 'id="Post-Title_PREVIEW"' : ''; ?> style="
									font-size: <?php echo $wpd_insert_basic["post_title_font_size"][0];?>px !important; 
									font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
									color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
									margin-top: <?php echo $wpd_insert_basic["post_title_margin_ver"][0];?>px !important;
									margin-left: <?php echo $wpd_insert_basic["post_title_margin_hor"][0];?>px !important;
									position: absolute !important;
									z-index: 9999 !important;
									position: absolute;	
										
								"><?php echo $wpd_insert_basic["post_title_".$im][0]; ?></p>
								
								<p <?php echo ($im == 1) ? 'id="Post-Description-Sub_PREVIEW"' : ''; ?>  style="
									font-size: <?php echo $wpd_insert_basic["post_desc_sub_font_size"][0];?>px !important; 
									font-family: <?php echo $wpd_insert_basic["post_title_font_family"][0];?> !important;
									color: <?php echo $wpd_insert_basic["post_title_color"][0];?> !important;
									margin-top: <?php echo $wpd_insert_basic["post_desc_sub_margin_ver"][0];?>px !important;
									margin-left: <?php echo $wpd_insert_basic["post_desc_sub_margin_hor"][0];?>px !important;
									position: absolute !important;
									z-index: 9999 !important;
									position: absolute;	
										
								"><?php echo $wpd_insert_basic["post_desc_sub_".$im][0]; ?></p>
									
							</div>	
							
							<?php
								if(!empty($wpd_insert_basic["link_3"][0]))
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
			
			
		</div>

			<div id="Logo_PREVIEW" class="post_c_logo">
				<img
				style="
					margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>% !important;
					margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
					width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
					height: auto; 
					"
					src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
			</div>
		
	</div>
</div>
	
<script>
	const carousel = document.getElementById("wpd_post_carousel");
	const container = document.getElementById("wpd_post_slider_carousel_container");
	const toggle = document.getElementById("toggleRotation");
	const items = document.querySelectorAll(".wpd_post_c_item");
	const targetDiv = document.getElementById('3d_post_slider_<?php echo $ident; ?>');
	

    

    function checkWidthAndToggleClass() 
    {
	    
		const width = targetDiv.getBoundingClientRect().width;
		
		if (width < 375) 
		{
		targetDiv.classList.add("wpd_screen_mobile");
		} 
		else 
		{
		targetDiv.classList.remove("wpd_screen_mobile");
		}
		
		if (width < 650) 
		{
			var axis =  "X";
			targetDiv.classList.add("wpd_screen_tablet");
		} 
		else 
		{
			var axis = "Y";
			targetDiv.classList.remove("wpd_screen_tablet");
		}
	      
	
		return axis;
    }

    window.addEventListener('resize', checkWidthAndToggleClass);
    window.addEventListener('load', checkWidthAndToggleClass);

    const resizeObserver = new ResizeObserver(() => {
      checkWidthAndToggleClass();
    });

    resizeObserver.observe(targetDiv);
    

	let currdeg = 0;
	let hoverPaused = false;
	let checkboxPaused = false;
	
	
	function setItemTransforms(axis) {
	  const angleStep = 360 / items.length;
	  const depth = 250;
	
	  items.forEach((item, index) => {
	    const angle = angleStep * index;
	
	    item.style.top = "50%";
	    item.style.left = "50%";
	    item.style.transformOrigin = "center center";
	    item.style.transform = `translate(-50%, -50%) rotate${axis}(${angle}deg) translateZ(${depth}px)`;
	  });
	}
		
    
    const resizeObserver2 = new ResizeObserver(() => {
      getAxis();
      rotateCarousel()
      setItemTransforms(getAxis()) 

    });

    resizeObserver2.observe(targetDiv);
		
	function getAxis() {
	  return checkWidthAndToggleClass();
	}
	
	function rotateCarousel() {
	  if (hoverPaused || checkboxPaused) return;
	  const axis = getAxis();
	  currdeg -= 60;
	  carousel.style.transform = `rotate${axis}(${currdeg}deg)`;
	}
	
	setItemTransforms(getAxis());
	
	setInterval(rotateCarousel, 3000);
	
	container.addEventListener("mouseenter", () => hoverPaused = true);
	container.addEventListener("mouseleave", () => hoverPaused = false);
		
	window.addEventListener("resize", () => {
	  currdeg = 0;
	  carousel.style.transform = "none";
	  setItemTransforms(getAxis());
	});

</script>
	
