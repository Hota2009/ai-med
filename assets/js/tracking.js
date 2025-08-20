/**
 * Health Tracking Page JavaScript
 * Handles form interactions, calculations, and validations
 */

// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get form elements
    const weightInput = document.getElementById('weight');
    const heightInput = document.getElementById('height');
    const bmiInput = document.getElementById('bmi');
    const bmiCategory = document.getElementById('bmiCategory');
    const bpSystolic = document.getElementById('blood_pressure_systolic');
    const bpDiastolic = document.getElementById('blood_pressure_diastolic');
    const bloodSugarFasting = document.getElementById('blood_sugar_fasting');
    const bloodSugarPostprandial = document.getElementById('blood_sugar_postprandial');
    
    // Only proceed if all required elements exist
    if (!weightInput || !heightInput || !bmiInput || !bpSystolic || !bpDiastolic || 
        !bloodSugarFasting || !bloodSugarPostprandial) {
        console.error('Required form elements not found');
        return;
    }
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // BMI Calculation
    
    function calculateBMI() {
        if (weightInput.value && heightInput.value) {
            const weight = parseFloat(weightInput.value);
            const height = parseFloat(heightInput.value) / 100; // Convert cm to m
            if (weight > 0 && height > 0) {
                const bmi = (weight / (height * height)).toFixed(1);
                bmiInput.value = bmi;
                
                // Determine BMI category
                let category = '';
                let categoryClass = '';
                
                if (bmi < 18.5) {
                    category = 'نقص في الوزن';
                    categoryClass = 'text-info';
                } else if (bmi < 25) {
                    category = 'وزن طبيعي';
                    categoryClass = 'text-success';
                } else if (bmi < 30) {
                    category = 'زيادة في الوزن';
                    categoryClass = 'text-warning';
                } else {
                    category = 'سمنة';
                    categoryClass = 'text-danger';
                }
                
                bmiCategory.innerHTML = `<span class="${categoryClass}">${category}</span>`;
            }
        } else {
            bmiInput.value = '';
            bmiCategory.textContent = 'سيتم الحساب تلقائياً';
        }
    }
    
    // Blood Pressure Status
    const bpStatus = document.getElementById('bpStatus');
    
    function updateBPStatus() {
        if (bpSystolic.value && bpDiastolic.value) {
            const systolic = parseInt(bpSystolic.value);
            const diastolic = parseInt(bpDiastolic.value);
            
            let status = '';
            let statusClass = '';
            
            if (systolic < 90 || diastolic < 60) {
                status = 'منخفض';
                statusClass = 'text-primary';
            } else if (systolic < 120 && diastolic < 80) {
                status = 'طبيعي';
                statusClass = 'text-success';
            } else if (systolic < 130 && diastolic < 85) {
                status = 'طبيعي مرتفع';
                statusClass = 'text-info';
            } else if (systolic < 140 || diastolic < 90) {
                status = 'ارتفاع بسيط';
                statusClass = 'text-warning';
            } else {
                status = 'ارتفاع شديد - راجع الطبيب';
                statusClass = 'text-danger';
            }
            
            bpStatus.innerHTML = `<i class="fas fa-info-circle"></i> <span class="${statusClass}">${status}</span>`;
        } else {
            bpStatus.innerHTML = '';
        }
    }
    
    // Blood Sugar Status
    const diabetesCheckbox = document.getElementById('diabetes');
    
    function updateBloodSugarStatus() {
        // Implementation for blood sugar status updates
    }
    
    // Mood Selection - Enhanced with better debugging
    function initMoodSelection() {
        console.log('Initializing mood selection...');
        const moodOptionElements = document.querySelectorAll('.mood-option');
        
        if (moodOptionElements.length === 0) {
            console.error('No mood options found on the page');
            return;
        }
        
        console.log('Found', moodOptionElements.length, 'mood options');
        
        moodOptionElements.forEach((option, index) => {
            console.log(`Setting up mood option ${index + 1}:`, option);
            
            // Ensure pointer cursor
            option.style.cursor = 'pointer';
            
            // Add click event
            option.addEventListener('click', function() {
                console.log('Mood option clicked:', this);
                
                // Remove active class from all options
                moodOptionElements.forEach(opt => {
                    opt.classList.remove('active');
                    opt.style.border = '2px solid transparent';
                });
                
                // Add active class to clicked option
                this.classList.add('active');
                this.style.border = '2px solid #0d6efd';
                
                // Find and check the radio input
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    console.log('Radio input found and checked:', radio.value);
                    // Trigger change event to ensure form detects the change
                    const event = new Event('change');
                    radio.dispatchEvent(event);
                } else {
                    console.error('No radio input found in mood option');
                }
            });
            
            // Initialize active state for pre-selected mood
            const radio = option.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                option.classList.add('active');
                option.style.border = '2px solid #0d6efd';
                console.log('Pre-selected mood found:', radio.value);
            }
        });
    }
    
    // Initialize mood selection when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMoodSelection);
    } else {
        initMoodSelection();
    }
    
    // Sleep hours validation
    const sleepHoursInput = document.getElementById('sleep_hours');
    if (sleepHoursInput) {
        sleepHoursInput.addEventListener('change', function() {
            const value = parseFloat(this.value);
            if (value < 0) {
                this.value = 0;
            } else if (value > 24) {
                this.value = 24;
            }
        });
    }

    // Event Listeners
    weightInput.addEventListener('input', calculateBMI);
    heightInput.addEventListener('input', calculateBMI);
    
    bpSystolic.addEventListener('input', updateBPStatus);
    bpDiastolic.addEventListener('input', updateBPStatus);
    
    bloodSugarFasting.addEventListener('input', updateBloodSugarStatus);
    bloodSugarPostprandial.addEventListener('input', updateBloodSugarStatus);
    
    // Mood Selection - Visual feedback for pre-selected mood
    document.addEventListener('DOMContentLoaded', function() {
        // Update visual for initially selected mood
        const selectedMood = document.querySelector('.mood-option input[type="radio"]:checked');
        if (selectedMood) {
            selectedMood.closest('.mood-option').classList.add('active');
        }
    });
    
    // Remove any remaining duplicate code
    document.addEventListener('change', function(e) {
        if (e.target.name === 'mood') {
            // Update the visual indicator for selected mood
            document.querySelectorAll('.mood-option').forEach(el => {
                el.style.borderColor = 'transparent';
            });
            if (this.checked) {
                const moodColor = getComputedStyle(document.documentElement)
                    .getPropertyValue('--mood-' + this.value);
                this.nextElementSibling.querySelector('.mood-option').style.borderColor = moodColor;
            }
        });
    });
    
    // Symptoms Management
    const symptomsInput = document.getElementById('symptomsInput');
    const symptomsList = document.getElementById('symptomsList');
    const symptomsHidden = document.getElementById('symptoms');
    const selectedSymptoms = new Set(JSON.parse(symptomsHidden.value || '[]'));
    
    // Update symptoms hidden field
    function updateSymptomsHidden() {
        symptomsHidden.value = JSON.stringify(Array.from(selectedSymptoms));
    }
    
    // Add symptom
    function addSymptom(symptomKey, symptomName) {
        if (!selectedSymptoms.has(symptomKey)) {
            selectedSymptoms.add(symptomKey);
            updateSymptomsHidden();
            renderSelectedSymptoms();
        }
        symptomsInput.value = '';
        symptomsList.classList.add('d-none');
    }
    
    // Remove symptom
    function removeSymptom(symptomKey) {
        selectedSymptoms.delete(symptomKey);
        updateSymptomsHidden();
        renderSelectedSymptoms();
    }
    
    // Render selected symptoms
    function renderSelectedSymptoms() {
        const container = document.querySelector('.selected-symptoms');
        if (selectedSymptoms.size > 0) {
            let html = `
                <div class="alert alert-light border" id="selectedSymptomsContainer">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">
                            <i class="fas fa-check-circle text-success me-1"></i> 
                            تم اختيار ${selectedSymptoms.size} أعراض
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-clear-symptoms">
                            <i class="fas fa-trash-alt me-1"></i> مسح الكل
                        </button>
                    </div>
                    <div class="d-flex flex-wrap gap-2">`;
            
            selectedSymptoms.forEach(key => {
                const symptomName = document.querySelector(`[data-symptom-key="${key}"]`)?.dataset.symptomName || key;
                html += `
                    <span class="badge bg-primary bg-opacity-10 text-primary d-flex align-items-center">
                        ${symptomName}
                        <button type="button" class="btn-close btn-close-primary btn-sm ms-1" 
                                data-symptom="${key}" aria-label="إزالة"></button>
                    </span>`;
            });
            
            html += `
                    </div>
                </div>`;
            
            container.innerHTML = html;
            
            // Add event listeners to remove buttons
            container.querySelectorAll('[data-symptom]').forEach(btn => {
                btn.addEventListener('click', function() {
                    removeSymptom(this.dataset.symptom);
                });
            });
            
            // Add event listener to clear all button
            const clearBtn = container.querySelector('.btn-clear-symptoms');
            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    if (confirm('هل أنت متأكد من حذف جميع الأعراض؟')) {
                        selectedSymptoms.clear();
                        updateSymptomsHidden();
                        renderSelectedSymptoms();
                    }
                });
            }
        } else {
            container.innerHTML = '';
        }
    }
    
    // Search symptoms
    symptomsInput.addEventListener('input', function() {
        const searchTerm = this.value.trim().toLowerCase();
        
        if (searchTerm.length > 1) {
            // Filter symptoms that match the search term
            const allSymptoms = {
                'fever': 'ارتفاع درجة الحرارة',
                'cough': 'سعال',
                'fatigue': 'إرهاق وضعف عام',
                'headache': 'صداع',
                'dizziness': 'دوار ودوخة',
                'nausea': 'غثيان',
                'vomiting': 'قيء',
                'diarrhea': 'إسهال',
                'constipation': 'إمساك',
                'heartburn': 'حموضة',
                'heat_exhaustion': 'إجهاد حراري',
                'dehydration': 'جفاف',
                'allergies': 'حساسية',
                'runny_nose': 'سيلان الأنف',
                'sore_throat': 'احتقان الحلق',
                'body_ache': 'آلام في الجسم',
                'chest_pain': 'ألم في الصدر',
                'shortness_of_breath': 'ضيق في التنفس',
                'palpitations': 'خفقان القلب',
                'joint_pain': 'آلام المفاصل',
                'back_pain': 'آلام الظهر',
                'abdominal_pain': 'آلام البطن',
                'indigestion': 'عسر الهضم',
                'loss_of_appetite': 'فقدان الشهية',
                'excessive_thirst': 'عطش شديد',
                'frequent_urination': 'كثرة التبول',
                'blurred_vision': 'زغللة في العين',
                'numbness': 'تنميل في الأطراف',
                'swelling': 'تورم',
                'rash': 'طفح جلدي',
                'insomnia': 'أرق',
                'anxiety': 'قلق وتوتر'
            };
            
            const matchingSymptoms = Object.entries(allSymptoms)
                .filter(([key, name]) => 
                    name.toLowerCase().includes(searchTerm) || 
                    key.toLowerCase().includes(searchTerm)
                )
                .slice(0, 8); // Limit to 8 results
            
            // Display matching symptoms
            if (matchingSymptoms.length > 0) {
                let html = '';
                matchingSymptoms.forEach(([key, name]) => {
                    html += `
                        <button type="button" class="list-group-item list-group-item-action text-end"
                                onclick="window.addSymptom('${key}', '${name}')">
                            ${name}
                        </button>`;
                });
                symptomsList.innerHTML = html;
                symptomsList.classList.remove('d-none');
            } else {
                symptomsList.classList.add('d-none');
            }
        } else {
            symptomsList.classList.add('d-none');
        }
    });
    
    // Add symptom button
    document.getElementById('addSymptomBtn').addEventListener('click', function() {
        const searchTerm = symptomsInput.value.trim();
        if (searchTerm && !selectedSymptoms.has(searchTerm)) {
            // Add as a custom symptom if not in the predefined list
            selectedSymptoms.add(searchTerm);
            updateSymptomsHidden();
            renderSelectedSymptoms();
            symptomsInput.value = '';
            symptomsList.classList.add('d-none');
        }
    });
    
    // Add common symptoms
    document.querySelectorAll('.common-symptom').forEach(btn => {
        btn.addEventListener('click', function() {
            const key = this.dataset.symptomKey;
            const name = this.dataset.symptomName;
            addSymptom(key, name);
        });
    });
    
    // Initial render
    renderSelectedSymptoms();
    
    // Form validation
    const form = document.getElementById('trackingForm');
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    }
    
    // Initialize any existing data
    calculateBMI();
    updateBPStatus();
    updateBloodSugarStatus();
});
