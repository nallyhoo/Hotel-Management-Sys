<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('inventory.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createPurchaseOrder()
    {
        return view('inventory.purchase-order.create');
    }

    /**
     * Display a listing of the resource.
     */
    public function vendors()
    {
        return view('inventory.vendors');
    }

    /**
     * Display a listing of the resource.
     */
    public function linenTracking()
    {
        return view('inventory.linen-tracking');
    }

    /**
     * Display a listing of the resource.
     */
    public function assetRegistry()
    {
        return view('inventory.asset-registry');
    }
}
