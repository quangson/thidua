<x-adminlte-layout title="Thông báo hệ thống">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted small">
            Thông báo về thi đua, xếp loại và cập nhật hồ sơ cá nhân của bạn
        </div>
        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-check-double mr-1"></i> Đánh dấu tất cả đã đọc
            </button>
        </form>
    </div>

    @forelse ($notifications as $notification)
        <div class="card mb-3 {{ $notification->read_at ? '' : 'border-primary shadow-sm' }}" style="transition: all 0.2s ease;">
            <div class="card-body py-3 px-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="user-avatar-circle {{ $notification->read_at ? 'bg-light text-muted' : '' }}" style="width: 40px; height: 40px; font-size: 16px; flex-shrink: 0;">
                        <i class="fas {{ $notification->read_at ? 'fa-bell text-secondary' : 'fa-bell text-white' }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">
                                <i class="far fa-calendar-alt mr-1"></i> Năm {{ $notification->data['nam'] ?? '—' }} · {{ $notification->created_at->format('d/m/Y H:i') }}
                            </span>
                            @unless ($notification->read_at)
                                <span class="badge badge-primary px-2 py-1 font-weight-bold">Mới</span>
                            @endunless
                        </div>
                        <p class="mb-0 text-dark font-weight-500">{{ $notification->data['message'] ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="far fa-bell-slash fa-3x mb-3 text-muted" style="opacity: 0.5;"></i>
                <div class="font-weight-bold">Chưa có thông báo nào</div>
                <div class="small">Các thông báo mới về thi đua sẽ xuất hiện tại đây.</div>
            </div>
        </div>
    @endforelse

    <div class="mt-3">{{ $notifications->links() }}</div>
</x-adminlte-layout>
