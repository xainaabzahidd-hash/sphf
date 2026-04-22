import '../app.js';

$(document).ready(function () {
    $('#loading-overlay').fadeIn('fast');

    let table = $("#role_table").DataTable({
        processing: true,
        serverSide: false,
        lengthChange: false,
        paging: true,
        info: false,
        ordering: true,
        searching: true,
        columns: [
            { width: "100px" },
            null,
            null,
            { width: "350px", orderable: false }
        ],
        language: {
            emptyTable: "Loading",
            zeroRecords: "No Record Found"
        },
        initComplete: function () {
            // Hide loader when table fully rendered
            $('#loading-overlay').fadeOut('slow');
        }
    });

    $('.dt-search').hide();

    $('#search').keyup(function () {
        table.search(this.value).draw();
    });

    $('#pageLengthSelect').change(function () {
        table.page.len($(this).val()).draw();
    });

    const $modal = $('#modal');
    const $roleName = $('#roleName');
    const $roleId = $('#roleId');
    const $modalTitle = $('#modalTitle');
    const $platform_type = $('#platform_type');
    $platform_type.select2({ placeholder: "Select Platform Type", width: '100%' });

    $('#openModal').click(function () {
        $roleId.val('');
        $roleName.val('');
        $modalTitle.text('Add Role');
        $modal.addClass('show');
    });

    $(document).on('click', '.edit-btn', function () {
        let id = $(this).data('id');
        console.log("id", id);

        $.get(`/roles/${id}/edit`, function (data) {
            console.log("data", data);

            $roleId.val(data.id);
            $roleName.val(data.name);
            $platform_type.val(data.platform_type).trigger('change');
            $modalTitle.text('Edit Role');
            $modal.addClass('show');
        });
    });

    $('#saveBtn').click(function () {
        let id = $roleId.val();
        let name = $roleName.val().trim();
        let platformType = $platform_type.val(); // get selected platform type

        if (!name) {
            toastr.error("Role name is required");
            return;
        }
        if (!platformType) {
            toastr.error("Platform type is required");
            return;
        }

        // console.log("platformType",platformType);
        
        let url = id ? `/roles/${id}` : "/roles";
        let method = id ? "PUT" : "POST";

        $.ajax({
            url: url,
            type: method,
            data: {
                name: name,
                platform_type: platformType,
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function (res) {
                toastr.success(res.message);
                $modal.removeClass('show');
                window.location.reload();
                if (id) {
                    // Edit existing row
                    let row = $(`#role_table tr[data-id='${id}']`);
                    row.find('td:eq(1)').text(name);
                } else {
                    let newRow = `<tr data-id="${res.role.id}" data-name="${res.role.name}">
                        <td>${res.role.id}</td>
                        <td>${res.role.name}</td>
                        <td>${res.role.platform_type}</td>
                        <td>
                        <button class="assign-permission-btn px-2 py-1 bg-success text-white rounded-md" data-id="${res.role.id}">Assign Permission</button>
                            <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md" data-id="${res.role.id}">Edit</button>
                            <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md" data-id="${res.role.id}">Delete</button>
                        </td>
                    </tr>`;
                    table.row.add($(newRow)).draw();
                }

                $roleName.val('');
                $roleId.val('');
                $platform_type.val(null).trigger('change'); // reset select2
            },
            error: function (err) {
                toastr.error(err.responseJSON.message || "Something went wrong!");
            }
        });
    });

    $(document).on('click', '.delete-btn', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/roles/${id}`,
                    type: "DELETE",
                    data: { _token: $('meta[name="csrf-token"]').attr("content") },
                    success: function (res) {
                        toastr.success(res.message);
                        let row = $(`#role_table tr[data-id='${id}']`);
                        table.row(row).remove().draw();
                    },
                    error: function (err) {
                        toastr.error(err.responseJSON.message || "Something went wrong!");
                    }
                });
            }
        });
    });


    $('#closeModal, #cancel').click(function () {
        $modal.removeClass('show');
    });






    $('.tab-link').on('click', function (e) {
        e.preventDefault();

        // Remove active class from all tabs
        $('.tab-link').removeClass('active');

        // Add active class to clicked tab
        $(this).addClass('active');

        // Get target step
        const step = $(this).data('step');

        // Hide all steps
        $('.form-step').addClass('hidden');

        // Show selected step
        $('#' + step).removeClass('hidden');
    });

    // Optional: default select first tab
    $('.tab-link[data-step="step1"]').click();

    // Open Assign Permission Modal
    $(document).on('click', '.assign-permission-btn', function () {
        const roleId = $(this).data('id');
        const $assignModal = $('#assign-per-modal');
        let platformType = $(this).data('platform');

        $('#assignRoleId').val(roleId); // ✅ store safely
        // FULL RESET
        $('.tab-web, #tab-app').hide();
        $('.form-step').addClass('hidden');
        $('.tab-link').removeClass('active');

        if (platformType === 'web') {
            // show WEB
            $('.tab-web').show();
            // $('#step1, #step2').removeClass('hidden');
            // hide all first
            $('.form-step').addClass('hidden');

            // show ONLY dashboards by default
            $('#step1').removeClass('hidden');

            // activate correct tab
            $('.tab-link').removeClass('active');
            // auto select dashboard
            $('.tab-link[data-step="step1"]').addClass('active');
        }

        if (platformType === 'app') {
            // show APP only
            $('#tab-app').show();
            $('#step3').removeClass('hidden');

            // auto select app tab
            $('.tab-link[data-step="step3"]').addClass('active');
        }

        // Clear checkboxes
        $('#assign-per-modal input[type="checkbox"]').prop('checked', false);


        // Get permissions from server
        $.ajax({
            url: `/roles/${roleId}/permissions`,
            type: "GET",
            success: function (res) {

                res.permissions.forEach(function (permission) {

                    // Step 1 (screen permissions)
                    $('#step1 input[type="checkbox"]').each(function () {
                        if ($(this).data('name') === permission) {
                            $(this).prop('checked', true);
                        }
                    });

                    // Step 2 (form permissions)
                    $('#step2 input[type="checkbox"]').each(function () {
                        if ($(this).data('name') === permission) {
                            $(this).prop('checked', true);
                        }
                    });

                    $('#step3 input[type="checkbox"]').each(function () {
                        if ($(this).data('name') === permission) {
                            $(this).prop('checked', true);
                        }
                    });


                });

                $assignModal.addClass('show');
            }
        });
    });


    // Close modal
    $('#closePermissionModal, #cancelPermissionModal').click(function (e) {
        e.preventDefault(); // Prevent page refresh
        $('#assign-per-modal').removeClass('show');
    });
    // $(document).on('click', '#closePermissionModal, #cancelPermissionModal', function() {
    //     $('#assign-per-modal').removeClass('show');
    // });



    // Save Permissions
    $('#saveBtn-permission-modal').click(function (e) {
        e.preventDefault();

        const $assignModal = $('#assign-per-modal');
        // const roleId = $assignModal.data('role-id');

        const roleId = $('#assignRoleId').val();

        console.log('roleId:', roleId);
        console.log("roleId", roleId);


        if (!roleId) {
            toastr.error('Please select a role!');
            return;
        }

        let permissions = [];

        $('#step1 input[type="checkbox"]:checked').each(function () {
            permissions.push($(this).data('name'));
        });

        $('#step2 input[type="checkbox"]:checked').each(function () {
            permissions.push($(this).data('name'));
        });

        $('#step3 input[type="checkbox"]:checked').each(function () {
            permissions.push($(this).data('name'));
        });


        $.ajax({
            url: `/roles/assign-permissions`,
            type: 'POST',
            data: {
                role_id: roleId,
                permissions: permissions,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                toastr.success(res.message || 'Permissions assigned successfully!');
                $assignModal.removeClass('show');
            },
            error: function (err) {
                toastr.error(err.responseJSON.message || 'Something went wrong!');
            }
        });
    });

    $(document).on('click', function (event) {
        if ($(event.target).hasClass('model')) {
            $modal.removeClass('show');
            $('#assign-per-modal').removeClass('show');
            $roleName.val('');
            $roleId.val('');
        }
    });



});
