<button onclick="duplicateDiv()">Div duplizieren</button>

<div id="wrapper">
  <div class="container_1">
    <div class="title_1">Titel 1</div>
  </div>
</div>

<script>
let counter = 1;
const maxDivs = 10;

function duplicateDiv() {
  if (counter >= maxDivs) {
    alert("Maximale Anzahl erreicht!");
    return;
  }

  counter++;

  const wrapper = document.getElementById('wrapper');
  const original = document.querySelector('.container_1'); // Nur das erste als Vorlage
  const clone = original.cloneNode(true);

  // Neue Klassen setzen
  clone.className = `container_${counter}`;

  const title = clone.querySelector('[class^="title_"]');
  if (title) {
    title.className = `title_${counter}`;
    title.textContent = `Titel ${counter}`;
  }

  wrapper.appendChild(clone);
}
</script>
