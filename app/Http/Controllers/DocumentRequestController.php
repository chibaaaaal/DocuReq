<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function create()
    {
        return view('request-form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'document_type' => 'required',
        ]);

        DocumentRequest::create($request->all());

        return redirect()->back()->with('success', 'Request submitted successfully!');
    }

    public function admin()
    {
        $requests = DocumentRequest::latest()->get();
        return view('admin', compact('requests'));
    }
}
