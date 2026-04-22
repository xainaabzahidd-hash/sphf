import '../app.js';

$.ajaxSetup({
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
});

$(document).ready(function () {

    const actionButtons = $('#irrigation-action-buttons').html();
    const table = $('#zone_table').DataTable({
        paging: true,
        info: false,
        ordering: true,
        lengthChange: false,
        pageLength: 5,
        columns: [
            { width: "50px" },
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
    const $modal = $('#modal');
    const $liningName = $('#divisionName'); // your Blade input id
    const $liningId = $('#divisionId');     // your Blade hidden id
    const $modalTitle = $('#modalTitle');

    // ---------------------
    // LOAD LININGS
    // ---------------------
    function loadLinings(showLoader = true) {
         if (showLoader) {
            $('#loading-overlay').fadeIn('fast');
        }
        $.ajax({
            url: '/api/irrigation/list',
            type: 'GET',
            success: function (res) {
                table.clear();
                res.data.forEach((item, index) => {
                    const $actions = $(`
                        <td class="space-x-2">
                            ${actionButtons}
                        </td>
                    `);
                    $actions.find('.edit-btn').attr('data-id', item.id).attr('data-name', item.irrigation_type);
                    $actions.find('.delete-btn').attr('data-id', item.id);
                    // table.row.add([
                    //     index + 1,
                    //     item.irrigation_type,
                    //     item.created_at || '',
                    //     `<button class="edit-btn px-2 py-1 bg-yellow-500 text-white rounded-md" data-id="${item.id}" data-name="${item.irrigation_type}">Edit</button>
                    //      <button class="delete-btn px-2 py-1 bg-red-600 text-white rounded-md" data-id="${item.id}">Delete</button>`
                    // ]);
                     table.row.add($(`
                        <tr data-id="${item.id}">
                            <td>${item.id}</td>
                            <td>${item.irrigation_type}</td>
                            <td>${new Date(item.created_at).toLocaleDateString() ?? ''}</td>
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

    loadLinings(true);

    // ---------------------
    // OPEN MODAL (ADD)
    // ---------------------
    $('#openModal').click(function () {
        $liningName.val('');
        $liningId.val('');
        $modalTitle.text('Add Irrigation');
        $modal.removeClass('hidden').addClass('show');
        $('body').addClass('overflow-hidden');
    });

    // ---------------------
    // CLOSE MODAL
    // ---------------------
    $('#closeModal, #cancel').click(function () {
        $modal.removeClass('show').addClass('hidden');
        $('body').removeClass('overflow-hidden');
    });

    // ---------------------
    // SAVE (ADD/EDIT)
    // ---------------------
    $('#saveBtn').click(function () {
        const id = $liningId.val();
        const name = $liningName.val().trim();

        if (!name) {
            Swal.fire('Error', 'Please Enter Irrigation Sourse', 'error');
            return;
        }

        const url = id ? `/api/irrigation/update/${id}` : `/api/irrigation/add`;

        $.ajax({
            url: url,
            type: 'POST',
            data: { irrigation_type: name },
            success: function (res) {
                Swal.fire('Success', res.message, 'success');
                $modal.removeClass('show').addClass('hidden');
                $('body').removeClass('overflow-hidden');
                loadLinings(false);
            },
            error: function () {
                Swal.fire('Error', 'Something went wrong', 'error');
            }
        });
    });

    // ---------------------
    // EDIT BUTTON
    // ---------------------
    $(document).on('click', '.edit-btn', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $liningId.val(id);
        $liningName.val(name);
        $modalTitle.text('Edit Irrigation');
        $modal.removeClass('hidden').addClass('show');
        $('body').addClass('overflow-hidden');
    });

    // ---------------------
    // DELETE BUTTON
    // ---------------------
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This Irrigation will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/irrigation/delete/${id}`,
                    type: 'DELETE',
                    success: function (res) {
                        Swal.fire('Deleted!', res.message, 'success');
                        loadLinings(false);
                    },
                    error: function () {
                        Swal.fire('Error!', 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

    // ---------------------
    // SEARCH
    // ---------------------
    $('#search').keyup(function () {
        table.search(this.value).draw();
    });

    // ---------------------
    // CLICK OUTSIDE MODAL
    // ---------------------
    $(document).on('click', function (e) {
        if ($(e.target).hasClass('zone-model')) {
            $modal.removeClass('show').addClass('hidden');
            $('body').removeClass('overflow-hidden');
        }
    });

});
