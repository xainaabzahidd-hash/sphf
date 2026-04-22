import '../app.js';

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
let pllTable;
$(document).ready(function () {
    // ====== DataTable ======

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

    // fetchPLL();

    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    // ===== Modal Logic =====
    const $modal = $('#modal');
    const $modalTitle = $('#modalTitle');

    $('#openModal').click(function () {
        $('#pllForm')[0].reset();
        $modalTitle.text('Add PLL');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');

        checkStep1Completed();
        // Load zones dynamically
        $.get('/api/zone/list', function (res) {
            populateDropdown($('#zoneSelect'), res.data, 'Select Zone', 'zone_name');
            populateDropdown($('#divisionSelect'), [], 'Select Division', 'division_name');
            populateDropdown($('#districtSelect'), [], 'Select District', 'district_name');
            populateDropdown($('#tehsilSelect'), [], 'Select Tehsil', 'tehsil_name');
        });

        $.get('/api/lining/list', function (res) {
            if (res.success) {
                populateDropdown($('#type_of_lining_id'), res.data, 'Select Lining Type', 'lining_type');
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


    // ----------------------------
    // FORM SUBMIT
    // ----------------------------
    $('#pllForm').submit(function (e) {
        e.preventDefault();

        const pllId = $(this).data('pllId'); // Get PLL ID
        const url = pllId ? `/api/pll/update/${pllId}` : '/api/pll/add';
        const method = pllId ? 'PUT' : 'POST';
        let formData = new FormData(this);


        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success == true) {
                    Swal.fire('Success', 'PLL added successfully', 'success')
                        .then(() => {
                            // Actions after alert is closed
                            $('#modal').removeClass('show');
                            $('body').removeClass('overflow-hidden');
                            location.reload();
                        });
                } else {
                    Swal.fire('Error', res.message || 'Error while saving data', 'error');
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

    const requiredFields = [
        '#zoneSelect',
        '#divisionSelect',
        '#districtSelect',
        '#tehsilSelect',
        '#village',
        '#beneficiary_name',
        '#father_name',
        '#cnic_no',
        '#contact_no',
        '#ssc',
        '#make_model',
        '#coordinates',
        '#picture',
        '#financial_year'
    ];

    function checkStep1Completed() {
        let allFilled = requiredFields.every(function (selector) {
            const val = $(selector).val();
            return val !== null && val !== '' && val !== '0';
        });

        if (allFilled) {
            $('#completedWrapper').removeClass('hidden'); // show checkbox
        } else {
            $('#completedWrapper').addClass('hidden');    // hide checkbox
            $('#work_order_cancelled').prop('checked', false); // uncheck if hidden
        }
    }

    requiredFields.forEach(function (selector) {
        $(selector).on('change keyup', checkStep1Completed);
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

        // Prev button
        $('#prevBtn').toggle(index > 0);

        // Step 1 rules
        if (index === 0) {
            $('#nextBtn').toggle($('#work_order_cancelled').is(':checked'));
            $('#submitBtn').hide();
        }
        // Step 2 (last step)
        else {
            $('#nextBtn').hide();
            $('#submitBtn').show();
        }
    }


    // Checkbox change handler
    $('#work_order_cancelled').change(function () {
        if ($('#work_order_cancelled').is(':checked')) {
            $('#nextBtn').show();
        } else {
            $('#nextBtn').hide();
        }
    });


    // tabs.click(function (e) {
    //     e.preventDefault();
    //     const index = tabs.index(this);
    //     showTab(index);
    // });

    tabs.click(function (e) {
        e.preventDefault();
        const index = tabs.index(this);

        // If trying to go to a later step from Step 1
        if (index > 0) {
            const allStep1Filled = requiredFields.every(function (selector) {
                const val = $(selector).val();
                return val !== null && val !== '' && val !== '0';
            });

            const isCompletedChecked = $('#work_order_cancelled').is(':checked');

            if (!allStep1Filled || !isCompletedChecked) {
                Swal.fire('Warning', 'Please complete Identification First', 'warning');
                return; // stop tab navigation
            }
        }

        showTab(index); // safe to navigate
    });


    $('#nextBtn').click(function () {
        if (currentTab < tabs.length - 1) showTab(currentTab + 1);
    });

    $('#prevBtn').click(function () {
        if (currentTab > 0) showTab(currentTab - 1);
    });

    showTab(0);

    // ===== Helper to populate dropdown =====
    // function populateDropdown($el, data, placeholder = "Select", textKey = "name") {
    //     $el.empty();
    //     $el.append(`<option value="">${placeholder}</option>`);
    //     data.forEach(item => {
    //         $el.append(`<option value="${item.id}">${item[textKey]}</option>`);
    //     });
    // }

    function populateDropdown($el, data, placeholder = "Select", textKey = "name", selectedValue = null) {
        $el.empty();
        $el.append(`<option value="">${placeholder}</option>`);
        data.forEach(item => {
            const selected = selectedValue && item.id == selectedValue ? 'selected' : '';
            $el.append(`<option value="${item.id}" ${selected}>${item[textKey]}</option>`);
        });
    }
    // ===== Cascading Dropdowns =====
    let allDivisions = [], allDistricts = [], allTehsil = [];

    $.get('/api/division/list', res => allDivisions = res.data || res);
    $.get('/api/district/list', res => allDistricts = res.data || res);
    $.get('/api/tehsil/list', res => allTehsil = res.data || res);

    $('#zoneSelect').on('change', function () {
        const zoneId = $(this).val();
        populateDropdown($('#divisionSelect'), allDivisions.filter(d => d.zone_id == zoneId), 'Select Division', 'division_name');
        populateDropdown($('#districtSelect'), [], 'Select District', 'district_name');
        populateDropdown($('#tehsilSelect'), [], 'Select Tehsil', 'tehsil_name');
    });

    $('#divisionSelect').on('change', function () {
        const divisionId = $(this).val();
        populateDropdown($('#districtSelect'), allDistricts.filter(d => d.division_id == divisionId), 'Select District', 'district_name');
        populateDropdown($('#tehsilSelect'), [], 'Select Tehsil', 'tehsil_name');
    });

    $('#districtSelect').on('change', function () {
        const districtId = $(this).val();
        populateDropdown($('#tehsilSelect'), allTehsil.filter(t => t.district_id == districtId), 'Select Tehsil', 'tehsil_name');
    });

    window.openEditModal = function (data) {
        console.log("data", data);

        const $modal = $('#modal');
        const $modalTitle = $('#modalTitle');

        // Reset form first
        $('#pllForm')[0].reset();

        $modalTitle.text('Edit PLL');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');

        // Populate form fields
        $('#status').val(data.status);
        $('#village').val(data.village);
        $('#beneficiary_name').val(data.beneficiary_name);
        $('#father_name').val(data.father_name);
        $('#cnic_no').val(data.cnic_no);
        $('#contact_no').val(data.contact_no);
        $('#ssc').val(data.ssc);
        $('#make_model').val(data.make_model);
        $('#coordinates').val(data.coordinates);
        $('#financial_year').val(data.financial_year);
        $('#comment').val(data.comment);

        $('#total_unit_cost').val(data.total_unit_cost);
        $('#govt_share').val(data.govt_share);
        $('#farmer_share').val(data.farmer_share);
        $('#delivery_date').val(data.delivery_date);
        $('#payment_status').val(data.payment_status);

        $('#work_order_cancelled').prop('checked', data.work_order_cancelled);



        // Store PLL ID in form for update
        $('#pllForm').data('pllId', data.id);

        $('#work_order_cancelled').prop('checked', data.work_order_cancelled ? true : false);

        // Populate Zones
        populateDropdown($('#zoneSelect'), [data.zone], 'Select Zone', 'zone_name', data.zone_id);
        populateDropdown($('#divisionSelect'), [data.division], 'Select Division', 'division_name', data.division_id);
        populateDropdown($('#districtSelect'), [data.district], 'Select District', 'district_name', data.district_id);
        populateDropdown($('#tehsilSelect'), [data.tehsil], 'Select Tehsil', 'tehsil_name', data.tehsil_id);


        checkStep1Completed();
        showTab(0); // Show step 1
    }

});




function initPLLTable(showLoader = true) {
    if (pllTable) {
        pllTable.destroy(); // destroy previous instance
    }

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

    pllTable = $('#pll_table').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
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
                url: '/api/pll/list',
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
                            data: res.data.pll
                        });
                    } else {
                        callback({
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                        alert('Failed to fetch PLL');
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
            { data: 'village' },
            { data: 'beneficiary_name' },
            { data: 'ssc' },
            { data: 'make_model' },
            { data: 'coordinates' },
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

    // Search
    $('#search').off('keyup').on('keyup', function () {
        pllTable.search(this.value).draw();
    });

    // Edit button (NO loader triggered)
    $('#pll_table')
        .off('click', '.edit-btn')
        .on('click', '.edit-btn', function () {
            const data = pllTable.row($(this).closest('tr')).data();
            openEditModal(data);
        });

    // delete button
    // Delete button
    $('#pll_table')
        .off('click', '.delete-btn')
        .on('click', '.delete-btn', function () {
            const data = pllTable.row($(this).closest('tr')).data();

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
                        url: `/api/pll/delete/${data.id}`,
                        type: 'DELETE',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire('Deleted!', res.message, 'success');
                                pllTable.ajax.reload(null, false); // reload table without resetting pagination
                            } else {
                                Swal.fire('Error!', res.message || 'Failed to delete PLL', 'error');
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Error!', 'Something went wrong while deleting PLL', 'error');
                        }
                    });
                }
            });
        });

}

// ===== Initial Load =====
$(document).ready(function () {
    initPLLTable(true);
});


// function fetchPLL() {
//     $.get('/api/pll/list', function (res) {
//         if (res.status) {
//             const pllData = res.data.pll || [];

//             // Destroy old table if exists
//             if ($.fn.DataTable.isDataTable('#pll_table')) {
//                 $('#pll_table').DataTable().destroy();
//             }

//             $('#pll_table').DataTable({
//                 paging: true,
//                 ordering: true,
//                 info: false,
//                 lengthChange: false,
//                 pageLength: 50,
//                 data: pllData,
//                 columns: [
//                     { data: 'id' },
//                     { data: 'status' },
//                     { data: 'zone.zone_name', defaultContent: '' },
//                     { data: 'division.division_name', defaultContent: '' },
//                     { data: 'district.district_name', defaultContent: '' },
//                     { data: 'tehsil.tehsil_name', defaultContent: '' },
//                     { data: 'village' },
//                     { data: 'beneficiary_name' },
//                     { data: 'ssc' },
//                     { data: 'make_model' },
//                     { data: 'coordinates' },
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
//             $('#pll_table').off('click', '.edit-btn').on('click', '.edit-btn', function () {
//                 const data = $('#pll_table').DataTable().row($(this).closest('tr')).data();
//                 openEditModal(data);
//             });

//         } else {
//             alert('Failed to fetch PLL: ' + res.message);
//         }
//     });
// }

// function openEditModal(data) {
//     console.log("data", data);

//     const $modal = $('#modal');
//     const $modalTitle = $('#modalTitle');

//     // Reset form first
//     $('#pllForm')[0].reset();

//     $modalTitle.text('Edit PLL');
//     $modal.addClass('show');
//     $('body').addClass('overflow-hidden');

//     // Populate form fields
//     $('#status').val(data.status);
//     $('#village').val(data.village);
//     $('#beneficiary_name').val(data.beneficiary_name);
//     $('#father_name').val(data.father_name);
//     $('#cnic_no').val(data.cnic_no);
//     $('#contact_no').val(data.contact_no);
//     $('#ssc').val(data.ssc);
//     $('#make_model').val(data.make_model);
//     $('#coordinates').val(data.coordinates);
//     $('#financial_year').val(data.financial_year);
//     $('#comment').val(data.comment);
//     $('#work_order_cancelled').prop('checked', data.work_order_cancelled);

//     // Store PLL ID in form for update
//     $('#pllForm').data('pllId', data.id);

//     $('#work_order_cancelled').prop('checked', data.work_order_cancelled ? true : false);

//     // Populate Zones
//     populateDropdown($('#zoneSelect'), [data.zone], 'Select Zone', 'zone_name', data.zone_id);
//     populateDropdown($('#divisionSelect'), [data.division], 'Select Division', 'division_name', data.division_id);
//     populateDropdown($('#districtSelect'), [data.district], 'Select District', 'district_name', data.district_id);
//     populateDropdown($('#tehsilSelect'), [data.tehsil], 'Select Tehsil', 'tehsil_name', data.tehsil_id);


//     checkStep1Completed();
//     showTab(0); // Show step 1
// }



