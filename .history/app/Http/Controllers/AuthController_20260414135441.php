public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:8',
    ], [
        'email.required'    => 'Email wajib diisi!',
        'email.email'       => 'Format email tidak valid!',
        'password.required' => 'Password wajib diisi!',
        'password.min'      => 'Password minimal 8 karakter!',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate(); // ← penting untuk keamanan

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Berhasil Login Sebagai Admin');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil Login Sebagai User');
    }

    return back()->with('failed', 'Ups! Email atau password kamu salah 😅');
}

public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:50',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:8',
    ], [
        'name.required'        => 'Nama wajib diisi!',
        'name.string'          => 'Nama harus berupa string!',
        'name.max'             => 'Nama maksimal 50 karakter!',
        'email.required'       => 'Email wajib diisi!',
        'email.email'          => 'Format email tidak valid!',
        'email.unique'         => 'Email sudah terdaftar!',
        'password.required'    => 'Password wajib diisi!',
        'password.confirmed'   => 'Konfirmasi password tidak cocok!',
        'password.min'         => 'Password minimal 8 karakter!',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'role'     => 'user', // register selalu jadi user
        'password' => bcrypt($request->password),
    ]);

    Auth::login($user);

    return redirect()->route('dashboard')->with('success', 'Berhasil Mendaftar');
}