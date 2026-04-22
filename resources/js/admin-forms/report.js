import '../app.js';

$.ajaxSetup({
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
});



$(document).ready(function () {

    // ===== Overlay Handling =====

    // ===== Initialize DataTable =====
    let table = $("#report_table").DataTable({
        language: { emptyTable: "No data available" },
        paging: true,
        info: false,
        searching: false,
        lengthChange: false,
        ordering: true,
        order: [],
        columnDefs: [
            { targets: 0, width: "60px" },
            { targets: 5, width: "180px" }
        ]
    });

    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    $('#pageLengthSelect').change(function () {
        table.page.len($(this).val()).draw();
    });

    // ===== Clear Modal Form =====
    function clearForm() {
        $("#reportId").val('');
        $("#reportName").val('');
        $("#reportType").val('').trigger('change');
        $("#reportCategory").val('').trigger('change');
        $("#reportDate").val('');
        $("#reportFile").val('');
    }

    // ===== Open Modal =====
    $("#openModal").click(function () {
        clearForm();
        $("#modalTitle").text("Add Report");
        $("#modal").removeClass("hidden").addClass("show");
    });

    $("#closeModal, #cancel").click(function () {
        $("#modal").removeClass("show").addClass("hidden");
        clearForm();
    });

    // ===== SAVE (Add / Update) =====
    $("#saveBtn").click(function (e) {
        e.preventDefault();

        let id = $("#reportId").val();
        let formData = new FormData();
        

        formData.append('name', $("#reportName").val());
        formData.append('type', $("#reportType").val());
        formData.append('category', $("#reportCategory").val());
        formData.append('date', $("#reportDate").val());

        if ($("#reportFile")[0].files.length) {
            formData.append('file', $("#reportFile")[0].files[0]);
        }

        let url = id ? `/admin/reports/update/${id}` : `/admin/reports/store`;

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                toastr.success(res.message);
                $("#modal").removeClass("show").addClass("hidden");
                clearForm();

                // ===== Build action buttons dynamically =====
                let buttons = '';
                if (window.userPermissions.includes('report edit')) {
                    buttons += `<button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md" data-id="${res.report.id}">Edit</button> `;
                }
                if (window.userPermissions.includes('report delete')) {
                    buttons += `<button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md" data-id="${res.report.id}">Delete</button>`;
                }

                // ===== UPDATE existing row =====
                if (id) {
                    let rowIndex = table.rows().indexes().filter((idx) => {
                        return $(table.row(idx).node()).data('id') == id;
                    })[0];

                    if (rowIndex !== undefined) {
                        table.row(rowIndex).data([
                            rowIndex + 1,
                            res.report.name,
                            res.report.type,
                            res.report.category,
                            res.report.date,
                            buttons
                        ]).draw(false);

                        $(table.row(rowIndex).node()).attr('data-id', res.report.id);
                    }
                }
                // ===== ADD new row =====
                else {
                    let newRow = table.row.add([
                        table.rows().count() + 1,
                        res.report.name,
                        res.report.type,
                        res.report.category,
                        res.report.date,
                        buttons
                    ]).draw(false);

                    $(newRow.node()).attr('data-id', res.report.id);
                }
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON?.message || "Error occurred");
            }
        });
    });

    // ===== EDIT =====
    $(document).on('click', '.edit-btn', function () {
        let id = $(this).data('id');

        $.ajax({
            url: `/admin/reports/edit/${id}`,
            type: "GET",
            success: function (res) {
                let d = res.data;

                $("#reportId").val(d.id);
                $("#reportName").val(d.name);
                $("#reportType").val(d.type).trigger('change');
                $("#reportCategory").val(d.category).trigger('change');

                if (d.date) {
                    $("#reportDate").val(d.date.slice(0, 7));
                } else {
                    $("#reportDate").val('');
                }

                $("#modalTitle").text("Edit Report");
                $("#modal").removeClass("hidden").addClass("show");
            }
        });
    });

    // ===== DELETE =====
    $(document).on('click', '.delete-btn', function () {
        let id = $(this).data("id");

        Swal.fire({
            title: 'Are you sure?',
            text: "This report will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/reports/delete/${id}`,
                    type: "DELETE",
                    success: function (res) {
                        toastr.success(res.message);

                        let rowIndex = table.rows().indexes().filter((idx) => {
                            return $(table.row(idx).node()).data('id') == id;
                        })[0];

                        if (rowIndex !== undefined) {
                            table.row(rowIndex).remove().draw(false);
                        }
                    },
                    error: function () {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', function (e) {
        if ($(e.target).hasClass('model')) {
            $("#modal").removeClass("show").addClass("hidden");
            clearForm();
        }
    });
});
