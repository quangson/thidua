<?php

namespace App\Policies;

use App\Models\AnnualRecord;
use App\Models\User;

class AnnualRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // đã lọc theo quyền hạn ngay trong Controller/Route (admin.* vs employee.*)
    }

    public function view(User $user, AnnualRecord $record): bool
    {
        return $user->isAdmin() || $user->employee_id === $record->employee_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, AnnualRecord $record): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, AnnualRecord $record): bool
    {
        return $user->isAdmin();
    }
}
