<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\TransportRoute;
use App\Models\TransportSubscriber;
use App\Models\TransportVehicle;
use Illuminate\Http\Request;

/**
 * متحكم اشتراكات النقل المدرسي - TransportSubscriberController
 * 
 * يختص بربط الطلاب (المشتركين) بخطوط سير الحافلات.
 * يتيح تسجيل الطلاب في حافلة محددة، والتحقق من سعة الحافلة قبل القبول،
 * وتحديد نوع الاشتراك (ذهاب فقط، عودة فقط، أو ذهاب وعودة).
 */
class TransportSubscriberController extends Controller
{
    /**
     * عرض قائمة الطلاب المشتركين في النقل المدرسي.
     * توفر الشاشة إحصائيات عامة عن السعة الإجمالية للحافلات والمقاعد الشاغرة.
     */
    public function index()
    {
        $subscribers = TransportSubscriber::with(['student.schoolClass', 'route', 'vehicle'])->latest()->paginate(15);
        
        $totalSubscribers = TransportSubscriber::count();
        $totalVehicles = TransportVehicle::count();
        
        // حساب إجمالي السعة لجميع الحافلات المتاحة
        $totalCapacity = TransportVehicle::sum('capacity');
        
        $availableSeats = max(0, $totalCapacity - $totalSubscribers);

        return view('admin.transport.subscribers.index', compact(
            'subscribers', 'totalSubscribers', 'totalVehicles', 'totalCapacity', 'availableSeats'
        ));
    }

    /**
     * عرض نموذج تسجيل طالب جديد في خدمة النقل المدرسي.
     */
    public function create()
    {
        // جلب قائمة الطلاب الذين لم يشتركوا بعد (منع التسجيل المزدوج لنفس الطالب)
        $subscribedStudentIds = TransportSubscriber::pluck('student_id')->toArray();
        $students = Student::with('schoolClass')->whereNotIn('id', $subscribedStudentIds)->orderBy('full_name_ar')->get();
        
        $routes = TransportRoute::with('vehicles')->orderBy('name')->get();
        $vehicles = TransportVehicle::orderBy('plate_number')->get();

        return view('admin.transport.subscribers.create', compact('students', 'routes', 'vehicles'));
    }

    /**
     * حفظ اشتراك الطالب في قاعدة البيانات.
     * يتحقق النظام من عدم تجاوز عدد المشتركين لسعة الحافلة المحددة.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id|unique:transport_subscribers,student_id',
            'route_id' => 'required|exists:transport_routes,id',
            'vehicle_id' => 'nullable|exists:transport_vehicles,id',
            'subscription_type' => 'required|in:two_way,one_way',
        ]);

        if ($request->vehicle_id) {
            $vehicle = TransportVehicle::findOrFail($request->vehicle_id);
            if ($vehicle->subscribers()->count() >= $vehicle->capacity) {
                return redirect()->back()->withInput()->with('error', __('The selected vehicle is full. Please choose another vehicle.'));
            }
        }

        TransportSubscriber::create($validated);

        return redirect()->route('admin.transport-subscribers.index')->with('success', __('Student subscribed to transport successfully.'));
    }

    /**
     * عرض نموذج تعديل اشتراك طالب (مثل تغيير مسار الحافلة أو نوع الاشتراك).
     */
    public function edit(TransportSubscriber $transportSubscriber)
    {
        $transportSubscriber->load('student');
        $routes = TransportRoute::with('vehicles')->orderBy('name')->get();
        $vehicles = TransportVehicle::orderBy('plate_number')->get();

        return view('admin.transport.subscribers.edit', compact('transportSubscriber', 'routes', 'vehicles'));
    }

    /**
     * تحديث بيانات اشتراك الطالب مع التحقق المستمر من سعة الحافلة الجديدة.
     */
    public function update(Request $request, TransportSubscriber $transportSubscriber)
    {
        $validated = $request->validate([
            'route_id' => 'required|exists:transport_routes,id',
            'vehicle_id' => 'nullable|exists:transport_vehicles,id',
            'subscription_type' => 'required|in:two_way,one_way',
        ]);

        if ($request->vehicle_id && $request->vehicle_id != $transportSubscriber->vehicle_id) {
            $vehicle = TransportVehicle::findOrFail($request->vehicle_id);
            if ($vehicle->subscribers()->count() >= $vehicle->capacity) {
                return redirect()->back()->withInput()->with('error', __('The selected vehicle is full. Please choose another vehicle.'));
            }
        }

        $transportSubscriber->update($validated);

        return redirect()->route('admin.transport-subscribers.index')->with('success', __('Transport subscription updated successfully.'));
    }

    /**
     * إلغاء اشتراك طالب من خدمة النقل المدرسي وحذف السجل.
     */
    public function destroy(TransportSubscriber $transportSubscriber)
    {
        $transportSubscriber->delete();
        return redirect()->route('admin.transport-subscribers.index')->with('success', __('Transport subscription cancelled successfully.'));
    }

    /**
     * نقطة نهاية (API) تُستخدم بواسطة AJAX في الواجهة الأمامية (JavaScript).
     * تجلب قائمة الحافلات المتاحة في مسار محدد وتعرض حالتها (ممتلئة أم لا).
     */
    public function getVehiclesByRoute(Request $request)
    {
        if (!$request->route_id) {
            return response()->json([]);
        }

        $vehicles = TransportVehicle::where('route_id', $request->route_id)
            ->withCount('subscribers')
            ->get()
            ->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'text' => $vehicle->plate_number . ' (' . $vehicle->subscribers_count . '/' . $vehicle->capacity . ')',
                    'is_full' => $vehicle->subscribers_count >= $vehicle->capacity
                ];
            });

        return response()->json($vehicles);
    }
}
