$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
let wstTable;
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

    // fetchWST();
    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    // ===== Modal Logic =====
    const $modal = $('#modal');
    const $modalTitle = $('#modalTitle');

    $('#openModal').click(function () {
        $('#wcForm')[0].reset();
        $modalTitle.text('Add WST');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');

        // Load zones dynamically
        $.get('/api/zone/list', function (res) {
            populateDropdown($('#zoneSelect'), res.data, 'Select Zone', 'zone_name');
            populateDropdown($('#divisionSelect'), [], 'Select Division', 'division_name');
            populateDropdown($('#districtSelect'), [], 'Select District', 'district_name');
            populateDropdown($('#tehsilSelect'), [], 'Select Tehsil', 'tehsil_name');
        });

        $.get('/api/lining/list', function (res) {
            if (res.success) {
                populateDropdown($('#lining_type_id'), res.data, 'Select Lining Type', 'lining_type');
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
        }
        else if (type === "Canal Command Area") {
            $('#non_canal_source_container').hide();
            $('#source_name_container').hide();
            $('#canal_fields_container').show();
            $('#non_canal_source_type').val('').trigger('change');
            $('#source_name').val('');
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
            url: '/api/wst/add',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    Swal.fire('Success', 'WST added successfully', 'success').then(() => {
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
                    Swal.fire('Error', 'Error while saving data', 'error');
                } else {
                    Swal.fire('Error', 'Something went wrong', 'error');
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

    
});


// function fetchWST() {
//     $.get('/api/wst/list', function (res) {
//         if (res.status) {
//             const watercourses = res.data.wst || [];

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
//                     { data: 'wst_name', defaultContent: '' },
//                     { data: 'uc', defaultContent: '' },
//                     { data: 'village', defaultContent: '' },
//                     // { data: 'type_of_structure', defaultContent: '' },
//                     { data: 'lining_type.lining_type', defaultContent: '' },
//                     { data: 'financial_year', defaultContent: '' },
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

function initWSTTable(showLoader = true) {
    if (wstTable) {
        wstTable.destroy();
    }

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

    wstTable = $('#watercourse_table').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 200,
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
                url: '/api/wst/list',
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
                            data: res.data.wst
                        });
                    } else {
                        callback({
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                        alert('Failed to fetch WST');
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
            { data: 'wst_name', defaultContent: '' },
            { data: 'uc', defaultContent: '' },
            { data: 'village', defaultContent: '' },
            { data: 'lining_type.lining_type', defaultContent: '' },
            { data: 'financial_year', defaultContent: '' },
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

    // Search box
    $('#search').off('keyup').on('keyup', function () {
        wstTable.search(this.value).draw();
    });

    $('#watercourse_table')
        .off('click', '.delete-btn')
        .on('click', '.delete-btn', function () {
            const data = wstTable.row($(this).closest('tr')).data();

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
                        url: `/api/wst/delete/${data.id}`,
                        type: 'DELETE',
                        success: function (res) {
                            if (res.success) {
                                Swal.fire('Deleted!', res.message, 'success');
                                wstTable.ajax.reload(null, false); // reload table without resetting pagination
                            } else {
                                Swal.fire('Error!', res.message || 'Failed to delete WST', 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error!', 'Something went wrong while deleting WST', 'error');
                        }
                    });
                }
            });
        });

    $('#watercourse_table')
        .off('click', '.edit-btn')
        .on('click', '.edit-btn', function () {
            const data = wstTable.row($(this).closest('tr')).data();
            openWstEditModal(data);
        });

}

window.openWstEditModal = function (data) {

    $('#wcForm')[0].reset();
    $('#wcForm').data('wstId', data.id);

    $('#modalTitle').text('Edit WST');
    $('#modal').addClass('show');
    $('body').addClass('overflow-hidden');

    // $('#zoneSelect').val(data.zone_id);
    // $('#divisionSelect').val(data.division_id);
    // $('#districtSelect').val(data.district_id);
    // $('#tehsilSelect').val(data.tehsil_id);

    $('#wst_name').val(data.wst_name);
    $('#uc').val(data.uc);
    $('#village').val(data.village);
    $('#type_of_structure').val(data.type_of_structure);
    $('#lining_type_id').val(data.lining_type_id);
    $('#irrigation_type_id').val(data.irrigation_type_id);
    $('#financial_year').val(data.financial_year);
    $('#wst_status').val(data.status);
    $('#wst_comments').val(data.comments);

    // WUA
    $('#president_name').val(data.wua?.president_name);
    $('#cnic').val(data.wua?.cnic);
    $('#contact').val(data.wua?.contact);
};

// ===== Initial Load =====
$(document).ready(function () {
    initWSTTable(true);
});
