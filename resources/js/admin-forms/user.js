import '../app.js';

$(document).ready(function () {

    $('#loading-overlay').fadeIn('fast');
    // === DataTable ===
    const table = $('#user_table').DataTable({
        paging: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 10,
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

    // Custom search
    $('#search').keyup(function () {
        table.search(this.value).draw();
    });

    // Dynamic page length
    $('#pageLengthSelect').change(function () {
        table.page.len($(this).val()).draw();
    });

    // ====== Modal Elements ======
    const $modal = $('#modal');
    const $modalTitle = $('#modalTitle');
    const $userId = $('#userId');
    const $dept = $('#dept');
    const $roleOptions = $('#roleOptions');
    const $username = $('#username');
    const $email = $('#email');
    const $password = $('#password');
    const $zoneSelect = $('#zoneSelect');
    const $divisionSelect = $('#divisionSelect');
    const $districtSelect = $('#districtSelect');

    const $activeInactive = $('#activeInactive');
    const $platform_type = $('#platform_type');


    // ====== Initialize Select2 for all dropdowns ======
    $dept.select2({ placeholder: "Select Department", width: '100%' });
    $zoneSelect.select2({ placeholder: "Select Zone", width: '100%' });
    $divisionSelect.select2({ placeholder: "Select Division", width: '100%' });
    $districtSelect.select2({ placeholder: "Select District(s)", width: '100%' });
    $roleOptions.select2({ placeholder: "Select Role", width: '100%' });
    $activeInactive.select2({ placeholder: "Select Status", width: '100%' });
    $platform_type.select2({ placeholder: "Select Platform Type", width: '100%' });

    // ====== Open Add Modal ======
    $('#openModal').click(function () {
        $modalTitle.text("Add User");
        resetModalFields();
        $modal.addClass('show');
    });
    const allRoles = [];
    $('#roleOptions option[data-platform]').each(function () {
        allRoles.push({
            id: $(this).val(),
            name: $(this).text(),
            platform: $(this).data('platform')
        });
    });

    $('#platform_type').on('change', function () {
        const selectedPlatform = $(this).val();

        const defaultOption = $('#roleOptions option[value=""]').clone();
        $('#roleOptions').empty().append(defaultOption);

        allRoles.forEach(role => {
            if (role.platform === selectedPlatform) {
                $('#roleOptions').append(
                    `<option value="${role.id}" data-platform="${role.platform}">${role.name}</option>`
                );
            }
        });

        $('#roleOptions').val('');
    });
    // ====== Edit User ======
    $(document).on('click', '.edit-btn', function () {
        let id = $(this).data('id');

        $.get(`/users/${id}/edit`, function (user) {

            console.log("user", user);

            $modalTitle.text("Edit User");

            $userId.val(user.id);
            // $roleOptions.val(user.role_id).trigger('change');
            $username.val(user.name);
            $email.val(user.email);
            $password.val('');
            $activeInactive.val(user.active ? "1" : "0").trigger('change');

            // $platform_type.val(user.platform_type.trim()).trigger('change');
            $platform_type.val(user.platform_type.trim()).trigger('change'); // show correct roles
            $roleOptions.val(user.role_id).trigger('change');




            // ===== Zone =====
            if (!user.zone_id || user.zone_id === -1) {
                $zoneSelect.val("-1").trigger('change');

                // Load all divisions
                $.get(`/api/division/list`, function (divisions) {
                    $divisionSelect.empty().append('<option value="-1">All</option>');
                    divisions.data.forEach(d => {
                        $divisionSelect.append(
                            `<option value="${d.id}">${d.division_name}</option>`
                        );
                    });

                    // Set division and then districts
                    setDivisionAndDistricts(user);
                });

            } else {
                $zoneSelect.val(user.zone_id).trigger('change');

                // Load divisions for the zone
                $.get(`/get-division/${user.zone_id}`, function (divisions) {
                    $divisionSelect.empty().append('<option value="-1">All</option>');
                    divisions.forEach(d => {
                        $divisionSelect.append(
                            `<option value="${d.id}">${d.division_name}</option>`
                        );
                    });

                    // Set division and then districts
                    setDivisionAndDistricts(user);
                });
            }

            $modal.addClass('show');
        });
    });

    // Helper function to set division and then districts
    function setDivisionAndDistricts(user) {
        // Set division
        if (!user.division_id || user.division_id === -1) {
            $divisionSelect.val("-1").trigger('change');
        } else {
            $divisionSelect.val(user.division_id).trigger('change');
        }

        // ===== Districts =====
        if (!user.districts || user.districts.length === 0 || user.districts.includes(-1)) {
            $districtSelect.empty().append('<option value="-1">All</option>').val(['-1']).trigger('change');
        } else {
            $.get(`/get-districts/${user.division_id}`, function (districts) {
                $districtSelect.empty().append('<option value="-1">All</option>');
                districts.forEach(d => {
                    $districtSelect.append(
                        `<option value="${d.id}">${d.district_name}</option>`
                    );
                });
                $districtSelect.val(user.districts).trigger('change');
            });
        }
    }
    ;




    // ====== Populate Zones ======
    $.get('api/zone/list', function (zones) {
        $zoneSelect
            .empty()
            .append('<option value="">Select Zone</option>')
            .append('<option value="-1">All</option>');

        zones.data.forEach(function (zone) {
            $zoneSelect.append(
                `<option value="${zone.id}">${zone.zone_name}</option>`
            );
        });
    });



    // Load division on zone change

    $zoneSelect.on('change', function () {
        let zoneId = $(this).val();

        $divisionSelect
            .empty()
            .append('<option value="">Select Division</option>');

        $districtSelect.empty();

        // Zone = All
        if (zoneId === '-1') {
            // $divisionSelect.append('<option value="-1">All</option>');
            $.get(`/api/division/list`, function (divisions) {
                $divisionSelect.append('<option value="-1">All</option>');

                divisions.data.forEach(function (division) {
                    $divisionSelect.append(
                        `<option value="${division.id}">${division.division_name}</option>`
                    );
                });
            });
            $districtSelect.append('<option value="-1">All</option>');
            return;
        }

        if (!zoneId) return;

        $.get(`/get-division/${zoneId}`, function (divisions) {
            $divisionSelect.append('<option value="-1">All</option>');

            divisions.forEach(function (division) {
                $divisionSelect.append(
                    `<option value="${division.id}">${division.division_name}</option>`
                );
            });
        });
    });



    // ====== Load districts on division change ======
    $divisionSelect.on('change', function () {
        let divisionId = $(this).val();
        $districtSelect.empty();

        // Division = All
        if (divisionId === '-1') {
            $districtSelect.append('<option value="-1">All</option>');
            $districtSelect.val(['-1']); // multi-select needs array
            return;
        }

        if (!divisionId) return;

        $.get(`/get-districts/${divisionId}`, function (districts) {
            $districtSelect.append('<option value="-1">All</option>');

            districts.forEach(function (district) {
                $districtSelect.append(
                    `<option value="${district.id}">${district.district_name}</option>`
                );
            });
        });
    });




    // ====== Save (Add or Update) User ======
    $('#saveBtn').click(function () {
        let id = $userId.val();

        let data = {
            zone_id: $zoneSelect.val() === "" || $zoneSelect.val() === "-1" ? null : $zoneSelect.val(),
            role_id: $roleOptions.val(),
            division_id: $divisionSelect.val() === "" || $divisionSelect.val() === "-1" ? null : $divisionSelect.val(),
            districts: $districtSelect.val()?.includes("-1") ? null : $districtSelect.val(),
            username: $username.val(),
            email: $email.val(),
            active: $activeInactive.val(),
            _token: $('meta[name="csrf-token"]').attr("content"),
            platform_type: $platform_type.val()
        };


        if ($password.val().trim()) data.password = $password.val();

        if (!$roleOptions.val() || !$username.val() || !$email.val() || !$divisionSelect.val() || !$districtSelect.val().length || !$platform_type.val()) {
            toastr.error("All fields are required");
            return;
        }

        let url = id ? `/users/${id}` : "/users";
        let method = id ? "PUT" : "POST";

        $.ajax({
            url: url,
            type: method,
            data: data,
            success: function (res) {
                toastr.success(res.message);
                $modal.removeClass('show');

                window.location.reload();
                let districtNames = res.user.districts?.map(d => d.name).join(', ') || '';

                if (id) {
                    // Update existing row
                    let row = $(`#user_table tr[data-id='${id}']`);
                    row.find('td:eq(1)').text(res.user.name);
                    // row.find('td:eq(2)').text(getDepartmentName(res.user.department_id));
                    row.find('td:eq(3)').text(res.user.role_name ?? 'No Role');
                    row.find('td:eq(4)').text(res.user.platform_type ?? '-');
                    row.find('td:eq(5)').text(districtNames);
                } else {
                    // Add new row
                    let srNo = table.rows().count() + 1;
                    let newRow = `
                        <tr data-id="${res.user.id}">
                            <td>${srNo}</td>
                            <td>${res.user.name}</td>
                            <td>${res.user.role_name ?? 'No Role'}</td>
                            <td>${res.user.platform_type ?? '-'}</td>
                            <td>${districtNames}</td>
                            <td>
                                <button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md" data-id="${res.user.id}">Edit</button>
                                <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md" data-id="${res.user.id}">Delete</button>
                            </td>
                        </tr>`;
                    table.row.add($(newRow)).draw();
                }

                resetModalFields();
            },
            error: function (err) {
                toastr.error(err.responseJSON?.message || "Something went wrong!");
            }
        });
    });

    // ====== Delete User ======
    $(document).on('click', '.delete-btn', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This user will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/users/${id}`,
                    type: "DELETE",
                    data: { _token: $('meta[name="csrf-token"]').attr("content") },
                    success: function (res) {
                        toastr.success(res.message);
                        let row = $(`#user_table tr[data-id='${id}']`);
                        table.row(row).remove().draw();

                        // Update SR numbers
                        $('#user_table tbody tr').each(function (index) {
                            $(this).find('td:eq(0)').text(index + 1);
                        });
                    },
                    error: function () {
                        toastr.error("Failed to delete user");
                    }
                });
            }
        });
    });

    // ====== Close Modal ======
    $('#closeModal, #cancel').click(resetModalFields);
    $(document).on('click', function (event) {
        if ($(event.target).hasClass('model')) resetModalFields();
    });

    // ====== Helper Functions ======
    function resetModalFields() {
        $modal.removeClass('show');
        $userId.val('');
        $dept.val(null).trigger('change');
        $roleOptions.val(null).trigger('change');
        $username.val('');
        $email.val('');
        $password.val('');
        $divisionSelect.val(null).trigger('change');
        $districtSelect.val(null).trigger('change');
    }

    function getDepartmentName(departmentId) {
        const departments = { 1: "Water", 2: "Agriculture" };
        return departments[departmentId] || departmentId;
    }

});

document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeSlash = document.getElementById('eyeSlash');

    togglePassword.addEventListener('click', () => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        if (type === 'password') {
            eyeSlash.style.display = 'none'; // Eye open
            eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#6f7275ff'));
        } else {
            eyeSlash.style.display = 'block'; // Eye closed
            eyeIcon.querySelectorAll('path, circle').forEach(el => el.setAttribute('stroke', '#6f7275ff'));
        }
    });
});
