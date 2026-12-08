<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $role = in_array($request->input('role'), ['customer', 'admin'], true) ? $request->input('role') : null;
        $status = in_array($request->input('status'), ['active', 'blocked'], true) ? $request->input('status') : null;
        $users = User::query()
            ->withCount(['orders' => fn ($o) => $o->where('order_status', '!=', 'cancelled')])
            ->withSum(['orders as spent' => fn ($o) => $o->where('order_status', '!=', 'cancelled')], 'grand_total')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('full_name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->when($role, fn ($w) => $w->where('role', $role))
            ->when($status, fn ($w) => $w->where('status', $status))
            ->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role', 'status'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['customer', 'admin'])],
            'status' => ['required', Rule::in(['active', 'blocked'])],
        ]);
        if ($user->id === $request->user()->id && ($data['role'] !== 'admin' || $data['status'] !== 'active')) {
            return back()->with('toast_error', 'Bạn không thể tự khoá hoặc bỏ quyền quản trị của chính mình.');
        }
        $user->update($data);

        return back()->with('toast', 'Đã cập nhật '.$user->full_name.'.');
    }
}
