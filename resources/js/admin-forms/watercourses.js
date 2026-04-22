import '../app.js';

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
let watercourseTable;
let allDivisions = [], allDistricts = [], allTehsils = [];

$(document).ready(function () {
    // ====== DataTable ======

    // const actionButtons = $('#watercouse-action-buttons').html();
    // const table = $('#watercourse_table').DataTable({
    //     paging: true,
    //     ordering: true,
    //     info: false,
    //     lengthChange: false,
    //     pageLength: 5,
    //     language: {
    //         emptyTable: "No Watercourses available",
    //         zeroRecords: "No matching Watercourses found"
    //     }
    // });

    // fetchWatercourses();
    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    // ===== Modal Logic =====
    const $modal = $('#modal');
    const $modalTitle = $('#modalTitle');

    $('#openModal').click(function () {
        $('#wcForm')[0].reset();
        $modalTitle.text('Add Watercourse');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');
        $('#divisionSelect').closest('.form-row').hide();
        $('#districtSelect, #tehsilSelect')
            .closest('.form-row').hide();
        loadZones()
        $.get('/api/division/list', res => allDivisions = res.data || []);
        $.get('/api/district/list', res => allDistricts = res.data || []);
        $.get('/api/tehsil/list', res => allTehsils = res.data || []);

        initWcCategorySelect()
        initIrrigationTypeSelect();
        initFinancialYearSelect();

        $.get('/api/lining/list', function (res) {
            if (res.success) {
                populateDropdown(
                    $('#type_of_lining_id'),
                    res.data,
                    'Select Type of Lining',
                    'lining_type'
                );
                initLiningSelect();
            }
        });

    });

    $('#closeModal, #cancel').click(function () {
        $modal.removeClass('show');
        $('body').removeClass('overflow-hidden');
    });

    $modal.click(function (e) {
        if (e.target === this) {
            $modal.removeClass('show');
            $('body').removeClass('overflow-hidden');
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === "Escape" && $modal.hasClass('show')) {
            $modal.removeClass('show');
            $('body').removeClass('overflow-hidden');
        }
    });

    const irrigationMap = {
        1: "Canal Command Area",
        2: "Non-Canal Command Area"
    };

    // ----------------------------
    // HANDLE TYPE OF IRRIGATION SOURCE
    // ----------------------------
    $('#type_of_irrigation_id').on('change', function () {

        const id = $(this).val();       // 1 or 2
        const type = irrigationMap[id] || "";  // Convert to text

        $('#irrigation_class').val(type);  // Set hidden field

        // UI Logic
        if (type === "Non-Canal Command Area") {
            $('#non_canal_source_container').show();
            $('#source_name_container').hide();
            $('#canal_fields_container').hide();
            $('#source_name').val('');
            initNonCanalSourceSelect();

        }
        else if (type === "Canal Command Area") {
            $('#non_canal_source_container').hide();
            $('#source_name_container').hide();
            $('#canal_fields_container').show();
            $('#non_canal_source_type').val('').trigger('change');
            $('#source_name').val('');
            initCanalTypeSelect();
        }
        else {
            $('#non_canal_source_container').hide();
            $('#source_name_container').hide();
            $('#canal_fields_container').hide();
            $('#non_canal_source_type').val('');
            $('#source_name').val('');
        }
    });

    // ----------------------------
    // SHOW SOURCE NAME AFTER NON-CANAL SOURCE TYPE SELECTED
    // ----------------------------
    $('#non_canal_source_type').on('change', function () {
        if ($(this).val()) {
            $('#source_name_container').show();
        } else {
            $('#source_name_container').hide();
            $('#source_name').val('');
        }
    });
    function resetPaymentFields() {
        $('#amount_1st_bill, #amount_2nd_bill, #amount_3rd_bill, #amount_4th_bill, #amount_final_bill, #date_1st_bill, #date_2nd_bill, #date_3rd_bill, #date_4th_bill, #date_final_bill')
            .val('')
            .closest('.flex.items-center').hide();
    }

    // Hide all bill fields initially
    resetPaymentFields();

    $('#payment_criteria').on('change', function () {
        const selected = $(this).val();
        resetPaymentFields();

        if (selected === 'Only First Milestone Released') {
            // $('#amount_1st_bill, #date_1st_bill').closest('.flex.items-center').show();
            $('#amount_1st_bill, #date_1st_bill, #amount_final_bill').closest('.flex.items-center').show();
        } else if (selected === 'Only First and Final Payment Released') {
            $('#amount_1st_bill, #date_1st_bill, #amount_final_bill, #date_final_bill').closest('.flex.items-center').show();
        } else if (selected === 'All Milestone Payments Released') {
            $('#amount_1st_bill, #date_1st_bill, #amount_2nd_bill, #date_2nd_bill, #amount_3rd_bill, #date_3rd_bill, #amount_4th_bill, #date_4th_bill, #amount_final_bill, #date_final_bill')
                .closest('.flex.items-center').show();
        }
    });

    // ----------------------------
    // FORM SUBMIT
    // ----------------------------
    $('#wcForm').submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        // Make sure irrigation_class is not empty
        const irrigationClass = $('#irrigation_class').val();
        if (!irrigationClass) {
            alert("Please select Type of Irrigation Source");
            return;
        }

        formData.set('irrigation_class', irrigationClass);

        // Add canal fields only if needed
        if (irrigationClass === 'Canal Command Area') {
            formData.set('canal_type', $('#canal_type').val());
            formData.set('canal', $('#canal').val());
            formData.set('distri', $('#distri').val());
            formData.set('branch', $('#branch').val());
            formData.set('minor', $('#minor').val());
        }

        $.ajax({
            url: '/api/watercourses/add',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    Swal.fire('Success', 'Watercourse added successfully', 'success').then(() => {
                        $('#modal').removeClass('show');
                        $('body').removeClass('overflow-hidden');
                        location.reload();
                    });
                } else {
                    alert('Failed: ' + res.message);
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON?.errors) {
                    let errors = xhr.responseJSON.errors;
                    let msg = Object.values(errors).map(e => e.join(', ')).join('\n');
                    alert('Validation errors:\n' + msg);
                } else {
                    alert('Something went wrong!');
                }
            }
        });
    });


    // ===== Tab Navigation =====
    let currentTab = 0;
    const tabs = $('.tab-link');
    const contents = $('.tab-content');

    function showTab(index) {
        currentTab = index;
        tabs.removeClass('active');
        $(tabs[index]).addClass('active');
        contents.addClass('hidden');
        $('#' + $(tabs[index]).data('step')).removeClass('hidden');
        tabs[index].scrollIntoView({ behavior: "smooth", inline: "center" });
        $('#prevBtn').toggle(index > 0);
        $('#nextBtn').toggle(index < tabs.length - 1);
        $('#submitBtn').toggle(index === tabs.length - 1);
    }

    tabs.click(function (e) {
        e.preventDefault();
        const index = tabs.index(this);
        showTab(index);
    });

    $('#nextBtn').click(function () {
        if (currentTab < tabs.length - 1) showTab(currentTab + 1);
    });

    $('#prevBtn').click(function () {
        if (currentTab > 0) showTab(currentTab - 1);
    });

    showTab(0);

    // ===== Helper to populate dropdown =====
    function populateDropdown($el, data, placeholder = "Select", textKey = "name") {
        $el.empty();
        $el.append(`<option value="">${placeholder}</option>`);
        data.forEach(item => {
            $el.append(`<option value="${item.id}">${item[textKey]}</option>`);
        });
    }

    function loadZones(selectedId = null) {
        const $select = $("#zoneSelect");

        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2('destroy');
        }

        $select.empty().append('<option value="">Select Zone</option>');

        // if (!zoneId) return;

        $.get(`/api/zone/list`, function (res) {
            res.data.forEach(item => {
                $select.append(`<option value="${item.id}">${item.zone_name}</option>`);
            });

            $select.select2({
                placeholder: "Select Zone",
                width: "100%",
                dropdownParent: $("#modal")
            });

            if (selectedId) {
                $select.val(selectedId).trigger("change");
            }
        });
    }
    $('#zoneSelect').on('change', function () {
        const zoneId = $(this).val();

        $('#districtSelect, #tehsilSelect')
            .closest('.form-row').hide();

        if (!zoneId) {
            $('#divisionSelect').closest('.form-row').hide();
            return;
        }

        $('#divisionSelect').closest('.form-row').show();

        populateSelect2(
            $('#divisionSelect'),
            allDivisions.filter(d => d.zone_id == zoneId),
            'Select Division',
            'division_name'
        );
    });

    $('#divisionSelect').on('change', function () {
        const divisionId = $(this).val();

        $('#tehsilSelect').closest('.form-row').hide();

        if (!divisionId) {
            $('#districtSelect').closest('.form-row').hide();
            return;
        }

        $('#districtSelect').closest('.form-row').show();

        populateSelect2(
            $('#districtSelect'),
            allDistricts.filter(d => d.division_id == divisionId),
            'Select District',
            'district_name'
        );
    });

    $('#districtSelect').on('change', function () {
        const districtId = $(this).val();

        if (!districtId) {
            $('#tehsilSelect').closest('.form-row').hide();
            return;
        }

        $('#tehsilSelect').closest('.form-row').show();

        populateSelect2(
            $('#tehsilSelect'),
            allTehsils.filter(t => t.district_id == districtId),
            'Select Tehsil',
            'tehsil_name'
        );
    });

});

function initWcCategorySelect() {
    const $select = $("#wc_category");

    // Destroy old Select2 if exists
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 (SEARCH ENABLED)
    $select.select2({
        placeholder: "Select Category",
        width: "100%",
        dropdownParent: $("#modal") // important if inside modal
    });
}

function initLiningSelect(selectedId = null) {
    const $select = $("#type_of_lining_id");

    // Destroy old Select2 if exists
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 (SEARCH ENABLED)
    $select.select2({
        placeholder: "Select Type of Lining",
        width: "100%",
        dropdownParent: $("#modal") // required if inside modal
    });

    // Preselect on edit
    if (selectedId) {
        $select.val(selectedId).trigger("change");
    }
}

function initIrrigationTypeSelect(selectedId = null) {
    const $select = $("#type_of_irrigation_id");

    // Destroy old Select2 if exists
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 with search
    $select.select2({
        placeholder: "Select Irrigation Type",
        width: "100%",
        dropdownParent: $("#modal") // important for modal
    });

    // Preselect on edit
    if (selectedId) {
        $select.val(selectedId).trigger("change");
    }
}

function initNonCanalSourceSelect(selectedValue = null) {
    const $select = $("#non_canal_source_type");

    // Destroy old Select2 if exists
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 (SEARCH ENABLED)
    $select.select2({
        placeholder: "Select Source",
        width: "100%",
        dropdownParent: $("#modal") // required inside modal
    });

    // Preselect on edit
    if (selectedValue) {
        $select.val(selectedValue).trigger("change");
    }
}
function initCanalTypeSelect(selectedValue = null) {
    const $select = $("#canal_type");

    // Destroy old Select2 instance
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 (SEARCH ENABLED)
    $select.select2({
        placeholder: "Select Canal Type",
        width: "100%",
        dropdownParent: $("#modal") // important for modal
    });

    // Preselect on edit
    if (selectedValue) {
        $select.val(selectedValue).trigger("change");
    }
}
function initFinancialYearSelect(selectedValue = null) {
    const $select = $("#financial_year");

    // Destroy old Select2 if exists
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2("destroy");
    }

    // Initialize Select2 with search
    $select.select2({
        placeholder: "Select Financial Year",
        width: "100%",
        dropdownParent: $("#modal")
    });

    // Preselect (edit mode)
    if (selectedValue) {
        $select.val(selectedValue).trigger("change");
    }
}
function populateSelect2($select, data, placeholder, textKey, selectedId = null) {
    if ($select.hasClass("select2-hidden-accessible")) {
        $select.select2('destroy');
    }

    $select.empty().append(`<option value="">${placeholder}</option>`);

    data.forEach(item => {
        $select.append(`<option value="${item.id}">${item[textKey]}</option>`);
    });

    $select.select2({
        placeholder,
        width: "100%",
        dropdownParent: $("#modal")
    });

    if (selectedId) {
        $select.val(selectedId).trigger('change');
    }
}





// ====== Fetch and Render Watercourses =====
// function fetchWatercourses() {
//     $.get('/api/watercourses/list', function (res) {
//         if (res.status) {
//             const watercourses = res.data.waterCourses || [];

//             // Destroy old table if exists
//             if ($.fn.DataTable.isDataTable('#watercourse_table')) {
//                 $('#watercourse_table').DataTable().destroy();
//             }

//             $('#watercourse_table').DataTable({
//                 paging: true,
//                 ordering: true,
//                 info: false,
//                 lengthChange: false,
//                 pageLength: 50,
//                 data: watercourses, // <- use the fetched data
//                 columns: [
//                     { data: 'id' },
//                     { data: 'status' },
//                     { data: 'zone.zone_name', defaultContent: '' },
//                     { data: 'division.division_name', defaultContent: '' },
//                     { data: 'district.district_name', defaultContent: '' },
//                     { data: 'tehsil.tehsil_name', defaultContent: '' },
//                     { data: 'scheme_name' },
//                     { data: 'uc' },
//                     { data: 'village' },
//                     { data: 'wc_category' },
//                     { data: 'lining_type.lining_type', defaultContent: '' },
//                     { data: 'financial_year' },
//                     {
//                         data: 'work_order_cancelled',
//                         render: function (data) {
//                             return data ? 'Yes' : 'No';
//                         }
//                     },
//                     {
//                         data: null,
//                         render: function () {
//                             return `<button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md">Edit</button>
//                                     <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md">Delete</button>`;
//                         }
//                     }
//                 ]
//             });
//         } else {
//             alert('Failed to fetch watercourses: ' + res.message);
//         }
//     });
// }


function initWatercourseTable(showLoader = true) {
    if (watercourseTable) {
        watercourseTable.destroy();
    }

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

    watercourseTable = $('#watercourse_table').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 500,
        lengthChange: false,
        ordering: true,
        info: true,
        language: {
            emptyTable: "Loading",
            zeroRecords: "No Record Found"
        },
        ajax: function (data, callback) {
            const apiPage = Math.floor(data.start / data.length) + 1;

            $.ajax({
                url: '/api/watercourses/list',
                type: 'GET',
                data: {
                    page: apiPage,
                    per_page: data.length
                },
                success: function (res) {
                    if (res.status) {
                        callback({
                            recordsTotal: res.data.total,
                            recordsFiltered: res.data.total,
                            data: res.data.waterCourses
                        });
                    } else {
                        callback({
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                        alert('Failed to fetch watercourses');
                    }
                },
                error: function () {
                    callback({
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: []
                    });
                },
                complete: function () {
                    if (showLoader) {
                        $('#loading-overlay').fadeOut('slow');
                    }
                }
            });
        },
        columns: [
            { data: 'id' },
            { data: 'status' },
            { data: 'zone.zone_name', defaultContent: '' },
            { data: 'division.division_name', defaultContent: '' },
            { data: 'district.district_name', defaultContent: '' },
            { data: 'tehsil.tehsil_name', defaultContent: '' },
            { data: 'scheme_name' },
            { data: 'uc' },
            { data: 'village' },
            { data: 'wc_category' },
            { data: 'lining_type.lining_type', defaultContent: '' },
            { data: 'financial_year' },
            {
                data: 'work_order_cancelled',
                render: data => data ? 'Yes' : 'No'
            },
            {
                data: null,
                orderable: false,
                render: () => `
                 <div class="flex gap-2">
                    <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md">Edit</button>
                    <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md">Delete</button>
                     </div>
                `
            }
        ]
    });

    $('#search').off('keyup').on('keyup', function () {
        watercourseTable.search(this.value).draw();
    });

    $('#watercourse_table')
        .off('click', '.delete-btn')
        .on('click', '.delete-btn', function () {
            const data = watercourseTable.row($(this).closest('tr')).data();

            Swal.fire({
                title: `Are you sure you want to delete?`,
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/watercourses/delete/${data.id}`,
                        type: 'DELETE',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire('Deleted!', res.message, 'success');
                                watercourseTable.ajax.reload(null, false);
                            } else {
                                Swal.fire('Error!', res.message || 'Failed to delete Watercourse', 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error!', 'Something went wrong while deleting Watercourse', 'error');
                        }
                    });
                }
            });
        });

    $('#watercourse_table')
        .off('click', '.edit-btn')
        .on('click', '.edit-btn', function () {
            //  const row = $(this).closest("tr");
            // const zoneId = row.data("zone-id");
            // const divisionId = row.data("division-id");
            // const districtId = row.data("district-id");
            // const tehsilId = row.data("tehsil-id");

            // loadZones(zoneId);
            // loadDivisions(zoneId, divisionId);
            // loadDistricts(divisionId, districtId);
            // loadTehsils(districtId, tehsilId);

            const data = watercourseTable.row($(this).closest('tr')).data();
            openWcEditModal(data);
        });
}

window.openWcEditModal = function (data) {

    $('#wcForm')[0].reset();
    $('#wcForm').data('wstId', data.id);

    $('#modalTitle').text('Edit Watercourse');
    $('#modal').addClass('show');
    $('body').addClass('overflow-hidden');
};

// ===== Initial Load =====
$(document).ready(function () {
    initWatercourseTable(true);
});


// new model add by Noor fatima


// ==============================
// Modal Open / Close
// ==============================
// const $modal = $("#formModal");
// const $backdrop = $("#modalBackdrop");
// const $modalContent = $modal.children("div");

// $("#openModal").on("click", function () {
//     $modal.removeClass("hidden");

//     setTimeout(() => {
//         $backdrop.addClass("opacity-100");
//         $modalContent.removeClass("scale-95 opacity-0")
//                      .addClass("scale-100 opacity-100");
//     }, 10);
// });

// function closeModal() {
//     $backdrop.removeClass("opacity-100");
//     $modalContent.removeClass("scale-100 opacity-100")
//                  .addClass("scale-95 opacity-0");

//     setTimeout(() => {
//         $backdrop.addClass("hidden");
//         $modal.addClass("hidden");
//     }, 300);
// }

// $("#closeModal, #cancelBtn, #modalBackdrop").on("click", closeModal);

// $(document).on("keydown", function (e) {
//     if (e.key === "Escape" && !$modal.hasClass("hidden")) {
//         closeModal();
//     }
// });

// // ==============================
// // Dropdown Setup Function (Reusable)
// // ==============================
// function setupDropdown({ inputId, dropdownId, searchId, optionClass, clearId = null }) {
//     const $input = $("#" + inputId);
//     const $dropdown = $("#" + dropdownId);
//     const $searchInput = $("#" + searchId);
//     const $options = $("." + optionClass);
//     const $clearBtn = clearId ? $("#" + clearId) : null;

//     // toggle dropdown
//     $input.on("click", function () {
//         $dropdown.toggleClass("hidden");
//     });

//     // close on outside click
//     $(window).on("click", function (e) {
//         if (!$dropdown.is(e.target) && !$dropdown.has(e.target).length && !$input.is(e.target)) {
//             $dropdown.addClass("hidden");
//         }
//     });

//     // search filter
//     $searchInput.on("keyup", function () {
//         const filter = $(this).val().toLowerCase();
//         $options.each(function () {
//             const labelText = $(this).next().text().toLowerCase();
//             $(this).parent().toggle(labelText.includes(filter));
//         });
//     });

//     // select options
//     $options.on("change", function () {
//         if ($(this).attr("type") === "checkbox") {
//             const selected = $options.filter(":checked").map(function () {
//                 return $(this).val();
//             }).get();
//             $input.val(selected.length ? selected.join(", ") : "Select options");
//         } else {
//             $input.val($(this).val());
//         }
//     });

//     // clear filter
//     if ($clearBtn) {
//         $clearBtn.on("click", function () {
//             $input.val("");
//             $options.prop("checked", false);
//         });
//     }
// }

// // APPLY DROPDOWNS
// const dropdowns = [
//     { id: "division", option: "divisionOption" },
//     { id: "district", option: "districtOption" },
//     { id: "lining", option: "liningOption" },
//     { id: "financial", option: "financialOption" },
//     { id: "irrigation", option: "irrigationOption" },
//     { id: "wcCategory", option: "wcCategoryOption" },
//     { id: "tehsil", option: "tehsilOption" }
// ];

// dropdowns.forEach(d => {
//     setupDropdown({
//         inputId: `${d.id}Input`,
//         dropdownId: `${d.id}Dropdown`,
//         searchId: `${d.id}Search`,
//         optionClass: d.option,
//         clearId: `${d.id}Clear`
//     });

//     $("." + d.option).on("click", function () {
//         $("#" + d.id + "Input").val($(this).text());
//         $("#" + d.id + "Dropdown").addClass("hidden");
//     });
// });

// // ==============================
// // Tabs + Steps
// // ==============================
// const $steps = $(".form-step");
// const $tabs = $(".tab-link");
// let currentStep = 0;

// function showStep(i) {
//     $steps.addClass("hidden").eq(i).removeClass("hidden");

//     $tabs.removeClass("bg-green-500 text-white")
//         .addClass("bg-neutral-primary-soft text-body");

//     $tabs.eq(i)
//         .addClass("bg-green-500 text-white")
//         .removeClass("bg-neutral-primary-soft text-body");
// }

// $(".next-btn").on("click", function () {
//     if (currentStep < $steps.length - 1) {
//         currentStep++;
//         showStep(currentStep);
//     }
// });

// $(".prev-btn").on("click", function () {
//     if (currentStep > 0) {
//         currentStep--;
//         showStep(currentStep);
//     }
// });

// $tabs.on("click", function (e) {
//     e.preventDefault();
//     currentStep = $(this).index();
//     showStep(currentStep);
// });

// showStep(currentStep);

// // ==============================
// // Mix Dropdown (Checkbox multi-select)
// // ==============================
// $("#mixDropdownBtn").on("click", function (e) {
//     e.stopPropagation();
//     $("#mixDropdownMenu").toggleClass("hidden");
// });

// $(window).on("click", function (e) {
//     if (!$("#mixDropdownMenu").is(e.target) && !$("#mixDropdownMenu").has(e.target).length) {
//         $("#mixDropdownMenu").addClass("hidden");
//     }
// });

// $("#mixSearch").on("keyup", function () {
//     const filter = $(this).val().toLowerCase();
//     $(".mixOption").each(function () {
//         const label = $(this).next().text().toLowerCase();
//         $(this).parent().toggle(label.includes(filter));
//     });
// });

// $(".mixOption").on("change", function () {
//     const selected = $(".mixOption:checked").map(function () {
//         return $(this).val();
//     }).get();

//     $("#mixLiningInput").val(selected.join(", "));
// });

// // ==============================
// // Increase / Decrease Number
// // ==============================
// $("#increaseBtn").on("click", function () {
//     $("#prevLining").val(function (i, v) {
//         return parseInt(v) + 1;
//     });
// });

// $("#decreaseBtn").on("click", function () {
//     $("#prevLining").val(function (i, v) {
//         return parseInt(v) - 1;
//     });
// });

// // ==============================
// // Canal Select Buttons
// // ==============================
// window.selectCanal = function (id) {
//     $("#btn1, #btn2")
//         .removeClass("bg-green-600 text-white")
//         .addClass("border border-gray-300 rounded px-3 py-2 text-left hover:bg-gray-100");

//     $("#" + id)
//         .removeClass()
//         .addClass("w-full bg-green-600 text-white rounded px-3 py-2 text-left");
// };

// // ==============================
// // Date Picker Sync
// // ==============================
// window.openCal = function () {
//     $("#hiddenDate")[0].showPicker();
// };

// window.syncDate = function () {
//     let d = $("#hiddenDate").val();
//     if (d) {
//         let p = d.split("-");
//         $("#dateInput").val(`${p[1]}/${p[2]}/${p[0]}`);
//     }
// };
