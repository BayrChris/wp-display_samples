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
			
			'controller'			=> 'Link,Background,Title,Toptext,Subtext,Image,Logo',

			
			'width'	 				=> 970,
			'height'				=> [250,'Background','range','bg_height','Banner height','style.height',"'px'"],
			
			
			
			'link'					=> ['','Link','url','link','Landingpage'],
			
			'bg'					=> ['#efefef','Background','color','bg','Background color','style.background'],
			
			'title'					=> ['50% OFF','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [70,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_line_height'		=> [70,'Title','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_margin_hor'		=> [620,'Title','range','title_margin_hor','Title horizontal margin','style.left',"'px'"],
			'title_margin_ver'		=> [85,'Title','range','title_margin_ver','Title vertical margin','style.top',"'px'"],
			'title_width'			=> [300,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_height'			=> [130,'Title','range','title_height','Title height','style.height',"'px'"],
			
			'toptext'					=> ['ANY SPORTSEQUIPEMENT','Toptext','text','toptext','Top-Text','innerHTML'],
			'toptext_font_size'			=> [14,'Toptext','range','toptext_font_size','Top-Text font size','style.fontSize',"'px'"],
			'toptext_line_height'		=> [1,'Toptext','range','toptext_line_height','Top-Text line height','style.lineHeight',"'px'"],
			'toptext_font_family'		=> ['Tahoma, sans-serif','Toptext','select','toptext_font_family','Top-Text font family','style.fontFamily','Font_family'],
			'toptext_color'				=> ['#000000','Toptext','color','toptext_color','Top-Text font color','style.color'],
			'toptext_margin_hor'		=> [646,'Toptext','range','toptext_margin_hor','Top-Text horizontal margin','style.left',"'px'"],
			'toptext_margin_ver'		=> [40,'Toptext','range','toptext_margin_ver','Top-Text vertical margin','style.top',"'px'"],
			'toptext_width'				=> [250,'Toptext','range','toptext_width','Top-Text width','style.width',"'px'"],
			'toptext_height'			=> [30,'Toptext','range','toptext_height','Top-Text height','style.height',"'px'"],
			
			'subtext'					=> ['Until the last of the month','Subtext','text','subtext','Subtext','innerHTML'],
			'subtext_font_size'			=> [14,'Subtext','range','subtext_font_size','Sub-Text font size','style.fontSize',"'px'"],
			'subtext_line_height'		=> [14,'Subtext','range','subtext_line_height','Sub-Text line height','style.lineHeight',"'px'"],
			'subtext_font_family'		=> ['Tahoma, sans-serif','Subtext','select','subtext_font_family','Sub-Text font family','style.fontFamily','Font_family'],
			'subtext_color'				=> ['#000000','Subtext','color','subtext_color','Sub-Text font color','style.color'],
			'subtext_margin_hor'		=> [654,'Subtext','range','subtext_margin_hor','Sub-Text horizontal margin','style.left',"'px'"],
			'subtext_margin_ver'		=> [170,'Subtext','range','subtext_margin_ver','Sub-Text vertical margin','style.top',"'px'"],
			'subtext_width'				=> [228,'Subtext','range','subtext_width','Sub-Text width','style.width',"'px'"],
			'subtext_height'			=> [63,'Subtext','range','subtext_height','Sub-Text height','style.height',"'px'"],

			'image'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg','Image','button','image','Image'],
			'image_size'			=> [500,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_width'			=> [500,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'			=> [250,'Image','range','image_height','Image height','style.height',"'px'"],
			'image_margin_hor'		=> [0,'Image','range','image_margin_hor','Margin horizontal','style.left',"'px'"],
			'image_margin_ver'		=> [0,'Image','range','image_margin_ver','Margin vertical','style.top',"'px'"],
			
			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],
			
			'logo_margin_hor'		=> [524,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [217,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_width'			=> [148,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>



<?php
	$ident_var = 'billboard';
	$ident = str_shuffle($ident_var).date('H');
	
	?>




<style>
	.wpd_section_container_<?php echo $ident; ?> {
	position: relative !important;
	width: 100%;
	}
	
	
	.wpd_overlay a {
		position: absolute;
		width: 100%;
		height: 100%;
		top: 0px;
		left: 0px;
	}
	
	@media(max-width: 970px)
	{
		.wpd_01_container {
			display: none !important;
		}
	}
		

</style>


<div id="wpd_01_<?php echo $ident; ?>" class="wpd_01_container wpd_sample_display" style="display: inline;">
	<div class="wpd_banner_preview_container_<?php echo $ident; ?>" id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 
			width: <?php echo $wpd_insert_basic["width"];?>px; 
			height: <?php echo $wpd_insert_basic["height"][0];?>px;
			overflow: hidden;
			position: relative;
			display: flex;
			justify-content: start;
			
				">
					
			<div class="wpd_section_container_<?php echo $ident; ?>">
				<div class="slide-in-from-left_1_<?php echo $ident; ?>" id="Image_PREVIEW" style="
					background-image: url(<?php echo $wpd_insert_basic["image"][0];?>);
					background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
					background-repeat: no-repeat;
					background-position: center;
					background-size: cover; 
					top: <?php echo $wpd_insert_basic["image_margin_ver"][0];?>px !important;
					left: <?php echo $wpd_insert_basic["image_margin_hor"][0];?>px !important;
					height: <?php echo $wpd_insert_basic["image_height"][0];?>px!important;
					width: <?php echo $wpd_insert_basic["image_width"][0];?>px!important;
					position: absolute;	
							">
								
				</div>
				<?php
					if(!empty($wpd_insert_basic["link_1"][0]))
					{
						?>
							<div class="wpd_overlay"><a href="<?php echo $wpd_insert_basic["link_1"][0]; ?>?dis=<?php echo $id;?>" target="_blank"></a></div>
						<?
					}
				?>	
				
			</div>
			
			<div id="Toptext_PREVIEW"
				 class="auto-font_<?php echo $ident; ?>" 
					style="
						color: <?php echo $wpd_insert_basic["toptext_color"][0];?> !important;
						top: <?php echo $wpd_insert_basic["toptext_margin_ver"][0];?>px !important;
						left: <?php echo $wpd_insert_basic["toptext_margin_hor"][0];?>px !important;
						font-family: <?php echo $wpd_insert_basic["toptext_font_family"][0];?> !important;
						position: absolute !important;
						text-align: center !important;
						position: absolute;	
						width: <?php echo $wpd_insert_basic["toptext_width"][0];?>px!important;
						height: <?php echo $wpd_insert_basic["toptext_height"][0];?>px!important;
						font-size: <?php echo $wpd_insert_basic["toptext_font_size"][0];?>px !important; 
						line-height: <?php echo $wpd_insert_basic["toptext_font_size"][0];?>px !important;
						">
						
						
						<?php echo $wpd_insert_basic["toptext"][0]; ?>
				
			</div>	
						
					
			<div id="Title_PREVIEW"
				
				 class=" auto-font_<?php echo $ident; ?>" 
					style="
						color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
						top: <?php echo $wpd_insert_basic["title_margin_ver"][0];?>px !important;
						left: <?php echo $wpd_insert_basic["title_margin_hor"][0];?>px !important;
						font-family: <?php echo $wpd_insert_basic["title_font_family"][0];?> !important;
						position: absolute !important;
						text-align: center !important;
						position: absolute;	
						width: <?php echo $wpd_insert_basic["title_width"][0];?>px!important;
						height: <?php echo $wpd_insert_basic["title_height"][0];?>px!important;
						font-size: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important; 
						line-height: <?php echo $wpd_insert_basic["title_font_size"][0];?>px !important;
						">
						
						
						<?php echo $wpd_insert_basic["title"][0]; ?>
							
			</div>	
			
			<div id="Subtext_PREVIEW"
				
				 class="auto-font_<?php echo $ident; ?>" 
					style="
						color: <?php echo $wpd_insert_basic["subtext_color"][0];?> !important;
						top: <?php echo $wpd_insert_basic["subtext_margin_ver"][0];?>px !important;
						left: <?php echo $wpd_insert_basic["subtext_margin_hor"][0];?>px !important;
						font-family: <?php echo $wpd_insert_basic["subtext_font_family"][0];?> !important;
						position: absolute !important;
						text-align: center !important;
						position: absolute;	
						width: <?php echo $wpd_insert_basic["subtext_width"][0];?>px!important;
						height: <?php echo $wpd_insert_basic["subtext_height"][0];?>px!important;
						font-size: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important; 
						line-height: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important;
						">
						
						
						<?php echo $wpd_insert_basic["subtext"][0]; ?>
				
			</div>	
			
	
			<div id="Logo_PREVIEW"
				
					style="
						top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
						left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
						width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
						height: auto;
						position: absolute;	
						background-repeat: no-repeat;
						">
					<img style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0]; ?>">
				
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


