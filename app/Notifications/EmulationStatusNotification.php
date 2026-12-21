<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Thông báo trong hệ thống gửi cho từng nhân viên khi có thay đổi về tình
 * trạng danh hiệu thi đua của họ (đạt/chưa đạt, cần thêm gì, đã đủ điều
 * kiện đề xuất Bằng khen...). Hiển thị tại trang "Thông báo" của nhân viên.
 */
class EmulationStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly int $nam,
        private readonly string $message,
    ) {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'nam' => $this->nam,
            'message' => $this->message,
        ];
    }
}
