<!--
    التخطيط الرئيسي للتطبيق (App Layout)
    يشمل الشريط الجانبي، شريط التنقل العلوي (تبديل اللغة، الوضع الداكن، الإشعارات، الملف الشخصي)،
    منطقة المحتوى الرئيسية، والتذييل. يتضمن أيضاً نظام الإشعارات ونظام الطباعة المدمج.
-->
@include('layouts.header')

    @php
        $frontSettings = \App\Models\FrontSetting::all()->keyBy('key');
        $heroImage = isset($frontSettings['hero_image']) && $frontSettings['hero_image']->value ? asset($frontSettings['hero_image']->value) : asset('assets/images/school_moody_building.png');
    @endphp

    <!-- Fixed Glassmorphism Background -->
    <div class="fixed-dashboard-bg">
        <img src="{{ $heroImage }}" alt="Dashboard Background">
    </div>

    @include('layouts.sidebar')

    <!-- Main Content -->
    <div class="main-content" style="overflow-x: hidden; max-width: 100vw;">
        <!-- Top Header (Navbar) -->
        <header class="top-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" onclick="toggleSidebar()" title="{{ __('إظهار/إخفاء القائمة') }} (Ctrl+Shift+S)" aria-label="{{ __('إظهار/إخفاء القائمة') }}"><i class="fas fa-bars"></i></button>
                <h2>@yield('header', __('لوحة التحكم'))</h2>
            </div>
            <div class="header-right" style="display: flex; align-items: center; gap: 10px;">
                {{-- اللغة: عربي / إنجليزي --}}
                <div class="lang-switcher" style="display: flex; align-items: center; gap: 2px;">
                    <a href="{{ route('lang.switch', 'ar') }}" class="lang-link {{ app()->getLocale() == 'ar' ? 'active' : '' }}" title="العربية">عربي</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="lang-link {{ app()->getLocale() == 'en' ? 'active' : '' }}" title="English">EN</a>
                </div>
                {{-- تبديل الوضع الداكن --}}
                <button class="dark-mode-toggle" id="dark-mode-toggle" onclick="toggleDarkMode()" title="{{ __('الوضع الداكن') }}">
                    <i class="fas fa-moon" id="dark-mode-icon" style="font-size: 1.1rem;"></i>
                </button>
                {{-- الإشعارات --}}
                <div class="notification-wrapper" id="notification-wrapper">
                    <div class="notification-bell" id="notification-bell" title="{{ __('الإشعارات') }}" onclick="toggleNotifications()">
                        <i class="fas fa-bell" style="font-size: 1.1rem;"></i>
                    </div>
                    <span class="notification-badge" id="notification-badge" style="display: none;">0</span>
                    <div class="notification-dropdown" id="notification-dropdown" style="display: none;">
                        <div class="notification-header" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; border-bottom: 1px solid var(--border-color, #e2e8f0);">
                            <strong style="font-size: 0.85rem;">{{ __('الإشعارات') }}</strong>
                            <button onclick="markAllRead()" style="background: none; border: none; color: var(--primary-color, #6366f1); font-size: 0.75rem; cursor: pointer;">{{ __('قراءة الكل') }}</button>
                        </div>
                        <div id="notification-list" class="notification-list" style="max-height: 320px; overflow-y: auto;">
                            <div class="notification-empty" style="text-align: center; padding: 30px 16px; color: var(--text-muted, #94a3b8);">
                                <i class="fas fa-bell-slash" style="font-size: 1.5rem; margin-bottom: 8px;"></i>
                                <p style="font-size: 0.82rem;">{{ __('لا إشعارات جديدة') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- قائمة المستخدم: الملف الشخصي والاسم --}}
                <div class="header-user-menu">
                    <a href="{{ route('profile.edit') }}" class="header-user-link" title="{{ __('ملفي الشخصي') }}">
                        <div class="header-user-avatar">
                            {{ mb_strtoupper(mb_substr(Auth::user()->{'full_name_'.app()->getLocale()} ?? Auth::user()->name ?? 'G', 0, 1)) }}
                        </div>
                        <span class="header-user-name">{{ Auth::user()->{'full_name_'.app()->getLocale()} ?? Auth::user()->name ?? 'Guest' }}</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="content-body" style="overflow-x: hidden; max-width: 100%;">
            @if (session('success'))
                <div class="toast-notification toast-success" onclick="this.remove()">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                    <button class="toast-close">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="toast-notification toast-danger" onclick="this.remove()">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                    <button class="toast-close">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('جميع الحقوق محفوظة') }}.</p>
            <p class="footer-credit">{{ __('طور بواسطة') }} <a href="https://www.facebook.com/share/1HSmKYfVZT/" target="_blank" style="color: inherit; text-decoration: none;"><strong>محمد أمين الجراش</strong></a> <a href="https://www.facebook.com/share/1HSmKYfVZT/" target="_blank" style="color: #1877f2; margin-inline-start: 6px;"><i class="fab fa-facebook"></i></a> <a href="tel:+967736023588" style="color: inherit; margin-inline-start: 4px;"><i class="fas fa-phone" style="font-size: 0.75rem;"></i></a></p>
        </footer>
    </div>

</div> <!-- End Wrapper -->

<script src="{{ asset('assets/js/sidebar-keyboard.js') }}"></script>

<script>
// ═══ Notification System ═══
// عنوان API الإشعارات — يُولّد من Laravel لضمان صحة المسار
const NOTIFICATION_API = "{{ url('/api/v1/notifications') }}";

function toggleNotifications() {
    const dd = document.getElementById('notification-dropdown');
    dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
    if (dd.style.display === 'block') fetchNotifications();
}

document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notification-wrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        document.getElementById('notification-dropdown').style.display = 'none';
    }
});

function fetchNotifications() {
    fetch(NOTIFICATION_API, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const list = document.getElementById('notification-list');
        const badge = document.getElementById('notification-badge');
        const items = data.data || [];
        const unread = data.unread_count ?? items.filter(n => !n.is_read).length;

        badge.textContent = unread;
        badge.style.display = unread > 0 ? 'flex' : 'none';

        if (items.length === 0) {
            list.innerHTML = '<div style="text-align:center;padding:30px 16px;color:var(--text-muted,#94a3b8)"><i class="fas fa-bell-slash" style="font-size:1.5rem;margin-bottom:8px"></i><p style="font-size:0.82rem">{{ __("لا إشعارات") }}</p></div>';
            return;
        }

        list.innerHTML = items.map(n => {
            const isUnread = !n.is_read;
            const bg = isUnread ? 'rgba(99,102,241,0.06)' : 'transparent';
            const dot = isUnread ? '<span style="width:8px;height:8px;border-radius:50%;background:#6366f1;flex-shrink:0"></span>' : '';
            const title = n.title || n.message || '{{ __("إشعار جديد") }}';
            const time = new Date(n.created_at).toLocaleDateString('ar-EG', {month:'short', day:'numeric', hour:'2-digit', minute:'2-digit'});
            // أيقونة حسب نوع الإشعار
            const typeIcons = {success: 'fa-check-circle', warning: 'fa-exclamation-triangle', danger: 'fa-times-circle', info: 'fa-info-circle'};
            const typeColors = {success: '#10b981', warning: '#f59e0b', danger: '#ef4444', info: '#3b82f6'};
            const icon = typeIcons[n.type] || 'fa-bell';
            const iconColor = typeColors[n.type] || '#6366f1';
            
            // Determine action URL
            let actionUrl = n.action_url;
            if (!actionUrl) {
                // If it's a message, go to messages page. Otherwise default to notifications page.
                actionUrl = (n.type === 'message' || String(title).includes('رسالة')) 
                    ? '{{ route("messages.index") }}' 
                    : '{{ url("/notifications") }}';
            }
            
            return `<div style="display:flex;gap:10px;align-items:center;padding:10px 14px;border-bottom:1px solid var(--border-color,#e2e8f0);background:${bg};transition:background 0.2s;position:relative;" class="notification-item-hover">
                <div onclick="handleNotificationClick('${n.id}', '${actionUrl}')" style="display:flex;gap:10px;align-items:center;flex:1;cursor:pointer;">
                    ${dot}
                    <i class="fas ${icon}" style="color:${iconColor};font-size:0.9rem;flex-shrink:0"></i>
                    <div style="flex:1;min-width:0"><p style="font-size:0.82rem;margin:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${title}</p><small style="color:var(--text-muted,#94a3b8);font-size:0.72rem">${time}</small></div>
                </div>
                <button onclick="deleteNotification(event, '${n.id}')" title="{{ __('حذف الإشعار') }}" style="background:none;border:none;color:#ef4444;font-size:0.8rem;cursor:pointer;padding:4px;opacity:0.6;transition:opacity 0.2s;" class="delete-notif-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>`;
        }).join('');
    })
    .catch(() => {});
}

function handleNotificationClick(id, url) {
    // Mark as read in the background, then navigate
    fetch(NOTIFICATION_API + '/' + id + '/read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).finally(() => {
        window.location.href = url;
    });
}

function deleteNotification(event, id) {
    event.stopPropagation();
    if (!confirm('{{ __("هل أنت متأكد من حذف هذا الإشعار؟") }}')) return;
    
    // Optimistically remove the element from DOM
    const item = event.target.closest('.notification-item-hover');
    if (item) item.remove();
    
    fetch(NOTIFICATION_API + '/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).then(() => {
        // Refresh silently to update badge count safely
        fetchNotificationsSilently();
    });
}

function fetchNotificationsSilently() {
    fetch(NOTIFICATION_API, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notification-badge');
        const items = data.data || [];
        const unread = data.unread_count ?? items.filter(n => !n.is_read).length;
        badge.textContent = unread;
        badge.style.display = unread > 0 ? 'flex' : 'none';
        
        if (items.length === 0) {
            document.getElementById('notification-list').innerHTML = '<div style="text-align:center;padding:30px 16px;color:var(--text-muted,#94a3b8)"><i class="fas fa-bell-slash" style="font-size:1.5rem;margin-bottom:8px"></i><p style="font-size:0.82rem">{{ __("لا إشعارات") }}</p></div>';
        }
    }).catch(() => {});
}

function markRead(id) {
    fetch(NOTIFICATION_API + '/' + id + '/read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).then(() => fetchNotifications());
}

function markAllRead() {
    fetch(NOTIFICATION_API + '/mark-read', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    }).then(() => fetchNotifications());
}

// تحديث تلقائي (Fallback) لمسح الإشعارات المتعثرة كل 5 دقائق
setInterval(function() {
    fetch(NOTIFICATION_API, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notification-badge');
        const unread = data.unread_count ?? (data.data || []).filter(n => !n.is_read).length;
        badge.textContent = unread;
        badge.style.display = unread > 0 ? 'flex' : 'none';
    }).catch(() => {});
}, 300000);

// --- Real-time Notifications via Laravel Echo & Reverb ---
@if(auth()->check())
document.addEventListener('DOMContentLoaded', function() {
    if (window.Echo) {
        window.Echo.private('App.Models.User.{{ auth()->id() }}')
            .listen('SchoolNotificationSent', (e) => {
                // تحديث قائمة الإشعارات فور وصول الحدث
                fetchNotifications();
                
                // إظهار إشعار Toast منبثق
                const toast = document.createElement('div');
                toast.className = 'toast-notification toast-info';
                toast.innerHTML = `<i class="fas fa-bell"></i> <span>${e.title || 'إشعار جديد'}</span> <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>`;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 5000);
            });
    }
});
@endif

// ═══ Inline Print System (Fetch + document.write) ═══
function inlinePrint(url) {
    // Show loading cursor
    document.body.style.cursor = 'wait';

    // Use fetch() to download the print HTML from the server
    fetch(url, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) {
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.text();
    })
    .then(function(html) {
        // Remove any existing print iframe
        var oldFrame = document.getElementById('print-iframe');
        if (oldFrame) oldFrame.remove();

        // Create a new blank iframe (same-origin by default)
        var iframe = document.createElement('iframe');
        iframe.id = 'print-iframe';
        iframe.style.position = 'fixed';
        iframe.style.top = '-10000px';
        iframe.style.left = '-10000px';
        iframe.style.width = '1px';
        iframe.style.height = '1px';
        iframe.style.border = '0';
        document.body.appendChild(iframe);

        // Strip any window.print() / window.close() scripts from the child HTML
        // to prevent double-printing. The parent will handle the print call.
        html = html.replace(/<script[\s\S]*?<\/script>/gi, '');

        // Write the HTML directly into the iframe (guaranteed same-origin)
        var doc = iframe.contentDocument || iframe.contentWindow.document;
        doc.open();
        doc.write(html);
        doc.close();

        // Wait for content to render, then print
        setTimeout(function() {
            document.body.style.cursor = 'default';
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch(e) {
                console.error('Print error:', e);
            }
        }, 600);
    })
    .catch(function(err) {
        document.body.style.cursor = 'default';
        console.error('Fetch print error:', err);
        alert('حدث خطأ أثناء تحميل محتوى الطباعة. الرجاء المحاولة مرة أخرى.');
    });
}

// تحميل أولي عند فتح الصفحة
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        fetch(NOTIFICATION_API, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('notification-badge');
            const unread = data.unread_count ?? (data.data || []).filter(n => !n.is_read).length;
            badge.textContent = unread;
            badge.style.display = unread > 0 ? 'flex' : 'none';
        }).catch(() => {});
    }, 1000);
});

</script>

</body>
</html>

