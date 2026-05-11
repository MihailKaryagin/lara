<?php
namespace App\Http\Controllers;

use App\Models\LaraModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;

class LaraController extends Controller
{
    public function index()
    {
        $items = LaraModel::all();
        return view('myweb', compact('items'));
    }
}
