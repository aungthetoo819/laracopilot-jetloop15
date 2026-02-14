<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $certificates = Certificate::with(['student', 'course'])
            ->orderBy('issued_at', 'desc')
            ->paginate(15);
        
        return view('admin.certificates.index', compact('certificates'));
    }
    
    public function show($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $certificate = Certificate::with(['student', 'course'])
            ->findOrFail($id);
        
        return view('admin.certificates.show', compact('certificate'));
    }
}