<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeType;
use Illuminate\Http\Request;
use App\Models\Setting;

class FeeTypeController extends Controller
{
    public function index()
    {
        $feeTypes = FeeType::latest()->get();
        return view('admin.fee_types.index', compact('feeTypes'));
    }

    public function create()
    {
        return view('admin.fee_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $setting = Setting::first();
        $validated['academic_year'] = $setting ? $setting->academic_year : date('Y') . '/' . (date('Y') + 1);

        FeeType::create($validated);

        return redirect()->route('admin.fee-types.index')->with('success', 'تم إضافة نوع الرسوم بنجاح');
    }

    public function edit(FeeType $feeType)
    {
        return view('admin.fee_types.edit', compact('feeType'));
    }

    public function update(Request $request, FeeType $feeType)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $feeType->update($validated);

        return redirect()->route('admin.fee-types.index')->with('success', 'تم تحديث نوع الرسوم بنجاح');
    }

    public function destroy(FeeType $feeType)
    {
        if ($feeType->invoices()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف هذا النوع لوجود فواتير مرتبطة به');
        }
        
        $feeType->delete();
        return redirect()->route('admin.fee-types.index')->with('success', 'تم حذف نوع الرسوم بنجاح');
    }
}
