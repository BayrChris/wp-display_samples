<?php
	require 'functions.php';


		$wpd_insert_basic = array(
			
			'controller'		=> 'Link,Background,Title,Image,Logo',

			
			'width'	 			=> 160,
			'height'			=> 600,
			
			'link'				=> ['','Link','url','link','Landingpage'],
			
			'bg'				=> ['#ffa800','Background','color','bg','Background color','style.background'],
			
			'title'				=> ['Super Sale','Title','text','title','Title','innerHTML'],
			'title_font_size'	=> [20,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#ffffff','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'	=> ['#cc0000','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'	=> [20,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'	=> [80,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'		=> [14,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'	=> [1,'Title','range','title_line_height','Title line height','style.lineHeight'],
			'title_width'		=> [80,'Title','range','title_width','Title width','style.width',"'px'"],
			
			'image'				=> ['https://wp-display.com/wp-content/uploads/vulture.jpg','Image','button','image','Banner image'],
	
			'image_size'		=> [161,'Image','range','image_size','Image Size','style.backgroundSize',"'px'"],
			'image_margin_hor'	=> [0,'Image','range','image_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'image_margin_ver'	=> [-19,'Image','range','image_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'image_width'		=> [100,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'		=> [100,'Image','range','image_height','Image height','style.height',"'px'"],
			'image_rotate'		=> [0,'Image','range','image_rotate','Image rotate','transform',"'deg'"],
			
			'logo'				=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_size'			=> [93,'Logo','range','logo_size','Logo Size','style.backgroundSize',"'px'"],
			'logo_margin_hor'	=> [-5,'Logo','range','logo_margin_hor','Margin horizontal','style.marginLeft',"'px'"],
			'logo_margin_ver'	=> [-10,'Logo','range','logo_margin_ver','Margin vertical','style.marginTop',"'px'"],
			'logo_width'		=> [100,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			'logo_height'		=> [100,'Logo','range','logo_height','Logo height','style.height',"'px'"],
			'logo_rotate'		=> [0,'Logo','range','logo_rotate','Logo rotate','transform',"'deg'"],
			

		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>


<style>
	.wpd_section_container {
	position: relative;
	height: 33%;
	width: 100%;
}
.wpd_overlay a {
	position: absolute;
	width: 100%;
	height: 100%;
	top: 0px;
	left: 0px;
}
</style>



<div class="wpd_banner_preview_container" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
		width: <?php echo $wpd_insert_basic["width"];?>px; 
		height: <?php echo $wpd_insert_basic["height"];?>px;
		overflow: hidden;
		position: relative;
		
			">
	<div class="wpd_image wpd_section_container" id="wpd_start_image_container">
		<div id="Image_PREVIEW" 
			style="
				background-image: url(<?php echo $wpd_insert_basic["image"][0];?>);
				background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
				margin-top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
				transform: rotate(<?php echo $wpd_insert_basic["image_rotate"][0];?>deg) !important;
				background-repeat: no-repeat;
				background-position: left; 
				height: <?php echo $wpd_insert_basic["image_height"][0];?>%!important;
				width: <?php echo $wpd_insert_basic["image_width"][0];?>%!important;
				position: absolute;	
				">
		</div>		
		
	</div>
	
	<div class="wpd_section_container" id="wpd_title_preview_container">
		<p id="Title_PREVIEW"  
			style="
				font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
				background: <?php echo $wpd_insert_basic["title_bg_color"][0];?> !important; 
				padding: <?php echo $wpd_insert_basic["title_padding"][0];?>px !important; 
				line-height: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important;
				color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
				margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
				margin-left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
				margin-top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
				font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
				position: absolute !important;
				z-index: 9999 !important;
				text-align: center !important;
				position: absolute;	
				">
				
				
				<?php echo $wpd_insert_basic["title"][0]; ?>
		</p>
	</div>
	
	
	<div class="wpd_logo wpd_section_container" id="wpd_logo_image_container">
		<div id="Logo_PREVIEW"
			style="
				background-image: url(<?php echo $wpd_insert_basic["logo"][0];?>);
				margin-left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
				margin-top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
				background-size: <?php echo $wpd_insert_basic["logo_size"][0];?>% !important;
				transform: rotate(<?php echo $wpd_insert_basic["logo_rotate"][0];?>deg) !important;
				background-repeat: no-repeat;
				background-position: right; 
				height: <?php echo $wpd_insert_basic["logo_height"][0];?>%!important;
				width: <?php echo $wpd_insert_basic["logo_width"][0];?>%!important;
				position: absolute;	
				">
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
