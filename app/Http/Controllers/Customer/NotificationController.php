<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($customerId);
        if (!Schema::hasTable('notifications')) {
            $notifications = new LengthAwarePaginator([], 0, 20, 1, [
                'path' => url()->current(),
                'query' => request()->query(),
            ]);
            return view('menu.customer.notifications', compact('notifications'))
                ->with('status', 'Notifications are not ready yet. Run migrations first.');
        }

        $notifications = $user->notifications()
            ->orderByRaw('read_at IS NULL DESC')
            ->latest()
            ->paginate(20);

        return view('menu.customer.notifications', compact('notifications'));
    }

    public function markRead(Request $request, string $notificationId): RedirectResponse|JsonResponse
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $user = User::findOrFail($customerId);
        if (!Schema::hasTable('notifications')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Notifications table is not available yet.'], 400);
            }
            return back()->with('status', 'Notifications table is not available yet.');
        }
        $notification = $user->notifications()->where('id', $notificationId)->firstOrFail();

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        }

        return back()->with('status', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse|JsonResponse
    {
        $customerId = session('customer_id');
        if (!$customerId) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        $user = User::findOrFail($customerId);
        if (!Schema::hasTable('notifications')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Notifications table is not available yet.'], 400);
            }
            return back()->with('status', 'Notifications table is not available yet.');
        }
        $user->unreadNotifications->markAsRead();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
            ]);
        }

        return back()->with('status', 'All notifications marked as read.');
    }
}
