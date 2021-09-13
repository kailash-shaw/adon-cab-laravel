<?php

namespace App\Excel\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

//use Illuminate\Support\Facades\DB;


class EmployeeTrainingListExport implements FromView
{
    /* private $query;

    public function __construct($query=[])
    {
         $this->query = $query;
    }*/

    public function view(): View
    {

        return view('admin.campaign.camp_payment');
    }
}
