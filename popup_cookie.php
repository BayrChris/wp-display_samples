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
			
			'controller'			=> 'Background,Image,Title,Toptitle,Subtitle,Popup-Config',
			
			
			'bg'					=> ['rgba(0,0,0,0.9)','Background','color','bg','Background color','style.background'],
			
			'image_url'				=> ['https://wp-display.com/wp-content/uploads/hometrainer.jpg','Image','button','image_url','Image'],
			'image_size'			=> [723,'Image','range','image_size','Image Size','style.backgroundSize',"'px'"],
			'image_position'		=> [-335,'Image','range','image_position','Image Position','style.backgroundPosition',"'px'"],
			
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





			'popup'	=> [1440,'Popup-Config','select','popup','Popup-Configuraton','',''],

			
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>


<style>
.wpd_popup_background_container {
	position: fixed;
	width: 100%;
	height: 100%;
	top: 0;
	left: 0;
	z-index: 99999999;
}

.wpd_popup {
	width: 80%;
	max-width: 600px;
	height: 400px;
	position: absolute;
	background: #fff;
	margin: auto;
	top: 0;
	left: 0;
	bottom: 0;
	right: 0;
}


.wpd_popup_close {
	mix-blend-mode: exclusion;
	font-size: 30px;
	color: #fff;
	position: absolute;
	right: 20px;
	top: 20px;
	cursor: pointer;
}


.wpd_popup_desc_container {
	position: absolute;
	right: 0;
	top: 0;
	text-align: center;
	width: 400px;
}

.wpd_ab_center {
	position: absolute;
	left: 50%;
	-webkit-transform: translateX(-50%);
	transform: translateX(-50%)
	}	
	
.wpd_show {
	display: block !important;
}

.wpd_show.wpd_none_show {
	display: none !important;
}	

</style>



<div id="Background_PREVIEW" class="wpd_popup_background_container wpd_display_tester wpd_show wpd_none_show" style="background: <?php echo $wpd_insert_basic["bg"][0];?> !important">
		
		<div class="wpd_popup_close" id="wpd_popup_close" onclick="wpd_popup()" >X</div>		
		
		<div class="wpd_popup" id="Popup_PREVIEW">
			<div class="wpd_popup_image" id="Image_PREVIEW"
				style="
						background-image: url(<?php echo $wpd_insert_basic["image_url"][0];?>) !important;
						width: 200px;
						height: 400px;
						background-size: <?php echo $wpd_insert_basic["image_size"][0];?>px !important;
						background-repeat: no-repeat;
						background-position: <?php echo $wpd_insert_basic["image_position"][0];?>px !important;
						position: absolute;
						left: 0px;
						top: 0px;					
						"
						
			>
				
			</div>
			<div class="wpd_popup_desc_container">
				<div id="Toptext_PREVIEW"
					 class="auto-font_<?php echo $ident; ?>" 
						style="
							color: <?php echo $wpd_insert_basic["toptext_color"][0];?> !important;
							top: <?php echo $wpd_insert_basic["toptext_margin_ver"][0];?>px !important;
							left: <?php echo $wpd_insert_basic["toptext_margin_hor"][0];?>px !important;
							font-family: <?php echo $wpd_insert_basic["toptext_font_family"][0];?> !important;
							position: absolute !important;
							z-index: 9999 !important;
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
							z-index: 9999 !important;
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
							z-index: 9999 !important;
							text-align: center !important;
							position: absolute;	
							width: <?php echo $wpd_insert_basic["subtext_width"][0];?>px!important;
							height: <?php echo $wpd_insert_basic["subtext_height"][0];?>px!important;
							font-size: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important; 
							line-height: <?php echo $wpd_insert_basic["subtext_font_size"][0];?>px !important;
							">
							
							
							<?php echo $wpd_insert_basic["subtext"][0]; ?>
					
				</div>	
				
				
			</div>
		</div>
		
</div>

<script>
	

	function wpdgetCookie(name) 
	{
	    const cookies = document.cookie.split('; ');
	    for (let cookie of cookies) 
	    {
	        let [key, value] = cookie.split('=');
	        if (key === name) 
	        {
	            return value;
	        }
	    }
	    return null;
	}
	
	window.onload = function() 
	{
		const datetime = Date.now();
		console.log(datetime);
		console.log(parseInt(wpdgetCookie("popup_close")));
		
		if(parseInt(wpdgetCookie("popup_close")) < 1 || isNaN(parseInt(wpdgetCookie("popup_close"))) )
		{
			document.getElementById("Background_PREVIEW").classList.remove("wpd_none_show");
		}
		else
		{
			if(datetime > parseInt(wpdgetCookie("popup_close")))
			{
				document.getElementById("Background_PREVIEW").classList.remove("wpd_none_show");
			}
			else
			{
				document.getElementById("Background_PREVIEW").classList.add("wpd_none_show");
			}
		}
	}
	
	function wpd_popup()
	{
		document.getElementById("Background_PREVIEW").classList.add("wpd_none_show");
			
		// 5 Minuten plus
		
		const expires = new Date();
		expires.setMinutes(expires.getMinutes() + <?php echo $wpd_insert_basic["popup"][0];?>);
		
		
		document.cookie = `popup_close=${expires.getTime()}; path=/`;
		
		var c_popup_close = parseInt(wpdgetCookie("popup_close"));
		
	
	}	
	
	function wpd_display_test()
	{	
		document.querySelectorAll(".wpd_display_tester").forEach((element) => element.classList.remove("wpd_none_show"));
	}
	
</script>
	
