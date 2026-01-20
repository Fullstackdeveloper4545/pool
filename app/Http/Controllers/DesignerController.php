<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DesignerController extends Controller
{
    /**
     * Show the 3D Designer page
     */
    public function index()
        {
            $design = auth()->user()->design;
            return view('designer.index', compact('design'));
        }

        public function save(Request $request)
        {
            auth()->user()->design()->updateOrCreate(
                [],
                $request->all()
            );

            return response()->json(['success' => true]);
        }
}
