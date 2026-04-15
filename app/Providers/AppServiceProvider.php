<?php

namespace App\Providers;

use App\Events\AttendanceRecorded;
use App\Events\GradeUpdated;
use App\Events\HomeworkAssigned;
use App\Events\LeaveRequestStatusChanged;
use App\Events\StudentEnrolled;
use App\Listeners\LogActivityOnEvent;
use App\Listeners\NotifyParentAboutAttendance;
use App\Listeners\NotifyParentAboutGrade;
use App\Listeners\SendStudentEnrollmentNotification;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use App\Observers\AttendanceObserver;
use App\Observers\StudentObserver;
use App\Observers\UserObserver;
use App\Services\AttendanceService;
use App\Services\GradeService;
use App\Services\NotificationService;
use App\Services\StudentService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Helpers\ArabicHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind service layer as singletons
        $this->app->singleton(StudentService::class);
        $this->app->singleton(AttendanceService::class);
        $this->app->singleton(GradeService::class);
        $this->app->singleton(NotificationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Observers
        User::observe(UserObserver::class);
        Student::observe(StudentObserver::class);
        Attendance::observe(AttendanceObserver::class);

        // Register Event → Listener mappings
        Event::listen(StudentEnrolled::class, SendStudentEnrollmentNotification::class);
        Event::listen(AttendanceRecorded::class, NotifyParentAboutAttendance::class);
        Event::listen(GradeUpdated::class, NotifyParentAboutGrade::class);

        // Implicit model policy discovery (Laravel auto-discovers App\Policies\{Model}Policy)
        Gate::guessPolicyNamesUsing(function (string $modelClass) {
            return 'App\\Policies\\' . class_basename($modelClass) . 'Policy';
        });

        // For browser printing, we do not need to reverse Arabic text
        Blade::directive('arfix', function ($expression) {
            return "<?php echo $expression; ?>";
        });
    }
}
