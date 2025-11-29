<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i></h1>
        <p>permission tables</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Permission Tables</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">

        <div class="d-flex gap-3 justify-content-end mb-4">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-permission-modal">
        Add Permission
    </button>
    <button type="button" class="btn btn-warning ml-2" data-toggle="modal" data-target="#import-permission-modal">
        Import Permission
    </button>
   

       <a href="{{ route('permission.export') }}" class="btn btn-success ml-2">
        Export as Xlsx
    </a>
</div>

        <div class="tile">
            <h3 class="tile-title">Permission List</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Permission Name</th>
                        <th>Permission Group</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="TableList">
                    <!-- Permission data will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    // Send cookies with every axios request
    axios.defaults.withCredentials = true;

    // Load permissions when page loads
    getList();

    async function getList(){
        try {
            // Fetch permission list using Axios
            let res = await axios.get('/permission/api/list');
            let tableData = $("#TableData");
            let tableList = $("#TableList");

            // Destroy existing DataTable and clear the table
            if ($.fn.DataTable.isDataTable('#TableData')) {
                tableData.DataTable().destroy();
            }
            tableList.empty();

            // Check if data exists
            if (res.data.length === 0) {
                tableList.append(`
                    <tr>
                        <td colspan="4" class="text-center">No permissions found</td>
                    </tr>
                `);
            } else {
                // Loop through the data and create table rows
                res.data.forEach(function(item, index){
                    let row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item['name']}</td>
                            <td>${item['group_name']}</td>
                            <td>
                                <button data-id="${item['id']}" class="btn btn-sm btn-outline-success editBtn">Edit</button>
                                <button data-id="${item['id']}" class="btn btn-sm btn-outline-danger deleteBtn">Delete</button>
                            </td>
                        </tr>
                    `;
                    tableList.append(row);
                });
            }

            // Add event listeners for Edit and Delete buttons
          // In your main table script
        $(document).on('click', '.editBtn', async function () {
            let id = $(this).data('id');
            await FillUpdateForm(id);
        $("#edit-permission-modal").modal('show'); // Fixed modal ID
});

// In your table script, update the delete button event handler
$(document).on('click', '.deleteBtn', function () {
    let id = $(this).data('id');
    $("#permission-delete-modal").modal('show');
    $("#permissiondeleteID").val(id);
});

            // Re-initialize DataTable after appending rows
            new DataTable('#TableData', {
                order: [[0, 'asc']],
                lengthMenu: [5, 10, 15, 20, 30],
                pageLength: 10
            });

        } catch (error) {
            console.error('Error loading permissions:', error);
        }
    }

    // Global function to refresh table from modal
    window.refreshPermissionTable = function() {
        getList();
    }

    // Listen for storage events (cross-component communication)
    window.addEventListener('storage', function(e) {
        if (e.key === 'refreshPermissionTable') {
            getList();
        }
    });

    // Listen for custom events
    document.addEventListener('refreshPermissions', function() {
        getList();
    });
</script>