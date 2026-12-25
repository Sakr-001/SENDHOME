<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = Transfer::with('recipient.user')
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest('id')->paginate(10)->withQueryString();

        return view('transfers.index', ['transfers' => $transfers, 'title' => 'All transfers', 'filter' => true]);
    }
}
