<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;

class DocumentRequestController extends Controller
{
    public function create()
    {
        $documents = Document::all();
        return view('request-form', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'document_type' => 'required',
        ]);

        DocumentRequest::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'document_id' => $request->document_id,
            'remarks'     => $request->remarks
        ]);

        return redirect()->back()->with('success', 'Request submitted successfully!');
    }

    public function admin()
    {
        $requests = DocumentRequest::latest()->get();
        return view('admin', compact('requests'));
    }
}
