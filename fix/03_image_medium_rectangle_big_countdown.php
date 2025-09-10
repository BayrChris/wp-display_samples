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
	require '../admin.js';


		$wpd_insert_basic = array(
			
			'controller'		=> 'Link,Title,Description,Image,Content,Logo,Countdown,Countdownstyle,Countdowntitle',

			
			'width'	 			=> 300,
			'height'			=> 250,
			
			'link'				=> ['','Link','url','link','Landingpage'],
			
			'content_bg'			=> ['#FF6153','Content','color','bg','Content color','style.background'],
			'content_margin_hor'	=> [0,'Content','range','content_margin_hor','Content Margin horizontal','style.left',"'px'"],
			'content_margin_ver'	=> [130,'Content','range','content_margin_ver','Content Margin vertical','style.top',"'px'"],
			'content_width'			=> [320,'Content','range','content_width','Content width','style.width',"'px'"],
			'content_height'		=> [150,'Content','range','content_height','Content height','style.height',"'px'"],
			
			'title'				=> ['50% OFF','Title','text','title','Title','innerHTML'],
			'title_font_size'	=> [31,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#FFFFFF','Title','color','title_color','Title font color','style.color'],
			'title_margin_hor'	=> [20,'Title','range','title_margin_hor','Title horizontal margin','style.left',"'px'"],
			'title_margin_ver'	=> [190,'Title','range','title_margin_ver','Title vertical margin','style.top',"'px'"],
			'title_text_stroke' => [2,'Title','range','title_text_stroke', 'Title Text Stroke','style.webkitTextStrokeWidth',"'px'"],
			'title_line_height'	=> [31,'Title','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'title_width'		=> [200,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_height'		=> [50,'Title','range','title_height','Title height','style.height',"'px'"],
			
			'countdowntitle_width'		=> [300,'Title','range','countdowntitle_width','Title width','style.width',"'px'"],
			'countdowntitle_height'		=> [250,'Title','range','countdowntitle_height','Title height','style.height',"'px'"],
			
			'description'				=> ['Fitness equipement','Description','text','description','Description','innerHTML'],
			'description_font_size'		=> [16,'Description','range','description_font_size','Description font size','style.fontSize',"'px'"],
			'description_margin_hor'	=> [20,'Description','range','description_margin_hor','Description horizontal margin','style.left',"'px'"],
			'description_margin_ver'	=> [170,'Description','range','description_margin_ver','Description vertical margin','style.top',"'px'"],
			'description_line_height'	=> [16,'Description','range','description_line_height','Description line height','style.lineHeight',"'px'"],
			'description_width'			=> [200,'Description','range','description_width','Description width','style.width',"'px'"],
			'description_height'		=> [50,'Description','range','description_height','Description height','style.height',"'px'"],
			
			'image_url'			=> ['https://wp-display.com/wp-content/uploads/rowmachine_left.jpg','Image','button','image_url','Image'],
	
			'image_size'		=> [360,'Image','range','image_size','Image Size','style.backgroundSize',"'px'"],
			'image_margin_hor'	=> [0,'Image','range','image_margin_hor','Margin horizontal','style.left',"'px'"],
			'image_margin_ver'	=> [-26,'Image','range','image_margin_ver','Margin vertical','style.top',"'px'"],
			'image_width'		=> [300,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'		=> [250,'Image','range','image_height','Image height','style.height',"'px'"],
			
			'logo'				=> ['https://wp-display.com/wp-content/uploads/logo_line_w.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'	=> [235,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'	=> [225,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'		=> [60,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
			'countdown_end'			=> ['2025-07-30 00:00:00','Countdown','datetime-local','countdown_end','End of countdown'],
			
			'countdown_title_color'	=> ['#FFFFFF','Countdownstyle','color','countdown_title_color','Countdown Title font color','style.color'],
			'countdown_margin_hor'	=> [230,'Countdownstyle','range','countdown_margin_hor','Margin horizontal','style.left',"'px'"],
			'countdown_margin_ver'	=> [60,'Countdownstyle','range','countdown_margin_ver','Margin vertical','style.top',"'px'"],
			'countdown_font_size'	=> [120,'Countdownstyle','range','countdown_font_size','Countdown font size','style.fontSize',"'px'"],
			'countdown_line_height'		=> [120,'Countdownstyle','range','countdown_line_height','Countdown line height','style.lineHeight',"'px'"],
			'countdown_width'		=> [100,'Countdownstyle','range','countdown_width','Countdown width','style.width',"'px'"],
			'countdown_height'		=> [100,'Countdownstyle','range','countdown_height','Countdown height','style.height',"'px'"],
			
			'countdowntitle'			=> ['DAYS LEFT','Countdowntitle','text','countdowntitle','Countdowntitle','innerHTML'],
			'countdowntitle_color'		=> ['#FFFFFF','Countdowntitle','color','countdowntitle_color','Countdowntitle font color','style.color'],
			'countdowntitle_font_size'	=> [10,'Countdowntitle','range','countdowntitle_font_size','Countdowntitle font size','style.fontSize',"'px'"],
			'countdowntitle_line_height'=> [10,'Countdowntitle','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'countdowntitle_family'		=> ['Tahoma, sans-serif','Countdowntitle','select','countdowntitle_family','Countdowntitle font family' ,'style.fontFamily','Font_family'],
			'countdowntitle_margin_hor'	=> [233,'Countdowntitle','range','countdowntitle_margin_hor','Countdowntitle Margin horizontal','style.left',"'px'"],
			'countdowntitle_margin_ver'	=> [170,'Countdowntitle','range','countdowntitle_margin_ver','Countdowntitle Margin vertical','style.top',"'px'"],
			'countdowntitle_width'		=> [100,'Countdowntitle','range','countdowntitle_width','Countdowntitle width','style.width',"'px'"],
			'countdowntitle_height'		=> [10,'Countdowntitle','range','countdowntitle_height','Countdowntitle height','style.height',"'px'"],

		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>





<?php
	$ident_var = 'bigcountdown109';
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
	
	}
	
		
</style>



<div id="sec_<?php echo $ident; ?>" class="wpd_sample_wrapper wpd_sample_display">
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
				top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
				left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
				background-repeat: no-repeat;
				background-position: left; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
				position: absolute;	
				">
		</div>		
				 
		
	</div>
	<div id="Countdownstyle_PREVIEW" class="wpd_no_drag" style="
			color: <?php echo $wpd_insert_basic["countdown_title_color"][0]; ?>;
			font-size: <?php echo $wpd_insert_basic["countdown_font_size"][0];?>px !important;
			line-height: <?php echo $wpd_insert_basic["countdown_line_height"][0];?>px !important;
			position: absolute;
			top: <?php echo $wpd_insert_basic["countdown_margin_ver"][0];?>px !important;
			left: <?php echo $wpd_insert_basic["countdown_margin_hor"][0];?>px !important;
			width: <?php echo $wpd_insert_basic["countdown_width"][0];?>px !important;
			height: <?php echo $wpd_insert_basic["countdown_height"][0];?>px !important;
			font-family: Arial;
			-webkit-text-stroke-width: 10px;
			display: ruby;
			z-index: 999;
			text-align: right;
		">
			<span class="wpd_no_drag" id="wpd_days_<?php echo $ident; ?>"></span>
	</div>	
	
	<div id="Countdowntitle_PREVIEW"  class="" style="
			font-size: <?php echo $wpd_insert_basic["countdowntitle_font_size"][0];?>px !important; 
			color: <?php echo $wpd_insert_basic["countdowntitle_color"][0];?> !important;
			top: <?php echo $wpd_insert_basic["countdowntitle_margin_ver"][0];?>px !important;
			left: <?php echo $wpd_insert_basic["countdowntitle_margin_hor"][0];?>px !important;
			font-family: <?php echo $wpd_insert_basic["countdowntitle_family"][0];?> !important;
			line-height: <?php echo $wpd_insert_basic["countdowntitle_height"][0];?>px !important;
			width: <?php echo $wpd_insert_basic["countdowntitle_width"][0];?>px !important;
			height: <?php echo $wpd_insert_basic["countdowntitle_height"][0];?>px !important;
			position: absolute !important;
			z-index: 99 !important;
			text-align: left !important;
		"> 
		<?php echo $wpd_insert_basic["countdowntitle"][0]; ?>

	</div>
	
	<div class="" id="Content_PREVIEW"
			style="
			background: <?php echo $wpd_insert_basic["content_bg"][0]; ?>;
			height: <?php echo $wpd_insert_basic["content_height"][0];?>px!important;
			width: <?php echo $wpd_insert_basic["content_width"][0];?>px!important;
			top: <?php echo $wpd_insert_basic["content_margin_ver"][0];?>px !important;
			left: <?php echo $wpd_insert_basic["content_margin_hor"][0];?>px !important;
			position: absolute;
			border-radius: 63% 66% 40% 0% / 50% 60%;
			">
	</div>
				
	<div id="Description_PREVIEW"  class=""
		style="
			font-size: <?php echo $wpd_insert_basic["description_font_size"][0];?>px !important; 
			line-height: <?php echo $wpd_insert_basic["description_line_height"][0];?>px !important;
			color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
			top: <?php echo $wpd_insert_basic["description_margin_ver"][0];?>px !important;
			left: <?php echo $wpd_insert_basic["description_margin_hor"][0];?>px !important;
			font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
			width: <?php echo $wpd_insert_basic["description_width"][0];?>px !important;
			height: <?php echo $wpd_insert_basic["description_height"][0];?>px !important;
			position: absolute !important;
			z-index: 9999 !important;
			text-align: left !important;
			">
			
			
			<?php echo $wpd_insert_basic["description"][0]; ?>
	</div>
			
						
	<div id="Title_PREVIEW"  class=""
		style="
			font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
			color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
			top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
			left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
			font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
			line-height: <?php echo $wpd_insert_basic["title_line_height"][0];?>px !important;
			width: <?php echo $wpd_insert_basic["title_width"][0];?>px !important;
			height: <?php echo $wpd_insert_basic["title_height"][0];?>px !important;
			position: absolute !important;
			z-index: 9999 !important;
			text-align: left !important;
			-webkit-text-stroke-width: <?php echo $wpd_insert_basic["title_text_stroke"][0];?>px !important;
			">
			
			
			<?php echo $wpd_insert_basic["title"][0]; ?>
	</div>
	
	
	<div id="Logo_PREVIEW" 
		style="
			left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
			top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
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


