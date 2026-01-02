<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(): View
    {
        return view('admin.inquiries.contact.index', [
            'inquiries' => ContactInquiry::latest()->paginate(20),
        ]);
    }

    public function show(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.contact.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function destroy(ContactInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.contact.index')->with('status', 'Inquiry deleted.');
    }
}
