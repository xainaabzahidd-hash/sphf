import '../app.js';

let stuckUpsTable;

window.fetchWCStuckUpsTableWithFilters = function (filters = {}, showLoader = true) {
    let overlayHidden = false;
    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

   return $.ajax({
        url: '/api/wc-stuckup',
        method: 'GET',
        data: filters,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                const data = res.data;

                if (stuckUpsTable) {
                    stuckUpsTable.clear();
                    stuckUpsTable.rows.add(data).draw();
                } else {
                    stuckUpsTable = $('#wc_stockUps_table').DataTable({
                        data: data,
                        columns: [
                            {
                                data: null,
                                render: function (data, type, row, meta) {
                                    return meta.row + 1; // SR.
                                }
                            },
                            { data: 'zone_name' },
                            { data: 'district_name' },
                            { data: 'scheme_name' },
                            {
                                data: 'amount_1st_bill',
                                render: function (data) {
                                    return data ? `Rs${Number(data).toLocaleString()}` : 'Rs0.00';
                                }
                            },
                            {
                                data: 'date_1st_bill',
                                render: function (data) {
                                    return data || '-';
                                }
                            },
                            { data: 'stuck_days_icr1' },
                            {
                                data: 'amount_2nd_bill',
                                render: function (data) {
                                    return data ? `Rs${Number(data).toLocaleString()}` : 'Rs0.00';
                                }
                            },
                            {
                                data: 'date_2nd_bill',
                                render: function (data) {
                                    return data || '-';
                                }
                            },
                            { data: 'stuck_days_icr2' }
                        ],
                        paging: true,
                        searching: false,
                        ordering: true,
                        info: false,
                        lengthChange: false,
                        pageLength: 20,
                        createdRow: function (row, data, dataIndex) {
                            if (dataIndex % 2 === 0) $(row).addClass('bg-white-100');
                            else $(row).addClass('bg-blue-100');
                        }
                    });
                }

                // Update counts in left cards
                updateStuckUpCounts(res.counts);

            } else {
                console.error('Failed to fetch stuck-ups data:', res.message);
            }
            if (showLoader) {
                $('#loading-overlay').fadeOut('slow');
            }
        },
        error: function (xhr, status, error) {
            console.error('Error fetching stuck-ups data:', error);
        }
    });
};

// Function to update left cards
function updateStuckUpCounts(counts) {
    if (!counts) return;

    document.getElementById('suspected-count').textContent = counts.suspected || 0;
    document.getElementById('observed-count').textContent = counts.observed || 0;
    document.getElementById('highly-count').textContent = counts.highly || 0;
}



$(document).ready(function () {
    // Initial load without filters
    fetchWCStuckUpsTableWithFilters({}, true);

    // Listen for filter changes
    $(document).on('filtersChanged', function (e, filters) {
        fetchWCStuckUpsTableWithFilters(filters,false);
    });
});
