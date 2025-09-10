<?php 
	
	$option_a = ['nix alter','doch alter','so nicht alter'];
	
	print_r($option_a);
	
	?>

<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meine einfache Webseite</title>

  <!-- Favicon (optional) -->
  <link rel="icon" href="favicon.ico" type="image/x-icon">
  
      <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.prod.js"></script>


  <!-- CSS (optional) -->
  <style>
    body {
      font-family: sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #f4f4f4;
    }
    header, footer {
      background-color: #333;
      color: white;
      padding: 15px;
    }
    main {
      background: white;
      padding: 20px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Willkommen</h1>
  </header>

  <main>
	  
 <div id="app">
    <h1>{{ alter }}</h1>

    <input v-model="alter" placeholder="Ändere den Text">
  </div>
  
  <div id="button">
  <h1>{{ message }}</h1>
  <button @mouseover="sayThuess" @mouseleave="sayHello">Sag Hallo</button>
</div>

			<ul id="test">
  <li v-for="item in items" :key="item">
    {{ item }}
  </li>
</ul>



  
    <h2>VUE</h2>
   
		<div id="vue_select_app">
			<label for="auswahl">Bitte wählen:</label>
			<select v-model="selected" id="auswahl">
				<option disabled value="">-- Auswahl treffen --</option>
				<option v-for="option in options" :key="option" :value="option">
					{{ option }}
				</option>
			</select>
			
			<div class="ausgabe" style="margin-top:10px;">
				<strong>Ausgewählt:</strong> {{ selected }}
			</div>
			
			

		</div>
		
		<script>
		  const { createApp } = Vue;
		
		  createApp({
		    data() {
		      return {
		        selected: '',
		        options: <?php echo json_encode($option_a);?>	
		      }
		    }
		  }).mount('#vue_select_app');
		  
		  createApp({
  data() {
    return {
      items: ['Apfel', 'Banane', 'Kirsche']
    };
  }
}).mount('#test');
		  


    createApp({
      data() {
        return {
          alter: 'Hallo Welt!'
        };
      }
    }).mount('#app');	
    
    
    
    
    createApp({
  data() {
    return {
      message: 'Noch nichts gesagt...'
    };
  },
  methods: {
    sayHello() {
      this.message = 'Hallo, Vue!';
    },
    
    sayThuess() {
	    this.message = '... und tschuess !';
    }
  }
}).mount('#button');	  
		  
		</script>

   
   <div id="appe">
  <h2>Gästeliste</h2>
  <input v-model="newGuest" placeholder="Name hinzufügen">
  <button @click="addGuest">Hinzufügen</button>

  <ul>
    <li v-for="guest in guests" :key="guest">
      {{ guest }}
    </li>
  </ul>
</div>

<script>
createApp({
  data() {
    return {
     // newGuest: '',
      guests: []
    };
  },
  methods: {
    addGuest() {
      if (this.newGuest.trim() !== '') {
        this.guests.push(this.newGuest.trim());
        this.newGuest = '';
      }
    }
  }
}).mount('#appe');
</script>

   
  </main>

  <footer>
    <p>&copy; 2025 Deine Website</p>

  </footer>

</body>
</html>
