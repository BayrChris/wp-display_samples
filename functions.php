<?php
//VAR DUMP 
function debug($data)
{	
	echo '<br><br>DEBUG INFORMATIONEN';
	echo "<pre>";
	print_r($data); 
	echo "</pre>";
}

function esc_html($data)
{
	return $data;
}
?>