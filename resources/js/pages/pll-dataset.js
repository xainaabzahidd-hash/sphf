import '../app.js';

let pllDataTable;

window.fetchPLLDashboardTableWithFilters = function(filters = {}, showLoader = true) {

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }
console.log("hre");

    return $.ajax({
        url: '/api/pll/dataSet',
        method: 'GET',
        data: filters,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                // Add serial numbers
                res.data.forEach((row, index) => row.sr = index + 1);

                if (pllDataTable) {
                    pllDataTable.clear();
                    pllDataTable.rows.add(res.data).draw();
                } else {
                    pllDataTable = $('#pll_dataset_table').DataTable({
                        data: res.data,
                        columns: [
                            { data: 'sr', title: 'SR.' },
                            { data: 'zone', title: 'Zone' },
                            { data: 'division', title: 'Division' },
                            { data: 'district', title: 'District' },
                            { data: 'tehsil', title: 'Tehsil' },
                            { data: 'village', title: 'Village' },
                            { data: 'beneficiary_name', title: 'Beneficiary Name' },
                            { data: 'father_name', title: 'Father Name' },
                            { data: 'cnic_no', title: 'CNIC No' },
                            { data: 'contact_no', title: 'Contact No' },
                            { data: 'ssc', title: 'SSC' },
                            { data: 'make_model', title: 'Make/Model' },
                            { data: 'coordinates', title: 'Coordinates' },
                            { data: 'financial_year', title: 'Financial Year' },
                            { data: 'comment', title: 'Comment' },
                            // { data: 'status', title: 'Status' },
                            { data: 'work_order_cancelled', title: 'Work Order Cancelled', render: d => d ? 'Yes' : 'No' },
                            { data: 'cancellation_reason', title: 'Cancellation Reason' },
                            { data: 'total_unit_cost', title: 'Total Unit Cost' },
                            { data: 'govt_share', title: 'Govt Share' },
                            { data: 'farmer_share', title: 'Farmer Share' },
                            { data: 'delivery_date', title: 'Delivery Date' },
                            { data: 'payment_status', title: 'Payment Status' },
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
            } else {
                console.error('Failed to fetch table data:', res.message);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error fetching table data:', error);
        },
        complete: function () {
            if (showLoader) {
                $('#loading-overlay').fadeOut('slow');
            }
        }
    });
};

$(document).ready(function () {
    // Initial load without filters
    fetchPLLDashboardTableWithFilters({}, true);

    // Listen for filter changes
    $(document).on('filtersChanged', function (e, filters) {
        fetchPLLDashboardTableWithFilters(filters, false);
    });
});
