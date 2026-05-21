<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Application;

class MateriController extends Controller
{
    // ========== ДЛЯ АДМИНА (управление материалами) ==========
    public function index()   
    {
        return view('admin.datamateri.index', [
            'app' => Application::all(),
            'materis' => Materi::latest()->paginate(10),
            'title' => 'Управление материалами'
            ]);
    }

    // Добавление материала (админ)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255|string',
            'content' => 'required|string',
            'category' => 'required|in:materi,praktik,teori',
        ]);

        Materi::create($validatedData);
        return back()->with('addMateriSuccess', 'Материал успешно добавлен!');
    }
    
    // Обновление материала (админ)
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'titleEdit' => 'required|max:255|string',
            'contentEdit' => 'required|string',
            'categoryEdit' => 'required|in:materi,praktik,teori',
        ]);

        Materi::where('id', decrypt($request->codeMateri))->update([
            'title' => $validatedData['titleEdit'],
            'content' => $validatedData['contentEdit'],
            'category' => $validatedData['categoryEdit'],
        ]);

        return back()->with('editMateriSuccess', 'Материал успешно обновлён!');
    }

    // Удаление материала (админ)
    public function destroy(Request $request)
    {
        Materi::destroy(decrypt($request->codeMateri));
        return back()->with('deleteMateriSuccess', 'Материал успешно удалён!');
    }

    // Поиск материалов в админке
    public function search()
    {
        if (request('q') === null) {
            return redirect('/admin/data-materi');
            exit;
        }

        return view('admin.datamateri.search', [
            'app' => Application::all(),
            'title' => 'Управление материалами',
            'materis' => Materi::latest()->searching(request('q'))->paginate(10)
        ]);
    }


    // ========== ДЛЯ ПОЛЬЗОВАТЕЛЯ (просмотр материалов) ==========
    
    // Главная страница - выбор категории (Теория, Практика, Материалы)
    public function userIndex()
    {
        return view('materi.index', [
            'app' => Application::all(),
            'title' => 'Обучение'
        ]);
    }
    
    // Список теории
    public function teori()
    {
        $teori = Materi::where('category', 'teori')->latest()->get();
        return view('materi.teori', [
            'app' => Application::all(),
            'teori' => $teori,
            'title' => 'Теория'
        ]);
    }
    
    // Список материалов
    public function materi()
    {
        $materi = Materi::where('category', 'materi')->latest()->get();
        return view('materi.materi', [
            'app' => Application::all(),
            'materi' => $materi,
            'title' => 'Материалы'
        ]);
    }
    
    // Список практики
    public function praktik()
    {
        $praktik = Materi::where('category', 'praktik')->latest()->get();
        return view('materi.praktik', [
            'app' => Application::all(),
            'praktik' => $praktik,
            'title' => 'Практика'
        ]);
    }
    
    // Детальный просмотр материала
    public function show($category, $id)
    {
        $materi = Materi::findOrFail($id);
        return view('materi.show', [
            'app' => Application::all(),
            'materi' => $materi,
            'category' => $category,
            'title' => $materi->title
        ]);
    }
}