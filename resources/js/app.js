import './bootstrap';
// import './charts/gauge-chart.js';
// import './charts/donut-chart.js';
// import './charts/bar-chart.js';
// import './pages/dashboard.js';
// import './pages/gis-dashboard.js';
import Alpine from 'alpinejs';


// Start Alpine.js
window.Alpine = Alpine;
Alpine.start();

// $(window).on('load', function () {
//     $('#loading-overlay').fadeOut('slow');
// });
// Metronic Core JavaScript functionality
document.addEventListener('DOMContentLoaded', function () {
    // Initialize drawer functionality
    initDrawers();

    // Initialize menu functionality
    initMenus();

    // Initialize sticky headers
    initStickyHeaders();

    // Initialize modal functionality
    initModals();
});

// Drawer functionality
function initDrawers() {
    const drawers = document.querySelectorAll('[data-kt-drawer]');

    drawers.forEach(drawer => {
        const toggles = document.querySelectorAll(`[data-kt-drawer-toggle="#${drawer.id}"]`);

        toggles.forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                drawer.classList.toggle('hidden');
                drawer.classList.toggle('block');
            });
        });
    });
}

// Menu functionality
function initMenus() {
    const menus = document.querySelectorAll('[data-kt-menu="true"]');

    menus.forEach(menu => {
        const items = menu.querySelectorAll('[data-kt-menu-item-toggle="dropdown"]');

        items.forEach(item => {
            const trigger = item.querySelector('[data-kt-menu-item-trigger="click"], [data-kt-menu-item-trigger="click|lg:hover"]');
            const dropdown = item.querySelector('.kt-menu-dropdown');

            if (trigger && dropdown) {
                trigger.addEventListener('click', function (e) {
                    e.preventDefault();
                    dropdown.classList.toggle('hidden');
                });
            }
        });
    });
}

// Sticky header functionality
function initStickyHeaders() {
    const stickyElements = document.querySelectorAll('[data-kt-sticky="true"]');

    stickyElements.forEach(element => {
        const stickyClass = element.getAttribute('data-kt-sticky-class') || 'kt-sticky';
        const offset = parseInt(element.getAttribute('data-kt-sticky-offset')) || 0;

        window.addEventListener('scroll', function () {
            if (window.scrollY > offset) {
                element.classList.add(...stickyClass.split(' '));
            } else {
                element.classList.remove(...stickyClass.split(' '));
            }
        });
    });
}

// Modal functionality
function initModals() {
    const modalToggles = document.querySelectorAll('[data-kt-modal-toggle]');

    modalToggles.forEach(toggle => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-kt-modal-toggle');
            const modal = document.querySelector(modalId);

            if (modal) {
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
        });
    });
}

// Close modals when clicking outside
document.addEventListener('click', function (e) {
    const modals = document.querySelectorAll('.kt-modal');

    modals.forEach(modal => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
});

// Export functions for use in other modules
window.MetronicCore = {
    initDrawers,
    initMenus,
    initStickyHeaders,
    initModals
};

// Search functionality
$(document).on('keyup', '.dropdown-search', function () {
    const value = $(this).val().toLowerCase();
    const list = $(this).closest('.kt-menu-dropdown').find('ul li');
    list.filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});

// "Select All" checkbox logic (first item)
$(document).on('change', '.kt-menu-dropdown ul li:first-child input[type="checkbox"]', function () {
    const dropdown = $(this).closest('.kt-menu-dropdown');
    const isChecked = $(this).is(':checked');
    dropdown.find('ul li input[type="checkbox"]').prop('checked', isChecked);
});

// Uncheck "Select All" when others unchecked
$(document).on('change', '.kt-menu-dropdown ul li input[type="checkbox"]:not(:first)', function () {
    const dropdown = $(this).closest('.kt-menu-dropdown');
    const allCheckboxes = dropdown.find('ul li input[type="checkbox"]:not(:first)');
    const selectAll = dropdown.find('ul li:first-child input[type="checkbox"]');

    if (!$(this).is(':checked')) {
        selectAll.prop('checked', false);
    } else {
        const allChecked = allCheckboxes.length === allCheckboxes.filter(':checked').length;
        if (allChecked) selectAll.prop('checked', true);
    }
});
