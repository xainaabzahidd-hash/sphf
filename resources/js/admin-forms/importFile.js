import '../app.js';

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {
    // ====== DataTable ======
    const table = $('#watercourse_table').DataTable({
        paging: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 5,
        language: {
            emptyTable: "Loading",
            zeroRecords: "No Record Found"
        }
    });

    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    // ===== Modal Logic =====
    const $modal = $('#modal');
    const $modalTitle = $('#modalTitle');

    $('#openModal').click(function () {
        $modalTitle.text('Import File');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');

        // Hide file input box initially
        $('#fileInputBox').addClass('hidden');
        $('#fileInput').val('');
        $('#file').val('');
        $('small.text-red-500').addClass('hidden');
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

    // ===== Show File Input on Select Change =====
    // ===== Show File Input on Select Change + Set Sample Download =====
    $('#mainComponent').on('change', function () {
        const selectedValue = $(this).val();

        if (selectedValue) {
            // Show file input box
            $('#fileInputBox').removeClass('hidden');

            // Update sample CSV file name
            $('#import-fileName').text(selectedValue.toUpperCase());

            // Set download link dynamically
            if (['WC_sample_final', 'wst', 'pll', 'nwmc','meie'].includes(selectedValue)) {
                $('#downloadSample').attr('href', '/export-sample-csv?file=' + selectedValue);
            } else {
                $('#downloadSample').attr('href', '#'); // fallback
            }
        } else {
            // Hide file input box
            $('#fileInputBox').addClass('hidden');
            $('#import-fileName').text('');
            $('#downloadSample').attr('href', '#');
        }

        // Reset file input
        $('#fileInput').val('');
        $('#file').val('');
        $('small.text-red-500').addClass('hidden');
    });


    // ===== File Validation =====
    $('#fileInput').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        const ext = file.name.split('.').pop().toLowerCase();
        if (ext !== 'csv') {
            $('#fileError').text('Only CSV file is allowed').removeClass('hidden');
            $(this).val('');
            $('#file').val('No file chosen');
            return;
        }

        $('#fileError').addClass('hidden');
        $('#file').val(file.name);
    });

    $('#saveBtn').click(function () {

        // Hide all errors
        $('small.text-red-500').addClass('hidden');

        let mainComponent = $('#mainComponent').val(); // watercourse | wst | pll
        let file = $('#fileInput')[0].files[0];

        // ===== Validation =====
        if (!mainComponent) {
            $('#mainComponentError').removeClass('hidden');
            return;
        }

        if (!file) {
            $('#fileError').text('Please upload CSV file').removeClass('hidden');
            return;
        }

        let ext = file.name.split('.').pop().toLowerCase();
        if (ext !== 'csv') {
            $('#fileError').text('Only CSV file is allowed').removeClass('hidden');
            return;
        }

        // ===== Determine Import URL =====
        let importUrl = '';
        if (mainComponent === 'WC_sample_final') importUrl = '/api/import/watercourse';
        if (mainComponent === 'wst') importUrl = '/api/import/wst';
        if (mainComponent === 'pll') importUrl = '/api/import/pll';
        if (mainComponent === 'nwmc') importUrl = '/api/import/nwmc';
        if (mainComponent === 'reports') importUrl = '/api/import/reports';
        if (mainComponent === 'meie') importUrl = '/api/import/meie';

        // ===== Build FormData =====
        let formData = new FormData();
        formData.append('file', file);
        formData.append('mainComponent', mainComponent);

        // ===== AJAX Call =====
        $.ajax({
            url: importUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $('#saveBtn').prop('disabled', true).text('Importing...');
            },
            success: function (response) {
                $('#saveBtn').prop('disabled', false).text('Submit');

                // Close modal (your existing logic)
                $('#modal').removeClass('show');
                $('body').removeClass('overflow-hidden');

                // Reset inputs
                $('#fileInput').val('');
                $('#file').val('No file chosen');

                if (response.status === true) {
                    Swal.fire('Success', 'File imported successfully', 'success');
                }
                else {
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            },
            error: function (xhr) {
                $('#saveBtn').prop('disabled', false).text('Submit');

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    Swal.fire('Error', 'Something went wrong', 'error');
                } else {
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            }
        });
    });

    function loadImportFiles(showLoader = true) {
        if (showLoader) {
            $('#loading-overlay').fadeIn('fast');
        }
        $.ajax({
            url: '/api/import/files',
            type: 'GET',
            success: function (response) {
                console.log("response", response);

                const tbody = $('#pll_table tbody');
                tbody.empty();

                if (response.status && response.data.length) {
                    response.data.forEach((file, index) => {
                        const row = `
                        <tr>
                            <td class="px-4 py-2">${index + 1}</td>
                            <td class="px-4 py-2">${file.username}</td>
                            <td class="px-4 py-2">${file.file_name}</td>
                            <td class="px-4 py-2">${new Date(file.created_at).toLocaleDateString() ?? ''}</td>
                        </tr>
                    `;
                        tbody.append(row);
                    });
                } else {
                    tbody.append('<tr><td colspan="3" class="px-4 py-2 text-center">No files uploaded yet</td></tr>');
                }
            },
            error: function () {
                console.error('Failed to fetch import files');
            },
            complete: function () {
                if (showLoader) {
                    $('#loading-overlay').fadeOut('slow');
                }
            }
        });
    }
    loadImportFiles();
});
