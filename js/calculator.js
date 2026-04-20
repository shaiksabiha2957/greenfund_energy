// js/calculator.js - savings logic
document.addEventListener('DOMContentLoaded', () => {
    const calcBtn = document.getElementById('calculateBtn');
    if(calcBtn){
        calcBtn.addEventListener('click', () => {
            let bill = parseFloat(document.getElementById('monthlyBill').value) || 0;
            let sunHours = parseFloat(document.getElementById('sunHours').value) || 4;
            let systemKw = parseFloat(document.getElementById('systemKw').value);
            let ratePerKwh = 0.15; // national avg
            let monthlyKwh = bill / ratePerKwh;
            let productionEstimate = systemKw ? systemKw * sunHours * 30 : monthlyKwh * 0.85;
            let offset = Math.min(1, productionEstimate / monthlyKwh);
            let annualSave = (monthlyKwh * offset * ratePerKwh) * 12;
            if(isNaN(annualSave)) annualSave = bill * 12 * 0.7;
            document.getElementById('annualSavings').innerText = '$' + annualSave.toFixed(0);
            document.getElementById('totalSavings').innerText = '$' + (annualSave * 20).toFixed(0);
            let co2 = (monthlyKwh * offset * 12 * 0.00085).toFixed(1);
            document.getElementById('co2Reduction').innerText = co2;
        });
        document.getElementById('calculateBtn').click();
    }
});