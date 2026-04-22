import '../app.js';

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    }
});

$(document).ready(function () {
    const actionButtons = $('#division-action-buttons').html();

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

    $('#search').keyup(function () {
        table.search(this.value).draw();
    });

    $('#pageLengthSelect').change(function () {
        table.page.len($(this).val()).draw();
    });

    // ------------------------------
    // LOAD ZONES INTO DROPDOWN
    // ------------------------------
    // LOAD ZONES INTO DROPDOWN WITH SEARCH
    function loadZones(selectedZone = "") {
        $.ajax({
            url: "/api/zone/list",
            type: "GET",
            success: function (res) {
                let $select = $("#zoneSelect");

                // Clear old options
                $select.empty();

                // Add placeholder option
                $select.append('<option value="">Select Zone</option>');

                // Add new options
                res.data.forEach(zone => {
                    $select.append(`<option value="${zone.id}">${zone.zone_name}</option>`);
                });

                // Destroy previous Select2 instance if exists
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2('destroy');
                }

                // Initialize Select2
                $select.select2({
                    placeholder: "Select Zone",
                    width: '100%',
                    dropdownParent: $("#modal") // keeps dropdown inside modal
                });

                // Preselect zone for edit
                if (selectedZone) {
                    $select.val(selectedZone).trigger('change');
                }
            },
            error: function () {
                Swal.fire('Error', 'Failed to load zones', 'error');
            }
        });
    }


    // ------------------------------
    // LOAD DIVISION LIST
    // ------------------------------
    function loadDivisionList(showLoader = true) {
        if (showLoader) {
            $('#loading-overlay').fadeIn('fast');
        }
        $.ajax({
            url: "/api/division/list",
            type: "GET",
            success: function (res) {

                table.clear();

                res.data.forEach(function (item) {
                    
                    const $actions = $(`
                        <td class="space-x-2">
                            ${actionButtons}
                        </td>
                    `);
                    $actions.find('.edit-btn').attr('data-id', item.id);
                    $actions.find('.delete-btn').attr('data-id', item.id);
                    table.row.add($(`
                    <tr data-id="${item.id}" data-zone-id="${item.zone_id}">
                        <td>${item.id}</td>
                       <td>${item.zone?.zone_name ?? ''}</td>
                        <td>${item.division_name}</td>
                    </tr>
                `).append($actions));

                });

                table.draw();
                if (showLoader) {
                    $('#loading-overlay').fadeOut('slow');
                }
            }
        });
    }

    loadDivisionList(true);

    // ------------------------------
    // OPEN ADD MODAL
    // ------------------------------
    $("#openModal").click(function () {

        $("#divisionId").val("");
        $("#name").val("");
        $("#modalTitle").text("Add Division");

        loadZones(); // load zones without preselect

        $("#modal").removeClass("hidden").addClass("show");
    });

    // ------------------------------
    // CLOSE MODAL
    // ------------------------------
    $("#closeModal, #cancel").click(function () {
        $("#modal").removeClass("show").addClass("hidden");
        $("#divisionId").val("");
        $("#name").val("");
        $("#zoneSelect").val("");
    });

    // ------------------------------
    // SAVE (ADD + UPDATE)
    // ------------------------------
    $("#saveBtn").click(function () {

        let id = $("#divisionId").val();
        let name = $("#divisionName").val().trim();  // <-- FIXED
        let zone_id = $("#zoneSelect").val();

        if (!name) {
            Swal.fire('Error', 'Please enter division name', 'error');
            return;
        }

        if (!zone_id) {
            Swal.fire('Error', 'Please select zone', 'error');
            return;
        }

        let url = id ? `/api/division/update/${id}` : `/api/division/add`;

        $.ajax({
            url: url,
            type: "POST",
            data: {
                division_name: name,
                zone_id: zone_id
            },
            success: function (res) {

                Swal.fire('Success', res.message, 'success');

                $("#modal").removeClass("show").addClass("hidden");
                $("#divisionId").val("");
                $("#divisionName").val("");   // <-- FIXED
                $("#zoneSelect").val("");

                loadDivisionList(false);
            }
        });
    });


    // ------------------------------
    // EDIT BUTTON
    // ------------------------------
    $(document).on('click', '.edit-btn', function () {

        let id = $(this).data("id");
        let row = $(this).closest("tr");

        let name = row.find("td:eq(2)").text();
        let zoneId = row.data("zone-id");

        $("#divisionId").val(id);
        $("#divisionName").val(name);
        $("#modalTitle").text("Edit Division");

        loadZones(zoneId); // preselect correct zone

        $("#modal").removeClass("hidden").addClass("show");
    });

    // ------------------------------
    // DELETE BUTTON
    // ------------------------------
    $(document).on('click', '.delete-btn', function () {

        let id = $(this).data("id");

        Swal.fire({
            title: 'Are you sure?',
            text: "This division will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: `/api/division/delete/${id}`,
                    type: "DELETE",
                    success: function (res) {

                        Swal.fire('Success', res.message, 'success');

                        let row = $(`#division_table tr[data-id='${id}']`);
                        table.row(row).remove().draw();

                        Swal.fire('Deleted!', 'Division has been deleted.', 'success');
                    },
                    error: function () {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });

            }

        });

    });

    // Click outside closes modal
    $(document).on('click', function (event) {
        if ($(event.target).hasClass('model')) {
            $("#modal").removeClass("show").addClass("hidden");
            $("#divisionId").val("");
            $("#name").val("");
            $("#zoneSelect").val("");
        }
    });

});
