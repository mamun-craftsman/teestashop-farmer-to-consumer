<?php
namespace App\View\Components\Dashboard;

use Illuminate\View\Component;

class RecentTable extends Component
{
    public $title;
    public $columns;
    public $rows;

    public function __construct($title, $columns = [], $rows = [])
    {
        $this->title = $title;
        $this->columns = $columns;
        $this->rows = $rows;
    }

    public function render()
    {
        return view('components.dashboard.recent-table');
    }
}
