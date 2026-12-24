<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Models\User;
use App\Support\BusinessDay;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StaffAttendanceController extends Controller
{
    use InteractsWithStaff;

    public function checkIn(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $today = BusinessDay::today();
        $existing = StaffAttendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existing && $existing->check_in_at) {
            return $this->fail('You have already checked in today.', 422);
        }

        $status = 'present';
        if ($user->shift_start_time) {
            $shiftStart = Carbon::parse($today.' '.$user->shift_start_time, BusinessDay::TZ);
            if ($shiftStart->hour < BusinessDay::STARTS_AT) {
                $shiftStart->addDay();
            }
            if (now()->greaterThan($shiftStart->copy()->addMinutes(15))) {
                $status = 'late';
            }
        }

        $attendance = StaffAttendance::updateOrCreate(
            ['user_id' => $user->id, 'attendance_date' => $today],
            [
                'restaurant_id' => $user->restaurant_id,
                'branch_id' => $user->branch_id,
                'check_in_at' => now(),
                'check_in_latitude' => $data['latitude'] ?? null,
                'check_in_longitude' => $data['longitude'] ?? null,
                'status' => $status,
                'source' => 'app',
                'note' => $data['note'] ?? null,
            ]
        );

        return $this->ok($this->formatAttendance($attendance->load('user')));
    }

    public function checkOut(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $attendance = StaffAttendance::where('user_id', $user->id)->latest('check_in_at')->first();
        if ($attendance?->check_out_at && $attendance->attendance_date->toDateString() === BusinessDay::today()) {
            return $this->fail('You have already checked out today.', 422);
        }
        $attendance = StaffAttendance::onDuty()->where('user_id', $user->id)->latest('check_in_at')->first();
        if (! $attendance) {
            return $this->fail('You have not checked in today.', 422);
        }

        $attendance->forceFill([
            'check_out_at' => now(),
            'check_out_latitude' => $data['latitude'] ?? null,
            'check_out_longitude' => $data['longitude'] ?? null,
            'note' => $data['note'] ?? $attendance->note,
        ])->save();

        return $this->ok($this->formatAttendance($attendance->fresh('user')));
    }

    public function presentNow(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [
            ...self::MANAGER_ROLES,
            'branch-kitchen',
            'branch-cashier',
        ]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $records = $this->scopeBranchQuery(StaffAttendance::query(), $user)
            ->with('user.roles')
            ->onDuty()
            ->orderBy('check_in_at')
            ->get();

        $grouped = [];
        foreach ($records as $record) {
            $role = $record->user?->getRoleNames()->first() ?? 'staff';
            $grouped[$role][] = $this->formatAttendance($record);
        }

        return $this->ok([
            'total_present' => $records->count(),
            'by_role' => $grouped,
            'records' => $records->map(fn ($r) => $this->formatAttendance($r))->values(),
        ]);
    }

    public function myAttendance(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = $request->query('month') ?: substr(BusinessDay::today(), 0, 7);
        $start = Carbon::parse($month.'-01');
        $end = $start->copy()->endOfMonth();

        $records = StaffAttendance::where('user_id', $user->id)
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('attendance_date')
            ->get();

        // Someone still on last night's shift sees that shift, so they can check out.
        $today = $records->first(fn ($r) => $r->attendance_date->toDateString() === BusinessDay::today())
            ?? StaffAttendance::onDuty()->where('user_id', $user->id)->latest('check_in_at')->first();

        return $this->ok([
            'month' => $month,
            'today' => $today ? $this->formatAttendance($today) : null,
            'summary' => $this->summarizeUser($user, $records),
            'records' => $records->map(fn ($r) => $this->formatAttendance($r))->values(),
        ]);
    }

    public function report(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = $request->query('month') ?: substr(BusinessDay::today(), 0, 7);
        $start = Carbon::parse($month.'-01');
        $end = $start->copy()->endOfMonth();

        $staff = $this->scopeBranchQuery(User::withRole(self::STAFF_ROLES), $user)
            ->with('roles')
            ->orderBy('name')
            ->get();

        $attendances = StaffAttendance::whereIn('user_id', $staff->pluck('id'))
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy('user_id');

        $rows = $staff->map(function (User $member) use ($attendances) {
            $records = $attendances->get($member->id, collect());
            $summary = $this->summarizeUser($member, $records);

            return array_merge([
                'user_id' => $member->id,
                'name' => $member->name,
                'role' => $member->getRoleNames()->first(),
                'salary_type' => $member->salary_type ?? 'monthly',
                'salary_amount' => (float) ($member->salary_amount ?? 0),
            ], $summary);
        })->values();

        return $this->ok([
            'month' => $month,
            'staff' => $rows,
        ]);
    }

    public function correct(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'status' => ['required', 'in:present,late,half_day,absent,leave,auto_closed'],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date'],
            'note' => ['required', 'string', 'max:255'],
        ]);

        $attendance = $this->scopeBranchQuery(StaffAttendance::query(), $user)->find($id);
        if (! $attendance) {
            return $this->fail('Attendance record not found', 404);
        }

        $in = isset($data['check_in_at']) ? Carbon::parse($data['check_in_at']) : $attendance->check_in_at;
        $out = isset($data['check_out_at']) ? Carbon::parse($data['check_out_at']) : $attendance->check_out_at;
        if ($in && $out && ($out->lte($in) || $in->diffInHours($out) > 24)) {
            return $this->fail('Check-out has to be after check-in, within 24 hours.', 422);
        }

        $attendance->forceFill([
            'status' => $data['status'],
            'check_in_at' => $in,
            'check_out_at' => $out,
            'source' => 'admin_manual',
            'note' => $data['note'],
        ])->save();

        return $this->ok($this->formatAttendance($attendance->fresh('user')));
    }

    private function summarizeUser(User $user, $records): array
    {
        $presentDays = $records->whereIn('status', ['present', 'late', 'auto_closed'])->count();
        $halfDays = $records->where('status', 'half_day')->count();
        $lateDays = $records->where('status', 'late')->count();
        $absentDays = $records->where('status', 'absent')->count();

        $totalMinutes = $records->sum(function ($r) {
            if ($r->check_in_at && $r->check_out_at) {
                return max(0, $r->check_in_at->diffInMinutes($r->check_out_at));
            }

            return 0;
        });
        $totalHours = round($totalMinutes / 60, 2);

        $salaryType = $user->salary_type ?? 'monthly';
        $salaryAmount = (float) ($user->salary_amount ?? 0);
        $payable = match ($salaryType) {
            'daily' => round(($presentDays + ($halfDays * 0.5)) * $salaryAmount, 2),
            'hourly' => round($totalHours * $salaryAmount, 2),
            default => round((($presentDays + ($halfDays * 0.5)) / 30) * $salaryAmount, 2),
        };

        return [
            'present_days' => $presentDays,
            'half_days' => $halfDays,
            'late_days' => $lateDays,
            'absent_days' => $absentDays,
            'total_hours' => $totalHours,
            'estimated_payable' => $payable,
        ];
    }

    private function formatAttendance(StaffAttendance $a): array
    {
        return [
            'id' => $a->id,
            'user_id' => $a->user_id,
            'user_name' => $a->user?->name,
            'role' => $a->user?->getRoleNames()->first(),
            'branch_id' => $a->branch_id,
            'attendance_date' => $a->attendance_date?->toDateString(),
            'check_in_at' => $a->check_in_at?->toIso8601String(),
            'check_out_at' => $a->check_out_at?->toIso8601String(),
            'status' => $a->status,
            'source' => $a->source,
            'note' => $a->note,
        ];
    }
}
