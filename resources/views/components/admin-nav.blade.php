@props(['active' => ''])

@php
$items = [
    'dashboard' => ['label' => 'Trang chủ', 'route' => 'admin.dashboard'],
    'employees' => ['label' => 'Người dùng', 'route' => 'admin.employees.index'],
    'annual-records' => ['label' => 'Thi đua – Khen thưởng', 'route' => 'admin.annual-records.index'],
    'notifications' => ['label' => 'Thông báo', 'route' => 'notifications.index'],
];
@endphp

<div class="flex flex-wrap gap-2 mb-6">
    @foreach ($items as $key => $item)
        <a href="{{ route($item['route']) }}"
           class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                  {{ $active === $key ? 'bg-indigo-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</div>
