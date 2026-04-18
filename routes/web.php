<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\DashboardController;

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{post}', [PostController::class, 'show']);
Route::post('/posts/{post}/like', [PostController::class, 'like']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);
Route::patch('/admin/comments/{comment}/approve', [CommentController::class, 'approve']);

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ======================
// HOME
// ======================
Route::get('/', function () {
    return redirect('/posts');
});

// ======================
// POST CRUD
// ======================
Route::resource('posts', PostController::class);

// ======================
// COMMENT (INI YANG PENTING 🔥)
// ======================
Route::post('/comments', [CommentController::class, 'store']);
Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
Route::post('/comments/{id}/approve', [CommentController::class, 'approve']);

// ======================
// ADMIN KOMENTAR
// ======================
Route::get('/admin/comments', function () {
    $comments = \App\Models\Comment::latest()->get();
    return view('admin.comments', compact('comments'));
});

// ======================
// REGISTER
// ======================
Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (Request $request) {

    $data = $request->validate([
        'name' => 'required|min:3|max:100',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password'])
    ]);

    return redirect('/login')->with('success', 'Akun berhasil dibuat');
});

// ======================
// LOGIN
// ======================
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        session([
            'login' => true,
            'user' => $user->name
        ]);
        return redirect('/posts');
    }

    return back()->with('error', 'Email atau password salah');
});

// ======================
// LOGOUT
// ======================
Route::get('/logout', function () {
    session()->flush();
    return redirect('/login');
});

// ======================
// CONTACT
// ======================
Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function (Request $request) {

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'subject' => 'required|min:5|max:100',
        'message' => 'required|min:10',
    ]);

    return back()->with('success', 'Pesan berhasil dikirim!');
});