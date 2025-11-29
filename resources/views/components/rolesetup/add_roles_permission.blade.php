@extends('layout.sidenav-layout')

@section('admin')
<script type="text/javascript" src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Add Roles Permission</h1>
        <p>Add Roles Permission</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active"><a href="#">Add Roles Permission</a></li>
    </ul>
</div>

<div class="row" style="margin-bottom: 30px">
    <div class="col-md-12">
        <div class="tile">
            <div class="tile-body">
             <form method="POST" id="permissionForm">
    @csrf
    
    <!-- Role Selection -->
    <div class="form-group">
        <label for="role" class="control-label">Select Role</label>
        <select id="role" name="role_id" class="form-control" required>
            <option value="" selected disabled>Choose a role</option>
            @foreach ($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Permissions Section -->
    <div class="form-group">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="permissionAll" name="permission_all">
            <label class="control-label">All Permission</label>
        </div>
    </div>

    <hr>
    
    <div class="row">
        @foreach ($permission_groups as $permission)
        <div class="col-3">
            <div class="form-check">
                <input class="form-check-input group-checkbox" type="checkbox" id="group_{{ $permission->group_name }}" data-group="{{ $permission->group_name }}">
                <label class="control-label">{{ $permission->group_name }}</label>
            </div>
        </div>
        <div class="col-9">
            @php
                $group_names = App\Models\User::getPermissionByGroupName($permission->group_name);
            @endphp
            @foreach ($group_names as $group_name)
            <div class="form-check">
                <input class="form-check-input permission-checkbox" type="checkbox" 
                       id="permission_{{ $group_name->id }}" 
                       name="group_name[]" 
                       value="{{ $group_name->id }}"
                       data-group="{{ $permission->group_name }}">
                <label style="text-transform: capitalize" for="permission_{{ $group_name->id }}">
                    {{ $group_name->name }}
                </label>
            </div>
            @endforeach
            <br>
        </div>
        @endforeach
    </div>

    <!-- Submit Button -->
    <div class="tile-footer">
        <button class="btn btn-primary" type="submit" id="submitBtn">
            <i class="fa fa-fw fa-lg fa-check-circle"></i>Save Permission
        </button>
        <button class="btn btn-secondary" type="reset">
            <i class="fa fa-fw fa-lg fa-times-circle"></i>Reset
        </button>
    </div>
</form>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $('#permissionAll').click(function(){

        if($(this).is(':checked')){
            $('input[ type = "checkbox"]').prop('checked', true);
        }

        else{
            $('input[ type = "checkbox"]').prop('checked', false);
        }
    })
</script>


<script>
    $(document).ready(function() {
    // Select All functionality
    $('#permissionAll').click(function(){
        if($(this).is(':checked')){
            $('input[type="checkbox"]').prop('checked', true);
        } else {
            $('input[type="checkbox"]').prop('checked', false);
        }
    });

    // Group checkbox functionality
    $('.group-checkbox').on('change', function() {
        var group = $(this).data('group');
        var isChecked = $(this).is(':checked');
        
        $('.permission-checkbox[data-group="' + group + '"]').prop('checked', isChecked);
    });

    // Individual permission checkbox functionality
    $('.permission-checkbox').on('change', function() {
        var group = $(this).data('group');
        var groupCheckbox = $('#group_' + group);
        var totalInGroup = $('.permission-checkbox[data-group="' + group + '"]').length;
        var checkedInGroup = $('.permission-checkbox[data-group="' + group + '"]:checked').length;
        
        if (checkedInGroup === totalInGroup) {
            groupCheckbox.prop('checked', true);
        } else {
            groupCheckbox.prop('checked', false);
        }
        
        // Update "All Permission" checkbox
        updateAllPermissionCheckbox();
    });

    function updateAllPermissionCheckbox() {
        var totalPermissions = $('.permission-checkbox').length;
        var checkedPermissions = $('.permission-checkbox:checked').length;
        
        if (checkedPermissions === totalPermissions) {
            $('#permissionAll').prop('checked', true);
        } else {
            $('#permissionAll').prop('checked', false);
        }
    }

    // Form submission with AJAX
    $('#permissionForm').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = $('#submitBtn');
        var originalText = submitBtn.html();
        
        // Show loading state
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Saving...');
        submitBtn.prop('disabled', true);
        
        // Get form data
        var formData = new FormData(this);
        
        $.ajax({
            url: '{{ route("roles.permission.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        html: 'Permissions added: <strong>' + response.permissions_added + '</strong>',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form[0].reset();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Something went wrong!',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                var errorMessage = 'Network error occurred!';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }
        });
    });
});
</script>

@endsection
