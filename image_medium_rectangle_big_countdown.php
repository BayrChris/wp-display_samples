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
			
			'controller'		=> 'Link,Background,Title,Description,Image,Logo,Countdown,Countdown-Title',

			
			'width'	 			=> 300,
			'height'			=> 250,
			
			'link'				=> ['','Link','url','link','Landingpage'],
			
			'bg'				=> ['#FF6153','Background','color','bg','Background color','style.background'],
			'bg_height'			=> [80,'Background','range','bg_height','Background Height','style.height',"'px'"],
			
			
			'title'				=> ['50% OFF','Title','text','title','Title','innerHTML'],
			'title_font_size'	=> [31,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#FFFFFF','Title','color','title_color','Title font color','style.color'],
			'title_margin_hor'	=> [20,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'	=> [32,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_text_stroke' => [2,'Title','range','title_text_stroke', 'Title Text Stroke','style.webkitTextStrokeWidth',"'px'"],
			
			'desc'				=> ['Fitness equipement','Description','text','desc','Description','innerHTML'],
			'desc_font_size'	=> [15,'Description','range','desc_font_size','Description font size','style.fontSize',"'px'"],
			'desc_margin_hor'	=> [20,'Description','range','desc_margin_hor','Description horizontal margin','style.marginLeft',"'px'"],
			'desc_margin_ver'	=> [20,'Description','range','desc_margin_ver','Description vertical margin','style.marginTop',"'px'"],
			
			'image_url'				=> ['https://wp-display.com/wp-content/uploads/rowmachine_left.jpg','Image','button','image_url','Image'],
	
			'image_size'		=> [360,'Image','range','image_size','Image Size','style.backgroundSize',"'px'"],
			'image_margin_hor'	=> [0,'Image','range','image_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'image_margin_ver'	=> [-26,'Image','range','image_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'image_width'		=> [300,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'		=> [250,'Image','range','image_height','Image height','style.height',"'px'"],
			
			'logo'				=> ['https://wp-display.com/wp-content/uploads/logo_line_w.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'	=> [220,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'	=> [220,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'		=> [60,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
			'countdown_end'		=> ['2025-04-27 00:00:00','Countdown','datetime-local','countdown_end','End of countdown'],
			'countdown_margin_hor'	=> [180,'Countdown','range','countdown_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'countdown_margin_ver'	=> [90,'Countdown','range','countdown_margin_ver','Margin vertical','style.marginTop',"'px'"],
			
			'countdown_title'		=> ['DAYS LEFT','Countdown-Title','text','countdown_title','Title','innerHTML'],
			'countdown_color'		=> ['#ffffff','Countdown-Title','color','countdown_color','Color','style.color'],

		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>





<?php
	$ident_var = 'abcdefghwortzw';
	$ident = str_shuffle($ident_var).date('H');
	
	?>
	
<style>	
	.wpd_overlay_<?php echo $ident; ?> a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
	.wpd_big_expried_<?php echo $ident; ?> {
		display: none;
	}
	
		
</style>



<div id="sec_<?php echo $ident; ?>" class="">
<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
	style="
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"];?>px;
		overflow: hidden;
		position: relative;
			">
	<div class="" id="wpd_start_image_container">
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
	<div id="Countdown_PREVIEW" style="
			color: <?php echo $wpd_insert_basic["bg"][0]; ?>;
			font-size: 130px;
			position: absolute;
			margin-top: <?php echo $wpd_insert_basic["countdown_margin_ver"][0];?>px !important;
			margin-left: <?php echo $wpd_insert_basic["countdown_margin_hor"][0];?>px !important;
			font-family: Arial;
			-webkit-text-stroke-width: 10px;
			line-height: 0.78em;
			display: ruby;
		">
			<div id="wpd_days_<?php echo $ident; ?>"></div>
			<div id="Countdown-Title_PREVIEW" style="
				font-size: 10px; 
				color: <?php echo $wpd_insert_basic["countdown_color"][0];?>;
				-webkit-text-stroke-width: 0px !important;
				text-align: center;
				position: absolute;
				z-index: 999;
				line-height: 1em;
				width: 100%;
				"> 
				<?php echo $wpd_insert_basic["countdown_title"][0]; ?>

			</div>
	</div>	
	
	<div class="" id="Background_PREVIEW"
			style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>;
			height: <?php echo $wpd_insert_basic["bg_height"][0];?>px!important;
			width: 130%;
			position: absolute;
			bottom: 0px;
			border-radius: 63% 66% 40% 0% / 50% 60%;
			">
				
		<p id="Desc_PREVIEW"  class=""
			style="
				font-size: <?php echo $wpd_insert_basic["desc_font_size"][0];?>px !important; 
				color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["desc_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["desc_margin_hor"][0];?>px !important;
				font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
				position: absolute !important;
				z-index: 9999 !important;
				text-align: center !important;
				">
				
				
				<?php echo $wpd_insert_basic["desc"][0]; ?>
		</p>
				
							
		<p id="Title_PREVIEW"  class=""
			style="
				font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
				color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
				font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
				position: absolute !important;
				z-index: 9999 !important;
				text-align: center !important;
				-webkit-text-stroke-width: <?php echo $wpd_insert_basic["title_text_stroke"][0];?>px !important;
				">
				
				
				<?php echo $wpd_insert_basic["title"][0]; ?>
		</p>
	</div>
	
	
	<div id="Logo_PREVIEW" 
		style="
			margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
			margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
			width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
			height: auto;
			position: absolute;	
			">
		<img style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0];?>"/>		
	</div>
	<?php
		if(!empty($wpd_insert_basic["link"][0]))
		{
			?>
				<div class="wpd_overlay_<?php echo $ident; ?>"><a href="<?php echo $wpd_insert_basic["link"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
			<?
		}
	?>	
	
</div>
</div>


<script>
function startCountdown(endDate, elementId, expiredClass) {
    const element = document.getElementById(elementId);
    const daysElement = document.getElementById("wpd_days_<?php echo $ident; ?>");
    
    function updateCountdown() {
        const now = new Date();
        const end = new Date(endDate);
        
        let timeDiff = Math.ceil((end - now) / (1000 * 60 * 60 * 24));
        
        if (timeDiff < 1) {
            timeDiff = 1; // Stellt sicher, dass mindestens "1 Tag" angezeigt wird
        }

        if (daysElement) {
            daysElement.innerHTML = `${timeDiff}`;
        }

        if (now >= end) {
            element.classList.add(expiredClass);
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 86400000); // Aktualisierung alle 24 Stunden
}

		startCountdown("<?php echo $wpd_insert_basic["countdown_end"][0]; ?>", "sec_<?php echo $ident; ?>", "wpd_big_expried_<?php echo $ident; ?>");		

</script>
