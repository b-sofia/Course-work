<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Application;

class AdminPengaturanController extends Controller
{
  public function index()
  {
    return view('admin.setting.index', [
      'app' => Application::all(),
      'title' => 'Настройки'
    ]);
  }

  // верификация пользователя
  public function verify(Request $request)
  {
    $credentials = $request->validate([
      'usernameverify' => 'required',
      'password' => 'required',
    ]);

    $credentials['username'] = $credentials['usernameverify'];
    unset($credentials['usernameverify']);

    if (Auth::attempt($credentials)) {
      $request->session()->regenerate();
      return back()->with('statusverifysuccess', 'success');
      exit;
    }

    return back()->with('statusverifyfailed', 'failed');
  }

  // установка нового email
  public function setemail(Request $request)
  {
    $validatedData = $request->validate([
      'email' => 'required|email|unique:users,email,' . auth()->user()->id,
    ]);
    User::where('id', auth()->user()->id)
      ->update($validatedData);
    return redirect('/admin/pengaturan')->with('updateEmailUser', 'Email успешно обновлён!');
  }

  public function store(Request $request)
  {
    $rules = [
      'name' => 'required|string|max:100',
      'alamat' => 'Max:255',
      'gender' => 'in:Laki-Laki,Perempuan',
      'tanggal_lahir' => '',
      'image' => 'image|file|max:500|dimensions:ratio=1/1'
    ];

    if ($request->username != auth()->user()->username) {
      $rules['username'] = 'required|string|regex:/^[a-zA-Z0-9]+$/|min:5|max:50|unique:users';
    }

    $validatedData = $request->validate($rules, [
      'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->file('image')) {
    if ($request->oldImage && Storage::disk('public')->exists($request->oldImage)) {
        Storage::disk('public')->delete($request->oldImage);
    }
        $validatedData['image'] = $request->file('image')->store('profil-images', 'public');
    }

    User::where('id', auth()->user()->id)->update($validatedData);
    return back()->with('updateUserBerhasil', 'Фото профиля успешно обновлено!');
  }

  public function changepassword(Request $request)
  {
    $validatedData = $request->validate([
      'passwordLama' => 'required',
      'passwordBaru' => ['required', 'max:255', Password::min(8)->mixedCase()->letters()->numbers()->symbols(), 'confirmed']
    ]);

    if (Hash::check($validatedData['passwordLama'], auth()->user()->password)) {
      $hashPassword = bcrypt($validatedData['passwordBaru']);
      User::where('id', auth()->user()->id)
        ->update(['password' => $hashPassword]);
      return redirect('/admin/pengaturan')->with('passwordUpdateSuccess', 'Пароль успешно обновлён!');
      exit;
    } else {
      return redirect('/admin/pengaturan')->with('passwordLamaSalah', 'Неверный старый пароль!');
    }
  }

  public function updateapp(Request $request)
  {
    $rules = [
      'name_app' => 'required|string|max:255',
      'description_app' => 'Max:255',
      'logo' => 'image|file|max:500|dimensions:ratio=1/1'
    ];

    $validatedData = $request->validate($rules, [
      'logo.dimensions' => 'Изображение должно иметь соотношение сторон 1:1.',
    ]);

    if ($request->file('logo')) {
      $validatedData['logo'] = $request->file('logo')->store('logo-aplikasi');
    }
    Application::where('id', 1)->update($validatedData);
    return redirect('/admin/pengaturan')->with('updateAppBerhasil', 'Данные приложения успешно обновлены!');
  }
}
