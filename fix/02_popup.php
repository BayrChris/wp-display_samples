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
			
			'controller'			=> 'Overlay,Popup,Image,Title,Toptext,Subtext,Popup-Config,Logo',
			
			
			'bg'					=> ['rgba(0,0,0,0.9)','Overlay','color','bg','Overlay color','style.background'],
			'background'			=> ['rgba(255,255,255,1)','Popup','color','background','Background color','style.background'],
			
			
			'image'					=>['https://wp-display.com/wp-content/uploads/hometrainer.jpg','Image','button','image','Image'],
			'image_size'			=> [720,'Image','range','image_size','Image size','style.backgroundSize',"'px'"],
			'image_width'			=> [250,'Image','range','image_width','Image width','style.width',"'px'"],
			'image_height'			=> [400,'Image','range','image_height','Image height','style.height',"'px'"],
			'image_margin_hor'		=> [0,'Image','range','image_margin_hor','Margin horizontal','style.left',"'px'"],
			'image_margin_ver'		=> [0,'Image','range','image_margin_ver','Margin vertical','style.top',"'px'"],
			
			'title'					=> ['50% OFF','Title','text','title','Title','innerHTML'],
			'title_font_size'		=> [60,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_line_height'		=> [60,'Title','range','title_line_height','Title line height','style.lineHeight',"'px'"],
			'title_font_family'		=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family','style.fontFamily','Font_family'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_margin_hor'		=> [63,'Title','range','title_margin_hor','Title horizontal margin','style.left',"'px'"],
			'title_margin_ver'		=> [120,'Title','range','title_margin_ver','Title vertical margin','style.top',"'px'"],
			'title_width'			=> [300,'Title','range','title_width','Title width','style.width',"'px'"],
			'title_height'			=> [130,'Title','range','title_height','Title height','style.height',"'px'"],
			
			'toptext'					=> ['ANY SPORTSEQUIPEMENT','Toptext','text','toptext','Top-Text','innerHTML'],
			'toptext_font_size'			=> [14,'Toptext','range','toptext_font_size','Top-Text font size','style.fontSize',"'px'"],
			'toptext_line_height'		=> [1,'Toptext','range','toptext_line_height','Top-Text line height','style.lineHeight',"'px'"],
			'toptext_font_family'		=> ['Tahoma, sans-serif','Toptext','select','toptext_font_family','Top-Text font family','style.fontFamily','Font_family'],
			'toptext_color'				=> ['#000000','Toptext','color','toptext_color','Top-Text font color','style.color'],
			'toptext_margin_hor'		=> [72,'Toptext','range','toptext_margin_hor','Top-Text horizontal margin','style.left',"'px'"],
			'toptext_margin_ver'		=> [72,'Toptext','range','toptext_margin_ver','Top-Text vertical margin','style.top',"'px'"],
			'toptext_width'				=> [250,'Toptext','range','toptext_width','Top-Text width','style.width',"'px'"],
			'toptext_height'			=> [30,'Toptext','range','toptext_height','Top-Text height','style.height',"'px'"],
			
			'subtext'					=> ['Until the last of the month','Subtext','text','subtext','Subtext','innerHTML'],
			'subtext_font_size'			=> [14,'Subtext','range','subtext_font_size','Sub-Text font size','style.fontSize',"'px'"],
			'subtext_line_height'		=> [14,'Subtext','range','subtext_line_height','Sub-Text line height','style.lineHeight',"'px'"],
			'subtext_font_family'		=> ['Tahoma, sans-serif','Subtext','select','subtext_font_family','Sub-Text font family','style.fontFamily','Font_family'],
			'subtext_color'				=> ['#000000','Subtext','color','subtext_color','Sub-Text font color','style.color'],
			'subtext_margin_hor'		=> [74,'Subtext','range','subtext_margin_hor','Sub-Text horizontal margin','style.left',"'px'"],
			'subtext_margin_ver'		=> [221,'Subtext','range','subtext_margin_ver','Sub-Text vertical margin','style.top',"'px'"],
			'subtext_width'				=> [228,'Subtext','range','subtext_width','Sub-Text width','style.width',"'px'"],
			'subtext_height'			=> [63,'Subtext','range','subtext_height','Sub-Text height','style.height',"'px'"],


			'logo'					=> ['https://wp-display.com/wp-content/uploads/logo_line.png','Logo','button','logo','Logo image'],			
			'logo_margin_hor'		=> [236,'Logo','range','logo_margin_hor','Margin horizontal','style.left',"'px'"],
			'logo_margin_ver'		=> [368,'Logo','range','logo_margin_ver','Margin vertical','style.top',"'px'"],
			'logo_size'				=> [100,'Logo','range','logo_size','Logo size','style.backgroundSize',"'px'"],
			'logo_width'			=> [148,'Logo','range','logo_width','Logo width','style.width',"'px'"],
			'logo_height'			=> [80,'Logo','range','logo_height','Logo height','style.height',"'px'"],


			'popup'	=> [1440,'Popup-Config','select','popup','Popup-Configuraton','',''],

			
		);
		//debug($wpd_insert_basic);
		
	$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
	echo $ser_wpd_insert_basic;
		
		
?>


<?php
	$ident_var = 'popup61';
	$ident = str_shuffle($ident_var).date('H');
		
	?>
<?php $cookieName = 'popup_close_' . $ident; ?>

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
	overflow: hidden;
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

.wpd_screen_tablet .wpd_popup_image {
	display: none;
}

.wpd_popup_image_mobile {
	display: none;
}

.wpd_screen_tablet .wpd_popup_image_mobile {
	display: block;
	width: 100%;
	max-height: 250px;
	height: 250px;
	overflow: hidden;
}

.wpd_screen_tablet .wpd_popup_desc_container, .wpd_popup_desc_container_mobile {
	display: none;
}

.wpd_screen_tablet .wpd_popup_desc_container_mobile {
	display: block;
}

.wpd_screen_tablet #Logo_PREVIEW, .wpd_popup_logo_mobile {
	display: none;
}

.wpd_screen_tablet .wpd_popup_logo_mobile
{
	display: block;
	width: 50%;
	position: absolute;
	top: 5%;
	left: 50%;
	transform: translateX(-50%);
}

.wpd_screen_tablet .wpd_popup {
	height: 450px;
}

</style> 


<div id="popup_<?php echo $ident; ?>" class="">

	<div id="Background_PREVIEW" class="wpd_popup_background_container wpd_display_tester wpd_show wpd_none_show wpd_sample_display" style="background: <?php echo $wpd_insert_basic["bg"][0];?> !important; ">
			
			<div class="wpd_popup_close" id="wpd_popup_close" onclick="wpd_popup_<?php echo $ident; ?>()" >X</div>		
			
			<div class="wpd_popup" id="Popup_PREVIEW"
				style="
						background:  <?php echo $wpd_insert_basic["background"][0];?>
						
							">
				<div class="wpd_popup_image_mobile">
					<img style="width: 100%;" src="<?php echo $wpd_insert_basic["image"][0]; ?>">
				</div>
				<div class="wpd_popup_desc_container_mobile" style="width: 100%; text-align: center;">
					
					<p style="font-size: 16px; margin-top: 20px;"><?php echo $wpd_insert_basic["toptext"][0]; ?></p>
					<p style="font-size: 28px; margin-top: 20px;"><?php echo $wpd_insert_basic["title"][0]; ?></p>
					<p style="font-size: 16px; margin-top: 10px;"><?php echo $wpd_insert_basic["subtext"][0]; ?></p>
				</div>
					
				<div class="wpd_popup_image" id="Image_PREVIEW"
					style="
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
								overflow: hidden;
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
					
					
					<div id="Logo_PREVIEW"
						
							style="
								background-image: url(<?php echo $wpd_insert_basic["logo"][0];?>);
								background-size: <?php echo $wpd_insert_basic["logo_size"][0];?>px !important;
								top: <?php echo $wpd_insert_basic["logo_margin_ver"][0];?>px !important;
								left: <?php echo $wpd_insert_basic["logo_margin_hor"][0];?>px !important;
								width: <?php echo $wpd_insert_basic["logo_width"][0];?>px!important;
								height: <?php echo $wpd_insert_basic["logo_height"][0];?>px!important;
								position: absolute;	
								background-repeat: no-repeat;
								">
					</div>	
					
				</div>
				
				<div class="wpd_popup_logo_mobile">
							<img style="width: 100%;" src="<?php echo $wpd_insert_basic["logo"][0]; ?>">
				</div>
			</div>
			
	</div>
</div>

<script>
	function wpdgetCookie_<?php echo $ident; ?>(name) 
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
		const datetime_<?php echo $ident; ?> = Date.now();
		const cookieName_<?php echo $ident; ?> = "popup_close_<?php echo $ident; ?>";
		const cookieValue_<?php echo $ident; ?> = parseInt(wpdgetCookie_<?php echo $ident; ?>(cookieName_<?php echo $ident; ?>));

		console.log(datetime_<?php echo $ident; ?>);
		console.log(cookieValue_<?php echo $ident; ?>);

		if (isNaN(cookieValue_<?php echo $ident; ?>) || cookieValue_<?php echo $ident; ?> < 1) 
		{
			document.getElementById("Background_PREVIEW").classList.remove("wpd_none_show");
		}
		else 
		{
			if (datetime_<?php echo $ident; ?> > cookieValue_<?php echo $ident; ?>) 
			{
				document.getElementById("Background_PREVIEW").classList.remove("wpd_none_show");
			}
			else 
			{
				document.getElementById("Background_PREVIEW").classList.add("wpd_none_show");
			}
		}
	}

	function wpd_popup_<?php echo $ident; ?>()
	{
		document.getElementById("Background_PREVIEW").classList.add("wpd_none_show");
		
		const expires_<?php echo $ident; ?> = new Date();
		expires_<?php echo $ident; ?>.setMinutes(expires_<?php echo $ident; ?>.getMinutes() + <?php echo $wpd_insert_basic["popup"][0]; ?>);
		
		document.cookie = `popup_close_<?php echo $ident; ?>=${expires_<?php echo $ident; ?>.getTime()}; path=/`;

		var c_popup_close_<?php echo $ident; ?> = parseInt(wpdgetCookie_<?php echo $ident; ?>("popup_close_<?php echo $ident; ?>"));
	}

	function wpd_display_test()
	{	
		document.querySelectorAll(".wpd_display_tester").forEach((element) => element.classList.remove("wpd_none_show"));
	}
	
	
	const targetDiv_<?php echo $ident; ?> = document.getElementById('popup_<?php echo $ident; ?>');
    

    function checkWidthAndToggleClass_<?php echo $ident; ?>() {
      const width = targetDiv_<?php echo $ident; ?>.getBoundingClientRect().width;
      console.log(width);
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
