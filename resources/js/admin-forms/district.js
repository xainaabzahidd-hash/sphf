import '../app.js';

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    }
});

$(document).ready(function () {

    const actionButtons = $('#district-action-buttons').html();

    // ------------------------------
    // DATA TABLE
    // ------------------------------
    let table = $("#division_table").DataTable({
        processing: true,
        serverSide: false,
        lengthChange: false,
        paging: true,
        info: false,
        ordering: true,
        searching: true,
        columns: [
            { width: "80px" },
            null,
            null,
            { width: "150px", orderable: false }
        ],
        language: {
            emptyTable: "Loading",
            zeroRecords: "No Record Found"
        }
    });

    $('.dt-search').hide();

    // ------------------------------
    // SEARCH
    // ------------------------------
    $('#search').keyup(function () {
        table.search(this.value).draw();
    });

    // PAGE LENGTH
    $('#pageLengthSelect').change(function () {
        table.page.len($(this).val()).draw();
    });

    // ------------------------------
    // LOAD DIVISIONS INTO SELECT (SEARCHABLE)
    // ------------------------------
    function loadDivisions(selectedId = null) {
        $.ajax({
            url: "/api/division/list",
            type: "GET",
            success: function (res) {
                const $select = $("#zoneSelect");
                $select.empty();
                $select.append('<option value="">Select Division</option>');

                res.data.forEach(division => {
                    $select.append(`<option value="${division.id}">${division.division_name}</option>`);
                });

                // Destroy previous Select2 if exists
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2('destroy');
                }

                // Initialize Select2
                $select.select2({
                    placeholder: "Select Division",
                    width: '100%',
                    dropdownParent: $("#modal")
                });

                // Preselect for edit
                if (selectedId) {
                    $select.val(selectedId).trigger('change');
                }
            },
            error: function () {
                Swal.fire('Error', 'Failed to load divisions', 'error');
            }
        });
    }

    // ------------------------------
    // LOAD DISTRICTS INTO TABLE
    // ------------------------------
    function loadDistrictList(showLoader = true) {
        if (showLoader) $('#loading-overlay').fadeIn('fast');

        $.ajax({
            url: "/api/district/list",
            type: "GET",
            success: function (res) {
                table.clear();

                res.data.forEach(item => {
                    
                    const $actions = $(`
                        <td class="space-x-2">
                            ${actionButtons}
                        </td>
                    `);
                    $actions.find('.edit-btn').attr('data-id', item.id);
                    $actions.find('.delete-btn').attr('data-id', item.id);

                    table.row.add($(`
                        <tr data-id="${item.id}" data-zone-id="${item.division_id}">
                            <td>${item.id}</td>
                            <td>${item.division?.division_name || 'N/A'}</td>
                            <td>${item?.district_name || 'N/A'}</td>
                        </tr>
                    `).append($actions));
                });

                table.draw();
                if (showLoader) $('#loading-overlay').fadeOut('slow');
            },
            error: function () {
                Swal.fire('Error', 'Failed to load districts', 'error');
            }
        });
    }

    loadDistrictList(true);

    // ------------------------------
    // OPEN MODAL (ADD DISTRICT)
    // ------------------------------
    $("#openModal").click(function () {
        $("#divisionId").val("");
        $("#districtName").val("");
        $("#modalTitle").text("Add District");

        loadDivisions(); // Load divisions with search

        $("#modal").removeClass("hidden").addClass("show");
    });

    // ------------------------------
    // CLOSE MODAL
    // ------------------------------
    function closeModal() {
        $("#modal").removeClass("show").addClass("hidden");
        $("#divisionId").val("");
        $("#districtName").val("");
        const $select = $("#zoneSelect");
        if ($select.hasClass("select2-hidden-accessible")) {
            $select.val("").trigger('change'); // clear Select2
        }
    }

    $("#closeModal, #cancel").click(closeModal);

    $(document).on('click', function(event) {
        if ($(event.target).hasClass('model')) closeModal();
    });

    // ------------------------------
    // SAVE (ADD / UPDATE)
    // ------------------------------
    $("#saveBtn").click(function () {
        const id = $("#divisionId").val();
        const name = $("#divisionName").val().trim();
        const division_id = $("#zoneSelect").val();

        if (!name) {
            Swal.fire('Error', 'Please enter district name', 'error');
            return;
        }

        if (!division_id) {
            Swal.fire('Error', 'Please select division', 'error');
            return;
        }

        const url = id ? `/api/district/update/${id}` : `/api/district/add`;

        $.ajax({
            url: url,
            type: "POST",
            data: { district_name: name, division_id: division_id },
            success: function (res) {
                Swal.fire('Success', res.message, 'success');
                closeModal();
                loadDistrictList(false);
            },
            error: function (xhr) {
                const errorMessage = xhr.responseJSON?.message || 'Error occurred!';
                Swal.fire('Error', errorMessage, 'error');
            }
        });
    });

    // ------------------------------
    // EDIT DISTRICT
    // ------------------------------
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data("id");
        const row = $(this).closest("tr");

        const name = row.find("td:eq(2)").text();
        const divisionId = row.data("zone-id");

        $("#divisionId").val(id);
        $("#divisionName").val(name);
        $("#modalTitle").text("Edit District");

        loadDivisions(divisionId); // Preselect division

        $("#modal").removeClass("hidden").addClass("show");
    });

    // ------------------------------
    // DELETE DISTRICT
    // ------------------------------
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data("id");

        Swal.fire({
            title: 'Are you sure?',
            text: "This district will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/district/delete/${id}`,
                    type: "DELETE",
                    success: function (res) {
                        Swal.fire('Deleted!', res.message, 'success');
                        const row = $(`#division_table tr[data-id='${id}']`);
                        table.row(row).remove().draw();
                    },
                    error: function () {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });

});
