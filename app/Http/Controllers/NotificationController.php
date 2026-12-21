<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Trang "Thông báo" — mỗi tài khoản (admin lẫn nhân viên) xem thông báo trong
 * hệ thống gửi riêng cho mình (ví dụ: cảnh báo cần thêm gì để đạt danh hiệu
 * thi đua năm nay/năm sau).
 */
class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->paginate(20);

        return view('employee.notifications', compact('notifications'));
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
