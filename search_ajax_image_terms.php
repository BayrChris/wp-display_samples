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
			
			'controller'		=> 'Background,Title,Logo,Search-field,Result-field',

			'search_width'		=> [300,'Search-field','range','search_width','Searchfield width','style.width',"'px'"],
			'search_font_size'	=> [20,'Search-field','range','search_font_size','Searchfield font size','style.fontSize',"'px'"],
			'search_border_radius'	=> [5,'Search-field','range','search_border_radios','Searchfield border radius','style.borderRadius',"'px'"],
			
			'result_field_max_width' => [300,'Result-field','range','result_field_max_width','Result-field width','style.maxWidth',"'px'"],
			
			'bg'				=> ['#FFFFFF','Background','color','bg','Background color','style.background'],
			
			'title'				=> ['Search Woo Product','Title','text','title','Title','innerHTML'],
			'title_font_size'	=> [16,'Title','range','title_font_size','Title font size','style.fontSize',"'px'"],
			'title_font_family'	=> ['Tahoma, sans-serif','Title','select','title_font_family','Title font family' ,'style.fontFamily','Font_family'],
			'title_color'		=> ['#000000','Title','color','title_color','Title font color','style.color'],
			'title_bg_color'	=> ['#FFFFFF','Title','color','title_bg_color','Title background color','style.background'],
			'title_margin_hor'	=> [0,'Title','range','title_margin_hor','Title horizontal margin','style.marginLeft',"'px'"],
			'title_margin_ver'	=> [10,'Title','range','title_margin_ver','Title vertical margin','style.marginTop',"'px'"],
			'title_padding'		=> [10,'Title','range','title_padding','Title padding','style.padding',"'px'"],
			'title_line_height'	=> [1,'Title','range','title_line_height','Title line height','style.lineHeight'],
			

		);
		
		
		
		$ser_wpd_insert_basic = serialize($wpd_insert_basic);
		
		echo $ser_wpd_insert_basic;
		
		
?>


<?php
	$ident_var = 'abcfgmnxyz';
	$ident = str_shuffle($ident_var).date('H');
	
	?>


<style>
#Result-field_PREVIEW_<?php echo $ident; ?> {
	width: 100%;
	position: absolute;
	top: 79px;
	z-index: 999999;
}

.wpd_search_result_container {
	width: 95%;
	box-shadow: 0px 2px 5px #000;
	padding: 10px;
	margin-top: 20px;
	margin-left: 5px;
	font-size: 80%;
	background: #FFFFFF;
	text-align: left;
}

.wpd_search_item {
	display: flex;
	justify-content: start;
	gap: 30px;
	font-family: initial;
	cursor: pointer;
	margin-bottom: 6px;
	text-align: left;

}

.wpd_search_img img {
  width: 50px;
  height: 50px;
}

.wpd_flex_list {
	list-style-type: none;
	display: flex;
	margin-left: 0px;
	margin-bottom: 0px;
	flex-wrap: wrap;
	gap: 8px;
	font-size: 9px;
}

.wpd_flex_list.wpd_search_term_list li {
	margin-left: 0px;
}

big {
	margin-top: 5px;
}

	
</style>



<div class="wpd_search_preview_container wpd_live_search_terms" id="Background_PREVIEW" 
	style="
		background: <?php echo $wpd_insert_basic["bg"][0]; ?>;
		width: 100%; 
		position: relative;
			">
	
	<div class="" id="wpd_title_preview_container" style="overflow: hidden;">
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
				z-index: 9999 !important;
				text-align: center !important;
				width: 100%;
				">
				
				
				<?php echo $wpd_insert_basic["title"][0]; ?>

		</p>
		<p style="margin-top: -15px; text-align: center; cursor: pointer;" class="wpd_clear" 
			onclick="wpd_clear_<?php echo $ident; ?>()"><small>✖ CLEAR</small></p>	
	</div>
	
	<div class="wpd_search_input" 
		style="
			width: 100%;
			display: flex;
			display: flex;
			flex-flow: column wrap;
			align-items: center;	
			">
	
			<input type="text" class="wpd_search_input" id="Search-field_PREVIEW_<?php echo $ident; ?>" placeholder="Type min 3 Letters..." onkeyup="searchProducts_terms()"
				style="
					width: <?php echo $wpd_insert_basic["search_width"][0];?>px!important;
					font-size: <?php echo $wpd_insert_basic["search_font_size"][0];?>px !important; 
					margin-bottom: 10px;
					border-radius: <?php echo $wpd_insert_basic["search_border_radius"][0];?>px !important; 
				">
			<div id="Result-field_PREVIEW_<?php echo $ident; ?>" 
				style="
					max-width: <?php echo $wpd_insert_basic["result_field_max_width"][0];?>px!important;
						">
				
			</div>	
		
	</div>
	


				
</div>

<script>
function wpd_clear_<?php echo $ident; ?>()
{
	document.getElementById('Search-field_PREVIEW_<?php echo $ident; ?>').value = '';
	document.getElementById('Result-field_PREVIEW_<?php echo $ident; ?>').innerHTML = '';
}	
</script>



<script>
	
	
function searchProducts_terms() {
    let query = document.getElementById("Search-field_PREVIEW_<?php echo $ident; ?>").value;

    if (query.length < 2) { // Suche erst ab 2 Zeichen starten
        document.getElementById("Result-field_PREVIEW_<?php echo $ident; ?>").innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "<?php echo admin_url('admin-ajax.php'); ?>", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById("Result-field_PREVIEW_<?php echo $ident; ?>").innerHTML = xhr.responseText;
        }
    };

    xhr.send("action=search_products&query=" + encodeURIComponent(query));
}

function selectProduct(url) {
    window.location.href = url;
}

</script>

