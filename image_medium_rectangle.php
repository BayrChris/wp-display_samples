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
			
			'controller'		=> 'Link,Background,Title,Image,Logo,Countdown',

			
			'width'	 			=> 300,
			'height'			=> 250,
			
			'link'				=> ['','Link','url','link','Landingpage'],
			
			'bg'				=> ['#FFBE00','Background','color','bg','Background color','style.background'],
			
			'title'				=> ['Home Trainer SALE','Title','text','title','Title','innerHTML'],
			'title_font_size'	=> [16,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'	=> ['#FFBE00','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'	=> [20,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'	=> [50,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'		=> [10,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'	=> [1,'Title','range','title_line_height','Title line height','style.lineHeight'],
			'title_width'		=> [80,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_animation'	=> ['heart_beat','Title','select','title_animation','Title animation','',''],
			
			'image_url'				=> ['https://wp-display.com/wp-content/uploads/hometrainer.jpg','Image','button','image_url','Image'],
	
			'image_size'		=> [360,'Image','range','image_size','Image Size','style.backgroundSize',"'px'"],
			'image_margin_hor'	=> [0,'Image','range','image_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'image_margin_ver'	=> [-26,'Image','range','image_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'image_width'		=> [300,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'		=> [250,'Image','range','image_height','Image height','style.height',"'px'"],
			
			'logo'				=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_size'			=> [50,'Logo','range','logo_size','Logo Size','style.backgroundSize',"'px'"],
			'logo_margin_hor'	=> [-90,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'	=> [110,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'		=> [66,'Logo','range','logo_width','Logo width','style.width',"'%'"],
			
			'countdown_end'		=> ['2025-04-17 20:43:00','Countdown','datetime-local','countdown_end','End of countdown'],
			'countdown_text'	=> ['Only for a short time','Countdown','text','countdown_text','Countdown description'],
			
			'countdown_day'		=> ['d','Countdown','text','countdown_day','Countdown day name'],
			'countdown_hour'	=> ['h','Countdown','text','countdown_hour','Countdown hour name'],
			'countdown_min'		=> ['m','Countdown','text','countdown_min','Countdown minute name'],
			'countdown_sec'		=> ['s','Countdown','text','countdown_sec','Countdown seconds name'],

		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>




<?php
	$ident_var = 'abcdeflmnop';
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
	
	.wpd_delay_1 {
		animation-delay: 1s;
	}
		
	.wpd_countdown_container span {
		text-align: center;
		background: #000;
		padding-left: 10px;
		min-width: 14px !important;
		color: #ffffff;
		font-size: 12px;
		font-family: Tahoma, sans-serif !important;
		display: inline-block;
	}	
	
	.wpd_countdown_text {
		display: block !important;
		margin-top: 5px;
	}
	
	.wpd_countdown_unit {
		font-size: 10px;
	}
	
	.wpd_date_name {
		padding-left: 0px !important;
		font-size: 10px !important;
	}
		
</style>


<div id="wpd_image_medium_rectangle"_<?php echo $ident; ?>>	
	<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>;
			width: <?php echo $wpd_insert_basic["width"];?>px; 
			height: <?php echo $wpd_insert_basic["height"];?>px;
			overflow: hidden;
			position: relative;
				">
		<div class="wpd_image" id="wpd_start_image_container">
			<div id="Image_PREVIEW" 
				style="
					background-image: url(<?php echo $wpd_insert_basic["image_url"][0];?>);
					background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
					margin-top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
					margin-left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
					background-repeat: no-repeat;
					background-position: left; 
					height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
					width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
					position: absolute;	
					">
			</div>		
			
		</div>
		
		<div class="" id="wpd_title_preview_container">
			<p id="Title_PREVIEW"  class="<?php echo $wpd_insert_basic["title_animation"][0];?>_<?php echo $ident; ?>"
				style="
					font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
					background: <?php echo $wpd_insert_basic["title_bg_color"][0];?> !important; 
					padding: <?php echo $wpd_insert_basic["title_padding"][0];?>px !important; 
					line-height: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important;
					color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
					margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
					margin-left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
					font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
					position: absolute !important;
					z-index: 9999 !important;
					text-align: center !important;
					position: absolute;	
					">
					
					
					<?php echo $wpd_insert_basic["title"][0]; ?>
			</p>
		</div>
		
		<div class="wpd_countdown_container slide_in_from_right_<?php echo $ident; ?>" id="Countdown_PREVIEW"
				style="
					position: absolute !important;
					z-index: 9999 !important;
					right: 0px;
					padding: 0px 5px; 
					background: #000000;
					bottom: 0px;
					border-top-left-radius: 20px;
					min-width: 180px;
					min-height: 45px;
					opacity: 0;
					">
					
					<p style="margin: 7px 3px 3px 3px !important; !important; line-height: 12px; text-align: left;"> 
						<span id="wpd_days_<?php echo $ident; ?>"></span>
						<span id="wpd_hours_<?php echo $ident; ?>"></span>
						<span id="wpd_minutes_<?php echo $ident; ?>"></span>
						<span id="wpd_seconds_<?php echo $ident; ?>"></span>
					<span class="wpd_countdown_text"><?php echo $wpd_insert_basic["countdown_text"][0];?></span></p>
		</div>
		
		<div class="wpd_logo " id="wpd_logo_image_container">
			<div id="Logo_PREVIEW"
				style="
					background-image: url(<?php echo $wpd_insert_basic["logo"][0];?>);
					margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
					margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
					background-size: <?php echo $wpd_insert_basic["logo_size"][0];?>% !important;
					background-repeat: no-repeat;
					background-position: right; 
					width: <?php echo $wpd_insert_basic["logo_width"][0];?>%!important;
					height: 100%;
					position: absolute;	
					">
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
</div>

<script>
window.addEventListener("load", function()	{
		const phpDateString = "<?php echo $wpd_insert_basic["countdown_end"][0];?>";
		const wpd_countDownDate = new Date(phpDateString).getTime();	;	
				
		const x = setInterval(function() 
		{
			const wpd_now = new Date().getTime();
			const wpd_distance = wpd_countDownDate - wpd_now;
			const wpd_days = Math.floor(wpd_distance / (1000 * 60 * 60 * 24));
			const wpd_hours = Math.floor((wpd_distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			const wpd_minutes = Math.floor((wpd_distance % (1000 * 60 * 60)) / (1000 * 60));
			const wpd_seconds = Math.floor((wpd_distance % (1000 * 60)) / 1000);
			if(wpd_days > 0){document.getElementById("wpd_days_<?php echo $ident; ?>").innerHTML = wpd_days + "<span class='wpd_date_name'><?php echo $wpd_insert_basic["countdown_day"][0];?></span>";}
			if((wpd_hours > 0) || (wpd_days > 0)){document.getElementById("wpd_hours_<?php echo $ident; ?>").innerHTML = wpd_hours + "<span class='wpd_date_name'><?php echo $wpd_insert_basic["countdown_hour"][0];?></span>";}
			if((wpd_hours > 0) || (wpd_days > 0) || (wpd_minutes > 0)){document.getElementById("wpd_minutes_<?php echo $ident; ?>").innerHTML = wpd_minutes + "<span class='wpd_date_name'><?php echo $wpd_insert_basic["countdown_min"][0];?></span>";}
			if((wpd_hours > 0) || (wpd_days > 0) || (wpd_minutes > 0) || (wpd_seconds > 0)){document.getElementById("wpd_seconds_<?php echo $ident; ?>").innerHTML = wpd_seconds + "<span class='wpd_date_name'><?php echo $wpd_insert_basic["countdown_sec"][0];?></span>";}
			if(wpd_distance < 0)
			{
				document.getElementById("wpd_image_medium_rectangle_<?php echo $ident; ?>").setAttribute("style","display:none");
			}
		
		}, 1000);
});
</script>
