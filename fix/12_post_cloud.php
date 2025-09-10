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
			
			'controller'			=> 'Background',
			
			'image_1'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_1'				=> ['Home trainer'],
			'post_desc_1'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_1'			=> ['$ 249.0'],
			'link_1'					=> [''],
			
			'image_2'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_2'				=> ['Top row machine'],
			'post_desc_2'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_2'			=> ['$ 1 499.0'],
			'link_2'					=> [''],
			
			'image_3'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_3'				=> ['High quality dumbbells'],
			'post_desc_3'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_3'			=> ['$ 49.9'],
			'link_3'					=> [''],
			
			'image_4'					=>['https://wp-display.com/wp-content/uploads/barbell.jpg'],
			'post_title_4'				=> ['Barbell'],
			'post_desc_4'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_4'			=> ['$ 139.0'],
			'link_4'					=> [''],
			
			'image_5'					=>['https://wp-display.com/wp-content/uploads/dumbbell_bench.jpg'],
			'post_title_5'				=> ['Dumbell mench'],
			'post_desc_5'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_5'			=> ['$ 99.0'],
			'link_5'					=> [''],
			
			'image_6'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_6'				=> ['High quality dumbbells'],
			'post_desc_6'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_6'			=> ['$ 79.9'],
			'link_6'					=> [''],
			
			'image_7'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_7'				=> ['High quality dumbbells'],
			'post_desc_7'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_7'			=> ['$ 49.9'],
			'link_7'					=> [''],
			
			'image_8'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg'],
			'post_title_8'				=> ['Home trainer'],
			'post_desc_8'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_8'			=> ['$ 279.0'],
			'link_8'					=> [''],
			
			'image_9'					=>['https://wp-display.com/wp-content/uploads/rowmachine.jpg'],
			'post_title_9'				=> ['Top row machine'],
			'post_desc_9'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_9'			=> ['$ 1 799.0'],
			'link_9'					=> [''],
			
			'image_10'					=>['https://wp-display.com/wp-content/uploads/dumbbell.jpg'],
			'post_title_10'				=> ['High quality dumbbells'],
			'post_desc_10'				=> ['Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat '],
			'post_desc_sub_10'			=> ['$ 79.9'],
			'link_10'					=> [''],
			
						
			'bg'					=> ['#ffffff','Background','color','bg','Background color','style.background'],
						
				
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
	$ident_var = 'postcloud155';
	$ident = str_shuffle($ident_var).date('H');
	
	?>




<style>	
		
    .wpd_12_cloud_container_<?php echo $ident; ?> {
      position: relative;
      width: 800px;
      height: 300px;
      margin: auto;
    }
    
    .wpd_screen_tablet  .wpd_12_cloud_container_<?php echo $ident; ?> {
	    width: 100%;
    }

    .wpd_12_cloud {
      position: absolute;
      width: 150px;
      height: 150px;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      pointer-events: auto;
      will-change: transform;
      cursor: pointer;
      animation-timing-function: linear, cubic-bezier, step-start;
      animation-iteration-count: infinite;
      animation-name: scaleCloud, zLayer;
      border-radius: 50%;
	  box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    
    @keyframes float_cal_3_plus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(75%, 80%); }
      40% {transform: translate(10%, -10%); }
      60% {transform: translate(-50%, 70%);}
      100% { transform: translate(0,0); }
    }
    
    @keyframes float_cal_3_minus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(-60%, -10%); }
      40% {transform: translate(0%, 80%); }
      60% {transform: translate(-40%, -50%);}
      100% { transform: translate(0,0); }
    }

    
    @keyframes float_cal_2_plus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(75%, 30%); }
      40% {transform: translate(0%, -30%); }
      60% {transform: translate(-50%, 80%);}
      100% { transform: translate(0,0); }
    }
    
    @keyframes float_cal_2_minus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(5%, -20%); }
      40% {transform: translate(-70%, 50%); }
      60% {transform: translate(-30%, -10%);}
      100% { transform: translate(0,0); }
    }
    
    @keyframes float_cal_plus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(75%, 10%); }
      40% {transform: translate(0, -20%); }
      60% {transform: translate(-40%, 80%);}
      100% { transform: translate(0, 0); }
    }
    
    @keyframes float_cal_minus {
      0% { transform: translate(0, 0); }
      20% {transform: translate(-75%, -10%); }
      40% {transform: translate(0%, 20%); }
      60% {transform: translate(-40%, -80%); 	}
      100% { transform: translate(0,0); }
    }


    @keyframes zLayer {
      0%, 33% { z-index: 1; }
      34%, 66% { z-index: 2; }
      67%, 100% { z-index: 3; }
    }
    
    @keyframes scaleCloud {
      0%, 100% { scale: 1; }
      50% { scale: 1.2; }
    }


	.wpd_cloud_12_preview_box {
		position: absolute;
		right: 20px;
		top: 20px;
		width: 300px;
		height: 345px;
		background: white;
		display: none;
		background-size: 80%;
		background-repeat: no-repeat;
		background-position: top;
		box-shadow: 0 0 10px rgba(0,0,0,0.3);
		z-index: 9999;
		border-top: 20px solid #fff;
	}	
	
	.wpd_cloud_12_preview_box_desc {
		background: #fff;
		padding: 10px;
		position: absolute;
		width: 280px;
		top: 160px;
		color: #000 !important;
		text-decoration: none !important;
		left: 0px;
		text-align: left;
		height: 150px;
	}	
	
    .wpd_cloud_12_preview_box.active {
      display: block;
    }

    .wpd_cloud_close-btn {
		position: absolute;
		background: #666666;
		color: #fff;
		left: -15px;
		top: -20px;
		font-size: 16px;
		z-index: 9999;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 50%;
		line-height: 16px;
		cursor: pointer;
		width: 25px;
		height: 25px;    
	}
	
	.wpd_12_cloud.active_cloud {
		z-index: 9999 !important;
		position: absolute;
		opacity: 1;
		transform: scale(1.5) !important;
	}
	
	.wpd_screen_mobile .wpd_no_cloud {
		display: none;
	}
	
	.wpd_screen_mobile .wpd_12_cloud {
		width: 100px !important;
		height: 100px !important;
	}
	
	
	.wpd_screen_tablet .wpd_cloud_12_preview_box {
		top: 280px;
	}
	
	.wpd_preview_box_description {
		font-size: 10px;
		line-height: 12px;
		margin-top: 10px;
	}
	
</style>

<div id="wpd_cloud_12_row_<?php echo $ident; ?>" class="wpd_sample_display" style="position: relative;">
	<div class="wpd_cloud_container_<?php echo $ident; ?>" id="wpd_cloud_container_<?php echo $ident; ?>">
		
		<div class="wpd_12_cloud_container_<?php echo $ident; ?> wpd_sample_display" id="Background_PREVIEW" 
			style="
				background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 				
					">
						
					
			
			<?php
				for($im = 1; $im <= 8; $im++)
				{
					
					$data_left = rand(0,70);
					$data_top = rand(0,50);
					
					if($data_left <= 50)
					{
						$data_float = array('float_cal_plus', 'float_cal_2_plus', 'float_cal_3_plus');
					}
					else
					{
						$data_float = array('float_cal_minus','float_cal_2_minus', 'float_cal_3_minus');
					}
					
					
					shuffle($data_float);
					
					if($im >= 7)
					{
						$mobil = 'wpd_no_cloud';	
					}
					else
					{
						$mobil = '';
					}


				?>
				
										
					<div class="wpd_12_cloud <?php echo $mobil;?>" 
						data-title="<?php echo $wpd_insert_basic["post_title_".$im][0];?>" 
						data-desc="<?php echo $wpd_insert_basic["post_desc_".$im][0];?>" 
						data-price="<?php echo esc_html($wpd_insert_basic["post_desc_sub_".$im][0]);?>" 
						data-link="<?php echo $wpd_insert_basic["link_".$im][0];?>" 
						data-float="<?php echo $data_float[0] ; ?> " 
						style="background-image: url(<?php echo $wpd_insert_basic["image_".$im][0];?>); left: <?php echo $data_left; ?>%; top: <?php echo $data_top;?>%">
					</div>
			<?php 
				}
				?>
			
			
		</div>
		
		  <div class="wpd_cloud_12_preview_box" id="wpd_cloud_12_preview_box_<?php echo $ident; ?>">
		    <div class="wpd_cloud_close-btn" id="wpd_cloud_12_close_preview_<?php echo $ident; ?>">✘</div>
		    <a id="wpd_preview_box_desc" target="_blank" class="wpd_cloud_12_preview_box_desc">
		    	<div id="wpd_preview_box_title"></div>
			    <div id="wpd_preview_box_price"></div>
			    <div id="wpd_preview_box_description" class="wpd_preview_box_description"></div>
		    </a>
		  </div>
		
	</div>
</div>


<script>
	
	
	const targetDiv_<?php echo $ident; ?> = document.getElementById('wpd_cloud_12_row_<?php echo $ident; ?>');
    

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
  
    <script>
    const clouds = document.querySelectorAll('.wpd_12_cloud');
    const preview = document.getElementById('wpd_cloud_12_preview_box_<?php echo $ident; ?>');
    const closeBtn = document.getElementById('wpd_cloud_12_close_preview_<?php echo $ident; ?>');

    clouds.forEach((cloud, i) => {
      const floatAnim = cloud.dataset.float;
      const floatDuration = 10 + Math.random() * 25;
      const scaleDuration = 6 + Math.random() * 3;
      const zDuration = 12 + Math.random() * 5;
      const delay = Math.random() * 3;

      cloud.style.animationName = `${floatAnim}, scaleCloud, zLayer`;
      cloud.style.animationDuration = `${floatDuration}s, ${scaleDuration}s, ${zDuration}s`;
      cloud.style.animationDelay = `${delay}s, ${delay}s, ${delay}s`;
      cloud.style.animationDirection = `alternate, alternate, normal`;

      cloud.addEventListener('click', () => 
      {
	      
	    clouds.forEach(c => 
	    {
	      if (c !== cloud) 
	       c.classList.remove('active_cloud');
	      c.style.animationPlayState = 'running';
	    });
	      
	    const title = cloud.dataset.title;
	    const price = cloud.dataset.price;
	    const desc = cloud.dataset.desc;
	    const link = cloud.dataset.link;
	    
	    
        cloud.style.animationPlayState = 'paused';
        cloud.classList.add('active_cloud');
        document.getElementById('wpd_preview_box_title').innerHTML = '<b>' + title + '</b>';
        document.getElementById('wpd_preview_box_price').innerHTML = price;
        document.getElementById('wpd_preview_box_description').innerHTML = desc;
        document.getElementById('wpd_preview_box_desc').href = link;
        preview.style.backgroundImage = cloud.style.backgroundImage;
        preview.classList.add('active');
        

      }
      );
    });

    closeBtn.addEventListener('click', () => {
      preview.classList.remove('active');
	clouds.forEach(c => {
		c.style.animationPlayState = 'running';
		c.classList.remove('active_cloud'); 
	});    
  });
  </script>



