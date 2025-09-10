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
			
			'controller'			=> 'Background,Icon,Button,Title,Subtext,Countdown',
			
			'icon'					=> ['fas fa-house','Icon','select','icon','Icon','InnerHtml'],
			'icon_color'			=> ['#000000','Icon','color','icon_color','Icon color','style.color'],
						
			'bg'					=> ['#efefef','Background','color','bg','Background color','style.background'],

			'button_link'			=> ['https://wp-display.com/wpd_sample/woo-targeted-messages/','Button','url','button_link','Button Link','Landingpage'],
			'button_text'			=> ['Read','Button','text','button_text','Button text','InnerHtml'],
			'button_bg'				=> ['#777777','Button','color','button_bg','Button BG color','style.background'],
			'button_text_color'		=> ['#ffffff','Button','color','button_text_color','Button Text color','style.color'],
			'button_icon'			=> ['fas fa-chevron-right','Button','select','button_icon','Button icon','InnerHtml'],
		
			'title'					=> ['Latest arrival: ','Title','text','title','Title','innerHTML'],
			'title_color'			=> ['#000000','Title','color','title_color','Title font color','style.color'],
			
			'subtext'				=> ['Until the last of the month','Subtext','text','subtext','Subtext','innerHTML'],
			'subtext_color'				=> ['#666666','Subtext','color','subtext_color','Sub-Text font color','style.color'],
			'countdown_end'			=> ['2026-04-27 00:00:00','Countdown','datetime-local','countdown_end','End of countdown'],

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
	$ident_var = 'message172';
	$ident = str_shuffle($ident_var).date('H');
	
	?>




<style>	
		
	.wpd_14_container_<?php echo $ident; ?>
	{
		display: flex;
		justify-content: space-between;
		max-width: 100%;
		padding: 5px;
		gap: 20px;
		align-items: center;
	}
	
	
	.wpd_14_icon {
		flex-basis: 12%;
		text-align: left;
		padding-left: 2%;
		font-size: 24px;
	}	
	
	.wpd_14_desc {
		text-align: left;
		flex-basis: 60%;
		line-height: 1em;
		font-size: 1em;
	}
	
	.wpd_14_sub_desc {
		font-size: 0.8em;
	}
	
	.wpd_14_button {
		margin-right: 2%;
		flex-basis: 30%;
		text-align: right;
	}
		
	.wpd_14_button a {
		padding: 5px 10px;
		text-decoration: none;
		transition: all 0.7s;
	}	
	
	.wpd_14_button a:hover {
		opacity: 0.7;
	}
		
	.wpd_screen_tablet .wpd_14_button span {
		display: none;
	}

	
	@media(max-width: 600px)
	{
		.wpd_14_button span {
			display: none;
		}
	}
			
</style>

<div id="wpd_14_row_<?php echo $ident; ?>" style="position: relative;">
	<div class="wpd_14_container_<?php echo $ident; ?>  wpd_sample_display  " id="Background_PREVIEW" 
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>; 	
			margin: 10px 0;			
				">
					
		<div class="wpd_14_icon" id="Icon_PREVIEW"
			style="
					color: <?php echo $wpd_insert_basic["icon_color"][0];?> !important;
				">
			<i class="<?php echo $wpd_insert_basic["icon"][0]; ?>"></i>
		</div>			
				
		<div class="wpd_14_desc">
			<div id="Title_PREVIEW"
				style="
					color: <?php echo $wpd_insert_basic["title_color"][0];?> !important;
					">
				<?php echo $wpd_insert_basic["title"][0]; ?>
			</div>
			<div id="Subtext_PREVIEW" class="wpd_14_sub_desc"
				style="
					color: <?php echo $wpd_insert_basic["subtext_color"][0];?> !important;
					">
				<?php echo $wpd_insert_basic["subtext"][0]; ?>
			</div>
			
		</div>	
		
			<div class="wpd_14_button wpd_14_sub_desc">
				<?php if (!empty($wpd_insert_basic["button_link"][0]))
					{
					?>
						<a id="Button_PREVIEW" href="<?php echo $wpd_insert_basic["button_link"][0]; ?>" style="
							color: <?php echo $wpd_insert_basic["button_text_color"][0];?> !important;
							background: <?php echo $wpd_insert_basic["button_bg"][0]; ?>; 				
							">
							<i class="<?php echo $wpd_insert_basic["button_icon"][0];?>"></i></small>  <span><?php echo $wpd_insert_basic["button_text"][0]; ?></span>
						
						</a>
					<?php 
					}
					?>	
			</div>
	</div>
</div>

<script>
	
 
document.addEventListener("DOMContentLoaded", function () {
	const targetDiv_<?php echo $ident; ?> = document.getElementById("wpd_14_row_<?php echo $ident; ?>");

	if (!targetDiv_<?php echo $ident; ?>) return;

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

		console.log("<?php echo $ident; ?> width:", width);
	}

	// Events registrieren
	window.addEventListener("resize", checkWidthAndToggleClass_<?php echo $ident; ?>);
	window.addEventListener("load", checkWidthAndToggleClass_<?php echo $ident; ?>);

	// ResizeObserver starten
	const resizeObserver_<?php echo $ident; ?> = new ResizeObserver(() => {
		checkWidthAndToggleClass_<?php echo $ident; ?>();
	});

	resizeObserver_<?php echo $ident; ?>.observe(targetDiv_<?php echo $ident; ?>);
});     
  </script>


