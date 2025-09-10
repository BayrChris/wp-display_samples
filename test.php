<style>
	
.form-step {
  max-height: 0;
  overflow: hidden;
  opacity: 0;
  transform: translateY(-10px);
  transition: all 0.4s ease;
  pointer-events: none;
}

.form-step.active {
  max-height: 300px; /* großzügiger Wert – passt sich Inhalt an */
  opacity: 1;
  transform: translateY(0);
  margin-bottom: 20px;
  pointer-events: auto;
}

	</style>



<form id="stepForm">
  <div class="form-step">
    <label for="name">Your Name</label>
    <input type="text" id="name" name="name" >
  </div>
  <div class="form-step">
    <label for="email">Your Email</label>
    <input type="email" id="email" name="email" >
  </div>
  <div class="form-step">
    <label for="message">Your Message</label>
    <textarea id="message" name="message" ></textarea>
  </div>

  <div class="form-navigation">
    <button type="button" id="prevBtn">← Back</button>
    <button type="button" id="nextBtn">Next →</button>
    <button type="submit" id="submitBtn" style="display:none">Send</button>
  </div>
</form>


<script>
document.addEventListener("DOMContentLoaded", () => {
  const steps = document.querySelectorAll(".form-step");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const submitBtn = document.getElementById("submitBtn");
  const form = document.getElementById("stepForm");

  let currentStep = 0;
  showStep(currentStep);

  function showStep(index) {
    steps.forEach((step, i) => {
      step.classList.toggle("active", i === index);
    });

    prevBtn.style.display = index > 0 ? "inline-block" : "none";
    nextBtn.style.display = index < steps.length - 1 ? "inline-block" : "none";
    submitBtn.style.display = index === steps.length - 1 ? "inline-block" : "none";
  }

  function validateCurrentStep() {
    const currentInputs = steps[currentStep].querySelectorAll("input, textarea");
    for (let input of currentInputs) {
      if (!input.checkValidity()) {
        input.reportValidity();
        return false;
      }
    }
    return true;
  }

  nextBtn.addEventListener("click", () => {
    if (!validateCurrentStep()) return;
    if (currentStep < steps.length - 1) {
      currentStep++;
      showStep(currentStep);
    }
  });

  prevBtn.addEventListener("click", () => {
    if (currentStep > 0) {
      currentStep--;
      showStep(currentStep);
    }
  });

  form.addEventListener("submit", (e) => {
    if (!validateCurrentStep()) {
      e.preventDefault();
    }
  });
});


</script>
