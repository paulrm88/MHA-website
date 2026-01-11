/**
 * Housing Allowance Calculator JavaScript
 */

function calculateHousingAllowance() {
    // Get input values
    const rent = parseFloat(document.getElementById('calc-rent').value) || 0;
    const utilities = parseFloat(document.getElementById('calc-utilities').value) || 0;
    const insurance = parseFloat(document.getElementById('calc-insurance').value) || 0;
    const taxes = parseFloat(document.getElementById('calc-taxes').value) || 0;
    const maintenance = parseFloat(document.getElementById('calc-maintenance').value) || 0;
    const furnishings = parseFloat(document.getElementById('calc-furnishings').value) || 0;

    // Validate that at least one field has a value
    if (rent === 0 && utilities === 0 && insurance === 0 && taxes === 0 && maintenance === 0 && furnishings === 0) {
        alert('Please enter at least one expense to calculate your housing allowance.');
        return;
    }

    // Calculate annual amounts
    const annualRent = rent * 12;
    const annualUtilities = utilities * 12;
    const annualInsurance = insurance; // Already annual
    const annualTaxes = taxes; // Already annual
    const annualMaintenance = maintenance * 12;
    const annualFurnishings = furnishings; // Already annual

    // Calculate total annual housing allowance
    const totalAnnual = annualRent + annualUtilities + annualInsurance + annualTaxes + annualMaintenance + annualFurnishings;

    // Display result
    const resultElement = document.getElementById('calculator-result');
    const resultValue = document.getElementById('result-value');

    if (resultElement && resultValue) {
        resultValue.textContent = totalAnnual.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        resultElement.classList.remove('hidden');

        // Smooth scroll to result
        resultElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

// Add event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const calculatorForm = document.getElementById('mha-calculator');

    if (calculatorForm) {
        // Allow Enter key to trigger calculation
        const inputs = calculatorForm.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    calculateHousingAllowance();
                }
            });

            // Format currency on blur
            input.addEventListener('blur', function() {
                if (this.value) {
                    const value = parseFloat(this.value);
                    if (!isNaN(value)) {
                        this.value = value.toFixed(2);
                    }
                }
            });
        });

        // Add thousand separator as user types
        inputs.forEach(input => {
            input.addEventListener('input', function(e) {
                let value = this.value.replace(/,/g, '');
                if (!isNaN(value) && value !== '') {
                    // Don't format while typing decimals
                    if (!value.includes('.') || value.split('.')[1].length <= 2) {
                        const parts = value.split('.');
                        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                        // Temporarily store without formatting for calculation
                        this.setAttribute('data-value', value);
                    }
                }
            });
        });
    }

    // Print/Save functionality
    const printButton = document.getElementById('print-results');
    if (printButton) {
        printButton.addEventListener('click', function() {
            window.print();
        });
    }

    // Reset calculator
    const resetButton = document.getElementById('reset-calculator');
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            const calculatorForm = document.getElementById('mha-calculator');
            if (calculatorForm) {
                calculatorForm.reset();
                const resultElement = document.getElementById('calculator-result');
                if (resultElement) {
                    resultElement.classList.add('hidden');
                }
            }
        });
    }
});

// Expense breakdown display (optional enhancement)
function showExpenseBreakdown() {
    const rent = parseFloat(document.getElementById('calc-rent').value) || 0;
    const utilities = parseFloat(document.getElementById('calc-utilities').value) || 0;
    const insurance = parseFloat(document.getElementById('calc-insurance').value) || 0;
    const taxes = parseFloat(document.getElementById('calc-taxes').value) || 0;
    const maintenance = parseFloat(document.getElementById('calc-maintenance').value) || 0;
    const furnishings = parseFloat(document.getElementById('calc-furnishings').value) || 0;

    const breakdown = {
        'Rent/Mortgage': rent * 12,
        'Utilities': utilities * 12,
        'Insurance': insurance,
        'Property Taxes': taxes,
        'Maintenance': maintenance * 12,
        'Furnishings': furnishings
    };

    console.log('Housing Expense Breakdown:', breakdown);
    return breakdown;
}

// Export to PDF (would require additional library like jsPDF)
function exportToPDF() {
    // Placeholder for PDF export functionality
    // Would require integrating a library like jsPDF
    console.log('PDF export would be implemented here');
    alert('PDF export feature coming soon!');
}

// Email results
function emailResults() {
    const resultValue = document.getElementById('result-value').textContent;
    const subject = encodeURIComponent('My Housing Allowance Calculation');
    const body = encodeURIComponent(`My estimated annual housing allowance is $${resultValue}\n\nCalculated using MHA Tracker at ${window.location.href}`);

    window.location.href = `mailto:?subject=${subject}&body=${body}`;
}
