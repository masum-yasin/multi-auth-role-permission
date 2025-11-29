<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Category Tables</h1>
        <p>Category tables</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Category Tables</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
  
    <div class="col-md-12">
<div class="text-right mb-3" width="100%">
 @if(App\Helpers\PermissionHelper::has('category.store'))
<button type="button" class="btn btn-primary"
    data-toggle="modal" data-target="#create-modal">
    Create Category
</button>
@endif

</div>
<div class="tile">
            <h3 class="tile-title">Category List</h3>
            <table class="table table-hover" id="TableData">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="TableList">
                    <!-- Category data will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>
</div>
   <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  // Call the function to load the categories when the page loads
    getList();
    async function getList(){
        // Fetch category list using Axios
        let res = await axios.get('/get-category-list');
        let tableData = $("#TableData");
        let tableList = $("#TableList");

        // Destroy existing DataTable and clear the table
        tableData.DataTable().destroy();
        tableList.empty();

        // Loop through the data and create table rows
        res.data.forEach(function(item, index){
            let row = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item['name']}</td>
                    <td>
                    @if(App\Helpers\PermissionHelper::has('category.edit'))
                        <button data-id = "${item['id']}" class="btn-sm btn-outline-success editBtn">Edit</button>
                    @endif
                    @if(App\Helpers\PermissionHelper::has('category.delete'))
                        <button data-id="${item['id']}" class="btn-sm btn-outline-danger deleteBtn">Delete</button>
                    @endif
                    </td>
                </tr>
            `;
            tableList.append(row);
        });

        // Add event listeners for Edit and Delete buttons
    $('.editBtn').on('click', async function () {
    let id = $(this).data('id');
    await FillUpdateForm(id);
    
    $("#category-update-modal").modal('show');
});


        $('.deleteBtn').on('click', function () {
            let id = $(this).data('id');
           
            $("#delete-modal").modal('show');
            $("#deleteID").val(id); // Set the category ID to be deleted
        });

        // Re-initialize DataTable after appending rows
        new DataTable('#TableData', {
            order: [[0, 'asc']],
            lengthMenu: [5, 10, 15, 20, 30]
        });
    }

  </script>
