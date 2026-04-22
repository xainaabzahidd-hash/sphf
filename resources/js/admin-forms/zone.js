import '../app.js';

$(document).ready(function () {
    const actionButtons = $('#zone-action-buttons').html();
    const $modal = $('#modal');
    const $zoneName = $('#zoneName');
    const $zoneId = $('#zoneId');
    const $modalTitle = $('#modalTitle');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Initialize DataTable
    const table = $('#zone_table').DataTable({
        paging: true,
        ordering: true,
        info: false,
        lengthChange: false,
        pageLength: 10,
        columns: [
            { 
                data: null, 
                render: (data, type, row, meta) => meta.row + 1 // SR No
            },
            { data: 'zone_name' },
            { data: 'created_at' },
            { 
                data: null, 
                render: () => actionButtons, 
                orderable: false 
            }
        ],
        language: {
            emptyTable: "Loading",
            zeroRecords: "No Record Found"
        }
    });

    $('.dt-search').hide();

    // Custom search
    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });

    // Open Add Modal
    $('#openModal').click(function () {
        $zoneName.val('');
        $zoneId.val('');
        $modalTitle.text('Add Zone');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');
    });

    // Close Modal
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

    // ===== Load Zones =====
    function reloadZones(showLoader = true) {
        if (showLoader) $('#loading-overlay').fadeIn('fast');

        $.get('/api/zone/list', function (response) {
            const zones = response.data || [];
            table.clear();

            zones.forEach(zone => {
                table.row.add({
                    id: zone.id,
                    zone_name: zone.zone_name,
                    created_at: new Date(zone.created_at).toLocaleDateString()
                });
            });

            table.draw();

        }).always(function () {
            if (showLoader) $('#loading-overlay').fadeOut('slow');
        });
    }

    reloadZones(true);

    // ===== Save (Add/Edit) Zone =====
    $('#saveBtn').click(function () {
        const id = $zoneId.val();
        const name = $zoneName.val();

        if (!name.trim()) {
            alert('Zone name is required!');
            return;
        }

        const url = id ? `/api/zone/update/${id}` : '/api/zone/add';
        const method = 'POST';

        $.ajax({
            url: url,
            method: method,
            contentType: 'application/json',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            data: JSON.stringify({ zone_name: name }),
            success: function (res) {
                alert(res.message);
                $modal.removeClass('show');
                $('body').removeClass('overflow-hidden');
                reloadZones();
            },
            error: function (xhr) {
                alert(xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });

    // ===== Edit Zone =====
    $('#zone_table tbody').on('click', '.edit-btn', function () {
        const rowData = table.row($(this).closest('tr')).data();
        $zoneName.val(rowData.zone_name);
        $zoneId.val(rowData.id);
        $modalTitle.text('Edit Zone');
        $modal.addClass('show');
        $('body').addClass('overflow-hidden');
    });

    // ===== Delete Zone =====
    $('#zone_table tbody').on('click', '.delete-btn', function () {
        const rowData = table.row($(this).closest('tr')).data();
        const id = rowData.id;

        if (!id) {
            alert('Zone ID not found!');
            return;
        }

        if (!confirm('Are you sure you want to delete this zone?')) return;

        $.ajax({
            url: `/api/zone/delete/${id}`,
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            success: function (res) {
                alert(res.message);
                reloadZones();
            },
            error: function (xhr) {
                alert(xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });

});
