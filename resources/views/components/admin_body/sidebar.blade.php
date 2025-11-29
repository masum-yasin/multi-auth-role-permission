<aside class="app-sidebar">
    <div class="app-sidebar__user">
        <img style="width:200px" src="{{ asset('backend/asset/img/shurjomukhiltd.png') }}" alt="User Image">
    </div>
    <ul class="app-menu">
        <li>
            <a class="app-menu__item active" href="{{ route('dashboard.page') }}">
                <i class="app-menu__icon fa fa-dashboard"></i>
                <span class="app-menu__label">Dashboard</span>
            </a>
        </li>

        {{-- Category Menu --}}
        @if(App\Helpers\PermissionHelper::has('category.menu'))
            <li>
                <a class="app-menu__item" href="{{route('category.page')}}">
                    <i class="app-menu__icon fa fa-pie-chart"></i>
                    <span class="app-menu__label">Category</span>
                </a>
            </li>
        @endif

        {{-- Customer Menu --}}
        @if(App\Helpers\PermissionHelper::has('customer.menu'))
            <li>
                <a class="app-menu__item" href="{{route('customer.page')}}">
                    <i class="app-menu__icon fa fa-users"></i>
                    <span class="app-menu__label">Customer</span>
                </a>
            </li>
        @endif

        {{-- Role Permissions - Only for Super Admin and Vendor Admin --}}
        @if(Auth::user() instanceof \App\Models\User && in_array(Auth::user()->is_admin, [1, 2]))
            <li class="treeview">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fa-th-list"></i>
                    <span class="app-menu__label">Role Permissions</span>
                    <i class="treeview-indicator fa fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                      @if(Auth::user() instanceof \App\Models\User && Auth::user()->is_admin == 1)
                    <li><a class="treeview-item" href="{{route('permission.list')}}"><i class="icon fa fa-circle-o"></i>All Permission</a></li>

                    <li><a class="treeview-item" href="{{route('role.list')}}"><i class="icon fa fa-circle-o"></i>All Role</a></li>
                    @endif

                    
                    <li><a class="treeview-item" href="{{route('add.roles.permission')}}"><i class="icon fa fa-circle-o"></i>Add Roles Permission</a></li>
                    <li><a class="treeview-item" href="{{route('all.permission.view.page')}}"><i class="icon fa fa-circle-o"></i>All Roles Permission</a></li>
                </ul>
            </li>

           
        @endif

        {{-- Vendor Menu Permissions - Only Super Admin --}}
        @if(Auth::user() instanceof \App\Models\User && Auth::user()->is_admin == 1)
            <li>
                <a class="app-menu__item" href="{{route('vendor.menu.permissions')}}">
                    <i class="app-menu__icon fa fa-key"></i>
                    <span class="app-menu__label">Vendor Menu Access</span>
                </a>
            </li>
        @endif


        {{-- Vendor Menu Permissions - Only Super Admin --}}
        @if(Auth::user() instanceof \App\Models\User && Auth::user()->is_admin == 1)
            <li>
                <a class="app-menu__item" href="{{route('vendor.system.permission')}}">
                     <i class="app-menu__icon fa fa-lock"></i>
                    <span class="app-menu__label">System Access Permission</span>
                </a>
            </li>
        @endif


{{-- Vendor Menu Permissions - Only Super Admin --}}
        @if(Auth::user() instanceof \App\Models\User && Auth::user()->is_admin == 2)
         <li class="treeview">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fa-th-list"></i>
                    <span class="app-menu__label">Manage Admin User</span>
                    <i class="treeview-indicator fa fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li><a class="treeview-item" href="{{route('all.admin.user.view.page')}}"><i class="icon fa fa-circle-o"></i>All Admin</a></li>
                </ul>
            </li>
        @endif
    </ul>



</aside>