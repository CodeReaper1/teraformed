<?php
/**
 * Template Name: Calculator Page
 *
 * @package Teraformed
 */
require_once get_template_directory() . '/calculator-functions.php';
get_header();
$services = get_services_data();
?>

<!-- content -->
<div class="mil-content">
    <div id="swupMain" class="mil-main-transition">
        <!-- calculator section -->
        <div class="mil-dark-bg">
            <div class="mil-animation-frame">
                <div class="mil-animation mil-position-4 mil-scale" data-value-1="9" data-value-2="1.4" style="right: 40%;"></div>
            </div>
            <div class="mi-invert-fix mil-up">
                <div class="container">
                    <div class="mil-calculator-frame">
                        <div class="row">
                            <!-- Left column with checkboxes -->
                            <div class="col-lg-8">
                                <h1 class="mil-light">Калкулатор за услуги</h1>
                                <div class="mil-services-form" style="margin-top: 40px;">
                                    <form id="services-form">
                                        <?php foreach ($services as $category => $items): ?>
                                            <div class="mil-service-category">
                                                <h4 class="mil-light"><?= htmlspecialchars($category) ?></h4>
                                                
                                                <?php foreach ($items as $index => $service): ?>
                                                    <div class="mil-checkbox-wrapper">
                                                        <label class="mil-light">
                                                            <div class="service-row">
                                                                <input
                                                                    type="checkbox"
                                                                    class="service-checkbox"
                                                                    data-min="<?= isset($service['price_min']) ? $service['price_min'] : 'null' ?>"
                                                                    data-max="<?= isset($service['price_max']) ? $service['price_max'] : 'null' ?>"
                                                                    data-inquiry="<?= isset($service['inquiry']) ? 'true' : 'false' ?>"
                                                                    data-is-percentage="<?= isset($service['is_percentage']) ? 'true' : 'false' ?>"
                                                                    data-percentage-value="<?= isset($service['percentage_value']) ? $service['percentage_value'] : '0' ?>"
                                                                >
                                                                <div class="service-info">
                                                                    <div class="service-header">
                                                                        <span class="service-name"><?= htmlspecialchars($service['name']) ?></span>
                                                                        <span class="mil-price-tag">
                                                                            <?php if (isset($service['inquiry']) && $service['inquiry']): ?>
                                                                                (по запитване)
                                                                            <?php elseif (isset($service['is_percentage']) && $service['is_percentage']): ?>
                                                                                <?= $service['percentage_value'] ?>% от общата сума
                                                                            <?php elseif ($service['price_min'] === $service['price_max']): ?>
                                                                                <?= $service['price_min'] ?> лв
                                                                            <?php else: ?>
                                                                                <?= $service['price_min'] ?>–<?= $service['price_max'] ?> лв
                                                                            <?php endif; ?>
                                                                        </span>
                                                                    </div>
                                                                    <?php if (!empty($service['description']) || !empty($service['tips'])): ?>
                                                                        <div class="service-tabs">
                                                                            <div class="tab-buttons">
                                                                                <?php if (!empty($service['description'])): ?>
                                                                                    <button type="button" class="tab-button active" data-tab="description">Description</button>
                                                                                <?php endif; ?>
                                                                                <?php if (!empty($service['tips'])): ?>
                                                                                    <button type="button" class="tab-button<?= empty($service['description']) ? ' active' : '' ?>" data-tab="tips">Tips</button>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                            <?php if (!empty($service['description'])): ?>
                                                                                <p class="service-description tab-content active" data-tab="description"><?= htmlspecialchars($service['description']) ?></p>
                                                                            <?php endif; ?>
                                                                            <?php if (!empty($service['tips'])): ?>
                                                                                <p class="service-tips tab-content<?= empty($service['description']) ? ' active' : '' ?>" data-tab="tips"><?= htmlspecialchars($service['tips']) ?></p>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Right column with summary -->
                            <div class="col-lg-4">
                                <div id="summary" class="mil-summary" style="background: rgba(255,255,255,0.05); padding: 30px; border-radius: 15px;">
                                    <h3 class="mil-light" style="margin-bottom: 20px;">Обща стойност:</h3>
                                    <p id="total-price" class="mil-light" style="font-size: 24px; margin-bottom: 10px;">0 лв</p>
                                    
                                    <!-- Search bar -->
                                    <div class="mil-search-bar" style="margin: 20px 0;">
                                        <input type="text" 
                                               id="service-search" 
                                               placeholder="Търсене на услуги..." 
                                               class="mil-light"
                                               style="width: 100%; 
                                                      padding: 10px; 
                                                      background: rgba(255,255,255,0.1); 
                                                      border: 1px solid rgba(255,255,255,0.2); 
                                                      border-radius: 8px; 
                                                      color: #fff;">
                                    </div>
                                    
                                    <!-- Selected services list -->
                                    <div id="selected-services" class="mil-light" style="margin: 20px 0;">
                                        <h4 class="mil-light" style="margin-bottom: 15px;">Избрани услуги:</h4>
                                        <ul id="selected-services-list" style="list-style: none; padding: 0;"></ul>
                                    </div>
                                    
                                    <p id="inquiry-note" class="mil-light" style="display: none; color: #7c838e;">
                                        Избрани са услуги с "по запитване". Свържете се с нас за точна оферта.
                                    </p>
                                    
                                    <!-- Buttons -->
                                    <div class="mil-buttons-frame" style="margin-top: 30px; display: flex; gap: 10px;">
                                        <button id="clear-all" class="mil-button" style="background: rgb(255, 152, 0); color: #000; display: flex; justify-content: center; align-items: center; width: 100%;">
                                            <span style="margin-left: -25px;">Изчисти</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- calculator section end -->
    </div>
</div>

<style>
    .mil-calculator-frame {
        padding: 60px 0;
    }
    
    .mil-checkbox-wrapper input[type="checkbox"] {
        width: 20px;
        height: 20px;
        accent-color: #7c838e;
    }
    
    .mil-service-category:hover {
        background: rgba(255,255,255,0.05) !important;
        transition: all 0.3s ease;
    }
    
    .mil-summary {
        position: sticky;
        top: 20px;
    }
    
    .service-price-remove {
        display: flex;
        align-items: center;
    }
    
    .remove-service {
        font-size: 20px;
        font-weight: bold;
        transition: color 0.3s ease;
    }
    
    .remove-service:hover {
        color: #ff5722 !important;
    }
    
    #selected-services-list li {
        color: #fff;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    @media (max-width: 768px) {
        .mil-checkbox-wrapper label {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .mil-price-tag {
            margin-left: 30px !important;
            margin-top: 5px;
        }
    }

    .mil-checkbox-wrapper {
        margin-bottom: 20px;
    }

    .service-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .service-checkbox {
        margin-top: 4px; /* Подравняване с текста */
    }

    .service-info {
        flex: 1;
    }

    .service-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .service-name {
        font-weight: 500;
    }

    .service-description {
        font-size: 14px;
        color: #7c838e;
        margin-top: 5px;
        margin-bottom: 0;
        line-height: 1.4;
    }

    .mil-price-tag {
        color: rgb(255, 152, 0);
        font-weight: 500;
        white-space: nowrap;
        margin-left: 10px;
    }

    @media (max-width: 768px) {
        .service-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .mil-price-tag {
            margin-left: 0;
            margin-top: 5px;
        }
    }

    .service-tabs {
        margin-top: 10px;
    }

    .tab-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 8px;
    }

    .tab-button {
        background: none;
        border: none;
        color: #7c838e;
        cursor: pointer;
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .tab-button.active {
        background: rgba(255, 152, 0, 0.1);
        color: rgb(255, 152, 0);
    }

    .tab-content {
        display: none;
        font-size: 14px;
        color: #7c838e;
        margin: 5px 0 0;
        line-height: 1.4;
    }

    .tab-content.active {
        display: block;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const totalPriceEl = document.getElementById('total-price');
    const inquiryNote = document.getElementById('inquiry-note');
    const selectedServicesList = document.getElementById('selected-services-list');
    const clearAllBtn = document.getElementById('clear-all');
    const searchInput = document.getElementById('service-search');
    const summary = document.getElementById('summary');

    // Make summary sticky
    function updateStickyPosition() {
        const headerHeight = 100; // Adjust this value based on your header height
        const windowHeight = window.innerHeight;
        const summaryHeight = summary.offsetHeight;
        
        if (summaryHeight < (windowHeight - headerHeight)) {
            summary.style.position = 'sticky';
            summary.style.top = `${headerHeight}px`;
        } else {
            summary.style.position = 'relative';
            summary.style.top = '0';
        }
    }

    // Update sticky position on load and resize
    window.addEventListener('load', updateStickyPosition);
    window.addEventListener('resize', updateStickyPosition);

    // Search functionality
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const categories = document.querySelectorAll('.mil-service-category');

        categories.forEach(category => {
            let hasVisibleServices = false;
            const services = category.querySelectorAll('.mil-checkbox-wrapper');
            
            services.forEach(service => {
                const serviceName = service.querySelector('.service-name').textContent.toLowerCase();
                const categoryName = category.querySelector('h4').textContent.toLowerCase();
                
                if (serviceName.includes(searchTerm) || categoryName.includes(searchTerm)) {
                    service.style.display = '';
                    hasVisibleServices = true;
                } else {
                    service.style.display = 'none';
                }
            });

            // Show/hide the entire category based on whether it has visible services
            category.style.display = hasVisibleServices ? '' : 'none';
        });
    });

    // Add styles for smooth transitions
    const style = document.createElement('style');
    style.textContent = `
        .mil-summary {
            transition: top 0.3s ease;
        }
        .mil-checkbox-wrapper {
            transition: all 0.3s ease;
        }
        #service-search {
            transition: all 0.3s ease;
        }
        #service-search:focus {
            background: rgba(255,255,255,0.15) !important;
            outline: none;
            border-color: rgba(255,255,255,0.3) !important;
        }
    `;
    document.head.appendChild(style);

    function updateSelectedServicesList() {
        selectedServicesList.innerHTML = '';
        
        checkboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                const serviceName = checkbox.closest('label').querySelector('span').textContent;
                const priceTag = checkbox.closest('label').querySelector('.mil-price-tag').textContent;
                const isPercentage = checkbox.dataset.isPercentage === "true";
                
                // Calculate the actual percentage amount if it's a percentage service
                let displayPrice = priceTag;
                if (isPercentage) {
                    const percentage = parseFloat(checkbox.dataset.percentageValue);
                    const baseTotal = calculateBaseTotal(); // We need to add this function
                    const amount = (baseTotal * percentage / 100).toFixed(2);
                    displayPrice = `${percentage}% (${amount} лв)`;
                }
                
                const li = document.createElement('li');
                li.innerHTML = `
                    <span>${serviceName}</span>
                    <div class="service-price-remove">
                        <span style="color: #7c838e;">${displayPrice}</span>
                        <button class="remove-service" style="background: none; border: none; color: #ff9800; cursor: pointer; margin-left: 10px; padding: 0 5px;">×</button>
                    </div>
                `;
                
                li.dataset.serviceIndex = Array.from(checkboxes).indexOf(checkbox);
                
                li.querySelector('.remove-service').addEventListener('click', function() {
                    const index = parseInt(li.dataset.serviceIndex);
                    checkboxes[index].checked = false;
                    calculateTotal();
                });
                
                selectedServicesList.appendChild(li);
            }
        });
    }

    function calculateBaseTotal() {
        let baseTotal = 0;
        checkboxes.forEach((checkbox) => {
            if (checkbox.checked && checkbox.dataset.isPercentage !== "true" && checkbox.dataset.inquiry !== "true") {
                const min = checkbox.dataset.min === "null" ? null : parseFloat(checkbox.dataset.min);
                const max = checkbox.dataset.max === "null" ? null : parseFloat(checkbox.dataset.max);
                
                if (min === max) {
                    baseTotal += min;
                } else {
                    baseTotal += min; // Using minimum for base calculation
                }
            }
        });
        return baseTotal;
    }

    function calculateTotal() {
        let baseMinTotal = 0;
        let baseMaxTotal = 0;
        let percentageServices = [];
        let hasInquiry = false;

        // First pass: calculate base total without percentages
        checkboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                const isPercentage = checkbox.dataset.isPercentage === "true";
                const inquiry = checkbox.dataset.inquiry === "true";

                if (inquiry) {
                    hasInquiry = true;
                } else if (!isPercentage) {
                    const min = checkbox.dataset.min === "null" ? null : parseFloat(checkbox.dataset.min);
                    const max = checkbox.dataset.max === "null" ? null : parseFloat(checkbox.dataset.max);
                    
                    if (min === max) {
                        baseMinTotal += min;
                        baseMaxTotal += min;
                    } else {
                        baseMinTotal += min;
                        baseMaxTotal += (max || min);
                    }
                }
            }
        });

        // Second pass: calculate and add percentage-based services
        let minTotal = baseMinTotal;
        let maxTotal = baseMaxTotal;

        checkboxes.forEach((checkbox) => {
            if (checkbox.checked && checkbox.dataset.isPercentage === "true") {
                const percentage = parseFloat(checkbox.dataset.percentageValue);
                const percentageMin = baseMinTotal * percentage / 100;
                const percentageMax = baseMaxTotal * percentage / 100;
                
                minTotal += percentageMin;
                maxTotal += percentageMax;
            }
        });

        // Update display
        inquiryNote.style.display = hasInquiry ? 'block' : 'none';
        
        if (minTotal === 0 && maxTotal === 0) {
            totalPriceEl.textContent = hasInquiry ? "По запитване" : "0 лв";
        } else if (hasInquiry) {
            totalPriceEl.textContent = `${minTotal.toFixed(2)}${maxTotal > minTotal ? ' – ' + maxTotal.toFixed(2) : ''} лв + услуги по запитване`;
        } else if (minTotal === maxTotal) {
            totalPriceEl.textContent = `${minTotal.toFixed(2)} лв`;
        } else {
            totalPriceEl.textContent = `${minTotal.toFixed(2)} – ${maxTotal.toFixed(2)} лв`;
        }

        updateSelectedServicesList();
    }

    clearAllBtn.addEventListener('click', function(e) {
        e.preventDefault();
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        calculateTotal();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', calculateTotal);
    });

    // Add tab functionality
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent form submission
            const tabType = this.dataset.tab;
            const tabsContainer = this.closest('.service-tabs');
            
            // Update buttons
            tabsContainer.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Update content
            tabsContainer.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            tabsContainer.querySelector(`.tab-content[data-tab="${tabType}"]`).classList.add('active');
        });
    });
});
</script>
<?php get_footer();?>
</html>