<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    private const DEPARTMENTS = ['Information Technology', 'Marketing', 'Finance', 'Sales', 'Accounting'];
    private const POSITIONS = ['Teacher', 'Account', 'Finance', 'IT', 'Sale', 'marketer'];
    private const STATUSES = ['Active', 'Inactive', 'OnLeave'];

    public function index(Request $request)
    {
        $all = collect($this->staff());

        $search = strtolower((string) $request->query('search', ''));
        $department = (string) $request->query('department', '');
        $status = (string) $request->query('status', '');

        $rows = $all->filter(function ($s) use ($search, $department, $status) {
            $text = strtolower($s['name'] . ' ' . $s['email'] . ' ' . $s['staff_id']);

            return ($search === '' || str_contains($text, $search))
                && ($department === '' || $s['department'] === $department)
                && ($status === '' || $s['status'] === $status);
        })->values();

        // $hour = now('Asia/Phnom_Penh')->hour;
        $hour = now('Asia/Phnom_Penh')->hour;

        $greeting = match (true) {
            $hour >= 5 && $hour < 12  => 'Good morning',
            $hour >= 12 && $hour < 18 => 'Good afternoon',
            default                   => 'Good evening',
        };

        return view('dashboard', [
            'rows' => $rows,
            'total' => $all->count(),
            'active' => $all->where('status', 'Active')->count(),
            'inactive' => $all->where('status', 'Inactive')->count(),
            'onLeave' => $all->where('status', 'OnLeave')->count(),
            // 'greeting' => $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening'),
            'greeting' => $greeting,
            'departments' => self::DEPARTMENTS,
            'positions' => self::POSITIONS,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $staff = $this->staff();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'staff_id' => ['required', 'string', 'max:20', Rule::notIn(array_column($staff, 'staff_id'))],
            'email' => ['required', 'email', Rule::notIn(array_column($staff, 'email'))],
            'phone' => ['required', 'string', 'max:30'],
            'department' => ['required', Rule::in(self::DEPARTMENTS)],
            'position' => ['required', Rule::in(self::POSITIONS)],
            'join_date' => ['required', 'date'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ], [
            'staff_id.not_in' => 'This staff ID already exists.',
            'email.not_in' => 'This email already exists.',
        ]);

        $staff[] = $data;
        session(['added_staff' => $staff]);

        return redirect()->route('dashboard')->with('success', 'Staff member added.');
    }

    // No database: only the staff you add, kept in the session.
    private function staff(): array
    {
        return session('added_staff', []);
    }
}
