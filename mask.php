<?php
	?>
	<!DOCTYPE html>
<html lang="de">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Ausgestanzter Text mit Animation</title>
		<style>
			
			.parent {
				
			}
			
			.text {
				font-size: 400px;
				background-image: url(https://images.unsplash.com/photo-1731569348001-e49c36947289?q=80&w=3000&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D);
				background-clip: text;
				color: transparent;
				position: fixed;
				background-size: cover;
				width: 100%;
				font-family: arial;
				font-weight: 900;
			}
			
			
			.ts {
			    animation: slideIn 1.5s ease-out forwards;
			    transform: translateX(-100%);
			}
			
		    @keyframes slideIn {
		      to {
		        transform: translateX(40%);
		        opacity: 1;
		      }
		    }
			
			
		
		</style>
	</head>
	<body>
		<div class="parent">
			<div class="text">
				<div class="ts">SALE</div>
			</div>
		</div>
	</body

</html>
