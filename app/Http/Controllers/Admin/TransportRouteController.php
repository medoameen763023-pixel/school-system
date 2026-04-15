<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransportRoute;
use App\Http\Requests\StoreTransportRouteRequest;
use Illuminate\Http\Request;

/**
 * متحكم إدارة مسارات النقل المدرسي - TransportRouteController
 * 
 * يختص بتسجيل خطوط سير الحافلات المدرسية والمناطق التي تغطيها.
 */
class TransportRouteController extends Controller
{
    /**
     * عرض قائمة مسارات النقل المدرسي.
     * يعرض أيضاً عدد المركبات (الحافلات) المرتبطة بكل مسار وإجمالي عدد الطلاب المشتركين فيه.
     */
    public function index()
    {
        $routes = TransportRoute::withCount('vehicles', 'subscribers')->latest()->paginate(10);
        return view('admin.transport.routes.index', compact('routes'));
    }

    /**
     * عرض نموذج إضافة مسار نقل جديد.
     */
    public function create()
    {
        return view('admin.transport.routes.create');
    }

    /**
     * حفظ مسار النقل في قاعدة البيانات.
     */
    public function store(StoreTransportRouteRequest $request)
    {
        $validated = $request->validated();

        TransportRoute::create($validated);

        return redirect()->route('admin.transport-routes.index')->with('success', __('Transport Route created successfully.'));
    }

    /**
     * عرض نموذج تعديل مسار النقل.
     */
    public function edit(TransportRoute $transportRoute)
    {
        return view('admin.transport.routes.edit', compact('transportRoute'));
    }

    /**
     * تحديث بيانات المسار.
     */
    public function update(StoreTransportRouteRequest $request, TransportRoute $transportRoute)
    {
        $validated = $request->validated();

        $transportRoute->update($validated);

        return redirect()->route('admin.transport-routes.index')->with('success', __('Transport Route updated successfully.'));
    }

    /**
     * حذف مسار النقل.
     * يمنع الحذف إذا كان هناك حافلات أو أطفال مسجلين على هذا المسار.
     */
    public function destroy(TransportRoute $transportRoute)
    {
        if ($transportRoute->vehicles()->exists() || $transportRoute->subscribers()->exists()) {
            return redirect()->back()->with('error', __('Cannot delete route. It has vehicles or subscribers assigned to it.'));
        }

        $transportRoute->delete();

        return redirect()->route('admin.transport-routes.index')->with('success', __('Transport Route deleted successfully.'));
    }
}
