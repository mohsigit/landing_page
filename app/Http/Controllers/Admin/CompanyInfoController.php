<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyInfo;

class CompanyInfoController extends Controller
{
    public function index()
    {
        $info = CompanyInfo::first(); // cuma 1 record
        return view('admin.company.index', compact('info'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'about'        => 'nullable|string',
            'vision'       => 'nullable|string',
            'mission'      => 'nullable|string',
            'phone'        => 'nullable|string|max:20',
            'whatsapp'     => 'nullable|string|max:20',
            'email'        => 'nullable|email',
            'address'      => 'nullable|string',
            'google_maps'  => 'nullable|string',
        ]);

        $info = CompanyInfo::first();
        if ($info) {
            $info->update($request->all());
        } else {
            CompanyInfo::create($request->all());
        }

        return redirect()->route('admin.company.index')->with('success', 'Informasi perusahaan berhasil disimpan');
    }
}

