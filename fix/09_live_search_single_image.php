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
			
			'controller'		=> 'Background,Searchfield,Resultfield',

			'search_width'			=> [200,'Searchfield','range','search_width','Searchfield width','style.width',"'px'"],
			'search_font_size'		=> [20,'Searchfield','range','search_font_size','Searchfield font size','style.fontSize',"'px'"],
			'search_border_radius'	=> [5,'Searchfield','range','search_border_radios','Searchfield border radius','style.borderRadius',"'px'"],
			'search_placeholder'	=> ['Type min 3 Letters','Searchfield','text','search_placeholder','Placeholder','placeholder'],
			'search_no_result'		=> ['No products found.','Searchfield','text','search_no_result','No Result Message','innerHTML'],
			'search_font_family'	=> ['Tahoma, sans-serif','Searchfield','select','search_font_family','Searchfield Font family' ,'style.fontFamily','Font_family'],
			'search_color'			=> ['#000000','Searchfield','color','search_color','Searchfield font color','style.color'],
			
			
			'resultfield_font_size'		=> [14,'Resultfield','range','resultfield_font_size','Resultfield Font size','style.fontSize',"'px'"],
			'resultfield_line_height'	=> [14,'Resultfield','range','resultfield_line_height','Resultfield line height','style.lineHeight',"'px'"],
			'resultfield_font_family'	=> ['Tahoma, sans-serif','Resultfield','select','resultfield_font_family','Resultfield Font family' ,'style.fontFamily','Font_family'],
			'resultfield_bg'			=> ['#ffffff','Resultfield','color','resultfield_bg','Resultfield Background color','style.background'],
			'resultfield_color'			=> ['#000000','Resultfield','color','resultfield_color','Resultfield font color','style.color'],
			'resultfield_position'		=> ['-50','Resultfield','range','resultfield_position','Resultfield Position' ,'style.transform',"'%'",'translate'],

			'bg'				=> ['#FFFFFF','Background','color','bg','Background color','style.background'],
			
		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>


<?php
	$ident_var = 'livesearchbigimg130';
	$ident = str_shuffle($ident_var).date('H');
	
	?>

<style>
	
#Searchfield_input_<?php echo $ident; ?> {
	position: absolute;
	top: 10px;
	width: 100%;
}

.wpd_search_result_section {
	width: 95%;
	margin-top: 50px;
}

.wpd_search_result_container {
	padding: 10px;
	box-shadow: 0px 2px 5px #000;
	text-align: left;

}

.wpd_search_item {
	display: flex;
	justify-content: start;
	gap: 30px;
	cursor: pointer;
	margin-top: 5px;
	text-align: left;
}


.wpd_flex_list {
	list-style-type: none;
	display: flex;
	margin-left: 0px;
	margin-bottom: 0px;
	flex-wrap: wrap;
	gap: 8px;
	font-size: 10px;
	line-height: 5px;
	margin-top: 15px;
}

.wpd_flex_list.wpd_search_term_list li {
	margin-left: 0px;
}

.wpd_search_term_list {
	margin-bottom: 10px;
}

.wpd_live_search .wpd_search_img, .wpd_live_search .wpd_search_price, .wpd_live_search .wpd_search_term_list, .wpd_live_search .wpd_search_term_title {
	display: none;
}

.wpd_live_search_single_image .wpd_search_img {
	right: 0px;
	top: 0px;
	position: absolute;
	display: none;
}
	
	
.wpd_live_search_single_image .wpd_search_item.wpd_si_active {
	background: #efefef;
	
}

.wpd_live_search_single_image .wpd_search_item.wpd_si_active > .wpd_search_img {
	display: block;
}

.wpd_live_search_single_image .wpd_search_img {
	width: 190px;
}

.wpd_live_search_single_image .wpd_search_img img {
	width: 150px;
	height: 150px;
	margin: 10px 10px 5px 10px;
}

.wpd_live_search_single_image .wpd_single_img_desc {
	display: block;
}	

.wpd_live_search_single_image .wpd_search_item {
	padding: 3px;
}

.wpd_live_search_single_image .wpd_search_product_container {
	min-height: 300px;
	width: 55%;
	border-right: 0.4px solid #000;
	padding-right: 5px;
	padding-left: 10px;
}

.wpd_live_search_single_image .wpd_single_img_short_desc.wpd_desc.xs {
	font-size: 10px;
	line-height: 12px;
}


.wpd_live_search_single_image .wpd_search_result_section {
	width: 450px;
}

.wpd_live_search_single_image .wpd_search_img_desc_container {
	padding: 7px;
}

.wpd_screen_mobile .wpd_live_search_single_image .wpd_search_result_section {
	width: 300px !important;
}

.wpd_screen_mobile .wpd_live_search_single_image .wpd_search_img {
	display: none !important;
}

.wpd_screen_mobile .wpd_search_product_container {
	border-right: 0px solid #000 !important;
}

.wpd_screen_mobile .wpd_live_search_single_image .wpd_search_product_container {
	width: 100%;
}

.wpd_screen_mobile .wpd_search_result_section {
	transform: translate(-50%) !important;
}


</style>

<script>
	function setupHoverEffect() {
	  const container = document.querySelector('.wpd_search_result_container');
	  if (!container) return;
	
	  container.addEventListener('mouseover', function(event) {
	    const hoveredItem = event.target.closest('.wpd_search_item');
	    if (hoveredItem && container.contains(hoveredItem)) {
	      const allItems = container.querySelectorAll('.wpd_search_item');
	      allItems.forEach(item => item.classList.remove('wpd_si_active'));
	      hoveredItem.classList.add('wpd_si_active');
	    }
	  });
	}
</script>

<div id="search_single_image">
	<div class="wpd_search_preview_container wpd_live_search_single_image wpd_sample_display" id="Background_PREVIEW" onclick="wpd_clear_<?php echo $ident; ?>()"
		style="
			background: <?php echo $wpd_insert_basic["bg"][0]; ?>;
			width: 100%; 
			position: relative;
			display: flex;
			justify-content: center;
				">				
				<div id="Spinnerfield_<?php echo $ident; ?>" class="wpd_spinner op no"></div>
			<input id="Searchfield_PREVIEW" type="text" autocomplete="off" placeholder="<?php echo $wpd_insert_basic["search_placeholder"][0]; ?>" onkeyup="searchProducts_<?php echo $ident; ?>()" class="wpd_search_input wpd_no_drag searchfield_input_<?php echo $ident; ?>"
				style="
					width: <?php echo $wpd_insert_basic["search_width"][0];?>px!important;
					border-radius: <?php echo $wpd_insert_basic["search_border_radius"][0];?>px !important; 
					font-size: <?php echo $wpd_insert_basic["search_font_size"][0];?>px !important; 
					font-family: <?php echo $wpd_insert_basic["search_font_family"][0];?> !important;
					color: <?php echo $wpd_insert_basic["search_color"][0];?> !important;
					margin: 10px 0px;
					line-height: 1.5;
					padding: 0px 5px;
					min-height: inherit;
				">
				
				<div id="wpd_clear_sign_<?php echo $ident; ?>" style="font-size: <?php echo $wpd_insert_basic["search_font_size"][0];?>px !important; margin: 10px;" class="op no"><i class="fa-solid fa-square-xmark"></i></div>
			<div id="Resultfield_PREVIEW" class="wpd_no_drag wpd_search_result_section"
				style="
					background: <?php echo $wpd_insert_basic["resultfield_bg"][0]; ?>;
					font-size: <?php echo $wpd_insert_basic["resultfield_font_size"][0];?>px !important; 
					line-height: <?php echo $wpd_insert_basic["resultfield_line_height"][0];?>px !important;
					font-family: <?php echo $wpd_insert_basic["resultfield_font_family"][0];?> !important;
					color: <?php echo $wpd_insert_basic["resultfield_color"][0];?> !important;
					position: absolute;
					left: 50%;
					right: 50%;
					transform: translate(<?php echo $wpd_insert_basic["resultfield_position"][0];?>%);
					z-index: 99999;
				">
				<div id="Resultfield_<?php echo $ident; ?>" onmouseover="setupHoverEffect()" class="wpd_no_drag ">
	
	
									
				</div>
			</div>			
			
					
	</div>
</div>

<script>
function wpd_clear_<?php echo $ident; ?>()
{
	//document.getElementById('Searchfield_input_<?php echo $ident; ?>').value = '';
	document.querySelector(".searchfield_input_<?php echo $ident; ?>").value = '';  
	document.getElementById('Resultfield_<?php echo $ident; ?>').innerHTML = '';
    document.getElementById("wpd_clear_sign_<?php echo $ident; ?>").classList.add('no');
}	

</script>
<script>
	
function searchProducts_<?php echo $ident; ?>() {  
	let query = document.querySelector(".searchfield_input_<?php echo $ident; ?>").value;  
	
	
    if(query.length >= 2) { 
        document.getElementById("Spinnerfield_<?php echo $ident; ?>").classList.remove('no');
    }

    if (query.length < 2) { 
        document.getElementById("Resultfield_<?php echo $ident; ?>").innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "<?php echo admin_url('admin-ajax.php'); ?>", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("Resultfield_<?php echo $ident; ?>").innerHTML = xhr.responseText;
            document.getElementById("wpd_clear_sign_<?php echo $ident; ?>").classList.remove('no');
        document.getElementById("Spinnerfield_<?php echo $ident; ?>").classList.add('no');
            //No Result
		    var no_result_message =  "<?php echo $wpd_insert_basic["search_no_result"][0]; ?>";
			if (document.getElementsByClassName("wpd_no_result").length > 0) {
			    document.getElementsByClassName("wpd_no_result")[0].innerHTML = no_result_message;
			}			
			//Result CSS
			var result_bg = "<?php echo $wpd_insert_basic["resultfield_bg"][0]; ?>";
        }
    };

    xhr.send("action=search_products&query=" + encodeURIComponent(query));
    
 
}


function selectProduct(url) {
    window.location.href = url;
}


</script>
