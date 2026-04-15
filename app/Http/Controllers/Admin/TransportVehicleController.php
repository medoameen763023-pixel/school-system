<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Illuminate\Http\Request;

/**
 * متحكم إدارة المركبات/الحافلات المدرسية - TransportVehicleController
 * 
 * يتيح للإدارة تسجيل الحافلات، السعة الركابية لكل حافلة، بيانات السائق، وتعيين الحافلة للعمل ضمن مسار نقل محدد.
 */
class TransportVehicleController extends Controller
{
    /**
     * عرض قائمة حافلات المدرسة.
     * مع جلب إجمالي عدد الطلاب المشتركين حالياً بكل حافلة للتحقق من السعة الشاغرة.
     */
    public function index()
    {
        $vehicles = TransportVehicle::with('route')->withCount('subscribers')->latest()->paginate(10);
        return view('admin.transport.vehicles.index', compact('vehicles'));
    }

    /**
     * عرض نموذج إضافة حافلة جديدة.
     */
    public function create()
    {
        $routes = TransportRoute::orderBy('name')->get();
        return view('admin.transport.vehicles.create', compact('routes'));
    }

    /**
     * حفظ بيانات الحافلة الجديدة.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:50|unique:transport_vehicles,plate_number',
            'capacity' => 'required|integer|min:1',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'nullable|string|max:50',
            'route_id' => 'required|exists:transport_routes,id',
        ]);

        TransportVehicle::create($validated);

        return redirect()->route('admin.transport-vehicles.index')->with('success', __('Vehicle added successfully.'));
    }

    /**
     * عرض نموذج تعديل بيانات حافلة.
     */
    public function edit(TransportVehicle $transportVehicle)
    {
        $routes = TransportRoute::orderBy('name')->get();
        return view('admin.transport.vehicles.edit', compact('transportVehicle', 'routes'));
    }

    /**
     * تحديث بيانات الحافلة (مثل تعيين سائق جديد أو ربطها بمسار آخر).
     */
    public function update(Request $request, TransportVehicle $transportVehicle)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|max:50|unique:transport_vehicles,plate_number,' . $transportVehicle->id,
            'capacity' => 'required|integer|min:1',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'nullable|string|max:50',
            'route_id' => 'required|exists:transport_routes,id',
        ]);

        $transportVehicle->update($validated);

        return redirect()->route('admin.transport-vehicles.index')->with('success', __('Vehicle updated successfully.'));
    }

    /**
     * حذف الحافلة.
     * يمنع النظام الحذف في حال وجود طلاب مشترِكين بالاستفادة من هذه الحافلة تجنباً لفقدان بيانات الطلاب.
     */
    public function destroy(TransportVehicle $transportVehicle)
    {
        if ($transportVehicle->subscribers()->exists()) {
            return redirect()->back()->with('error', __('Cannot delete vehicle because it has subscribers assigned to it.'));
        }

        $transportVehicle->delete();

        return redirect()->route('admin.transport-vehicles.index')->with('success', __('Vehicle deleted successfully.'));
    }
}
