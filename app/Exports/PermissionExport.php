<?php

namespace App\Exports;

use Spatie\Permission\Models\Permission;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PermissionExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // return Permission::select('name', 'group_name', 'created_by')->get();
        return Permission::select('name', 'group_name')->get();
    }

       
    /**
    * @return array
    */
    public function headings(): array
    {
        return [
            'Permission Name',
            'Group Name'
        ];
    }
}
