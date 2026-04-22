import '../app.js';

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
    }
});

$(document).ready(function () {
    const actionButtons = $('#tehsil-action-buttons').html();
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
    function loadZones(selectedId = null) {
        $.ajax({
            url: "/api/district/list",
            type: "GET",
            // success: function (res) {
            //     let options = `<option value="">Select District</option>`;
            //     res.data.forEach(district => {
            //         let selected = district.id == selectedZone ? "selected" : "";
            //         options += `<option value="${district.id}" ${selected}>${district.district_name}</option>`;
            //     });

            //     $("#zoneSelect").html(options);
            // }
             success: function (res) {
                const $select = $("#zoneSelect");
                $select.empty();
                $select.append('<option value="">Select District</option>');

                res.data.forEach(district => {
                    $select.append(`<option value="${district.id}">${district.district_name}</option>`);
                });

                // Destroy previous Select2 if exists
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2('destroy');
                }

                // Initialize Select2
                $select.select2({
                    placeholder: "Select District",
                    width: '100%',
                    dropdownParent: $("#modal")
                });

                // Preselect for edit
                if (selectedId) {
                    $select.val(selectedId).trigger('change');
                }
            },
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
            url: "/api/tehsil/list",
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

                    //     table.row.add($(`
                    //     <tr data-id="${item.id}" data-zone-id="${item.district_id}">
                    //         <td>${item.id}</td>
                    //         <td>${item.tehsil_name}</td>
                    //         <td>${item.created_at ?? ''}</td>
                    //         <td>
                    //             <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md" data-id="${item.id}">Edit</button>
                    //             <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md" data-id="${item.id}">Delete</button>
                    //         </td>
                    //     </tr>
                    // `));

                    table.row.add($(`
                        <tr data-id="${item.id}" data-zone-id="${item.district_id}">
                            <td>${item.id}</td>
                            <td>${item.district.district_name}</td>
                            <td>${item.tehsil_name}</td>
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
        $("#divisionName").val("");
        $("#modalTitle").text("Add Tehsil");

        loadZones(); // load zones without preselect

        $("#modal").removeClass("hidden").addClass("show");
    });

    // ------------------------------
    // CLOSE MODAL
    // ------------------------------
    $("#closeModal, #cancel").click(function () {
        $("#modal").removeClass("show").addClass("hidden");
        $("#divisionId").val("");
        $("#divisionName").val("");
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
            Swal.fire('Error', 'Please enter Tehsil name', 'error');
            return;
        }

        if (!zone_id) {
            Swal.fire('Error', 'Please select District', 'error');
            return;
        }

        let url = id ? `/api/tehsil/update/${id}` : `/api/tehsil/add`;

        $.ajax({
            url: url,
            type: "POST",
            data: {
                tehsil_name: name,
                district_id: zone_id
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
        $("#modalTitle").text("Edit Tehsil");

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
            text: "This Tehsil will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: `/api/tehsil/delete/${id}`,
                    type: "DELETE",
                    success: function (res) {

                        Swal.fire('Success', res.message, 'success');

                        let row = $(`#division_table tr[data-id='${id}']`);
                        table.row(row).remove().draw();

                        Swal.fire('Deleted!', 'Tehsil has been deleted.', 'success');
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
