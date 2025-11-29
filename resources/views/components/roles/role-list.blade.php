<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i>Roles Tables</h1>
        <p>Role management table</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Roles Tables</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <div class="text-right mb-3" width="100%">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-roles-modal">
                Add Role
            </button>
        </div>
        <div class="tile">
            <h3 class="tile-title">Roles List</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="TableList">
                    <!-- Role data will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Send cookies with every axios request
axios.defaults.withCredentials = true;

// Format date function
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString();
}

// Load roles when page loads
document.addEventListener('DOMContentLoaded', function() {
    RoleGetList();
});

async function RoleGetList() {
    try {
        let res = await axios.get('/role/api/list');
        let tableData = $("#TableData");
        let tableList = $("#TableList");

        // Destroy existing DataTable and clear the table
        if ($.fn.DataTable.isDataTable(tableData)) {
            tableData.DataTable().destroy();
        }
        tableList.empty();

        // Loop through the data and create table rows
        res.data.forEach(function(item, index) {
            let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item['name']}</td>
                   
                    <td>
                        <button data-id="${item['id']}" class="btn btn-sm btn-outline-success roleeditBtn">Edit</button>
                        <button data-id="${item['id']}" class="btn btn-sm btn-outline-danger roledeleteBtn">Delete</button>
                    </td>
                </tr>
            `;
            tableList.append(row);
        });

        // Add event listeners
        $(document).on('click', '.roleeditBtn', async function() {
            let id = $(this).data('id');
            await FillUpdateForm(id);
            $("#update-roles-modal").modal('show');
        });

        $(document).on('click', '.roledeleteBtn', function() {
            let id = $(this).data('id');
            $("#delete-modal").modal('show');
            $("#deleteID").val(id);
        });

        // Re-initialize DataTable
        new DataTable('#TableData', {
            order: [[0, 'asc']],
            lengthMenu: [5, 10, 15, 20, 30]
        });

    } catch (error) {
        console.error('Error loading roles:', error);
        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load roles' });
    }
}
</script>
