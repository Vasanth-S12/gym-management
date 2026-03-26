document.addEventListener('DOMContentLoaded', () => {
  
  // Header scroll effect
  const header = document.querySelector('header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.style.background = 'rgba(13, 15, 18, 0.95)';
      header.style.padding = '10px 0';
    } else {
      header.style.background = 'rgba(13, 15, 18, 0.8)';
      header.style.padding = '0';
    }
  });

  // BMI Calculator Logic
  const bmiForm = document.getElementById('bmi-form');
  if (bmiForm) {
    bmiForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const height = parseFloat(document.getElementById('height').value) / 100; // convert cm to meters
      const weight = parseFloat(document.getElementById('weight').value);
      
      if (height > 0 && weight > 0) {
        const bmi = (weight / (height * height)).toFixed(1);
        const resultDiv = document.getElementById('bmi-result');
        
        resultDiv.style.display = 'block';
        
        // Remove previous classes
        resultDiv.classList.remove('result-success', 'result-warning', 'result-danger');
        
        let category = '';
        if (bmi < 18.5) {
          category = 'Underweight';
          resultDiv.classList.add('result-warning');
        } else if (bmi >= 18.5 && bmi <= 24.9) {
          category = 'Normal Weight';
          resultDiv.classList.add('result-success');
        } else if (bmi >= 25 && bmi <= 29.9) {
          category = 'Overweight';
          resultDiv.classList.add('result-warning');
        } else {
          category = 'Obese';
          resultDiv.classList.add('result-danger');
        }
        
        resultDiv.innerHTML = `Your BMI is <strong>${bmi}</strong> (${category})`;
      }
    });
  }

});
