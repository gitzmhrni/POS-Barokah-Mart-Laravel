<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index()
    {
        return view('master-data.user.index', ['users' => User::where('role', 'kasir')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return view('master-data.form', ['record' => new User, 'resource' => 'users', 'title' => 'Kasir']);
    }

    public function edit(User $user)
    {
        abort_unless($user->role === 'kasir', 404);

        return view('master-data.form', ['record' => $user, 'resource' => 'users', 'title' => 'Kasir']);
    }

    public function store(Request $request)
    {
        return $this->save($request, new User);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->role === 'kasir', 404);

        return $this->save($request, $user);
    }

    private function save(Request $request, User $user)
    {
        $email = Rule::unique('users');
        if ($user->exists) {
            $email->ignore($user);
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:254', $email],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8', 'max:72'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->fill($data)->forceFill(['role' => 'kasir'])->save();

        return to_route('users.index')->with('status', 'Akun kasir disimpan.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'kasir', 404);

        try {
            $user->delete();
        } catch (QueryException $exception) {
            if (! $user->transactions()->exists()) {
                throw $exception;
            }

            return back()->withErrors(['user' => 'Akun kasir memiliki riwayat transaksi.']);
        }

        return back()->with('status', 'Akun kasir dihapus.');
    }
}
