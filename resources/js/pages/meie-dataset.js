// import '../app.js';

//     $(document).ready(function() {
//         $('#meie_dataset_table').DataTable({
//             paging: true,
//             searching: false,
//             ordering: true,
//             info: false,
//             lengthChange: false,
//             pageLength: 5,
//             createdRow: function(row, data, dataIndex) {
//             if (dataIndex % 2 === 0) {
//                 $(row).addClass('bg-white-100');
//             } else {
//                 $(row).addClass('bg-blue-100'); 
//             }
//         }
//         });
//     });



import '../app.js';

let meDataTable;

window.fetchMEDashboardTableWithFilters = function (filters = {}, showLoader = true) {

    if (showLoader) {
        $('#loading-overlay').fadeIn('fast');
    }

   return $.ajax({
        url: '/api/meie/dataSet',
        method: 'GET',
        data: filters,
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                // If DataTable exists, update rows
                if (meDataTable) {
                    meDataTable.clear();
                    meDataTable.rows.add(res.data).draw();
                } else {
                    // Initialize DataTable for the first time
                    meDataTable = $('#meie_dataset_table').DataTable({
                        data: res.data,
                        columns: [
                            { data: 'sr' },
                            { data: 'zone' },
                            { data: 'division' },
                            { data: 'district' },
                            { data: 'tehsil' },
                            { data: 'survey_type' },
                            { data: 'activity' },
                            { data: 'type' },
                            { data: 'scheme_name' }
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
    fetchMEDashboardTableWithFilters({},true);

    // Listen for filter changes
    $(document).on('filtersChanged', function (e, filters) {
        fetchMEDashboardTableWithFilters(filters,false);
    });
});

