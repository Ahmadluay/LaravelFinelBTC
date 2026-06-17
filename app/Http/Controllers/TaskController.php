<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function dashboard()
{
    $totalTasks = Task::count();
    $completedTasks = Task::where('status', 'مكتملة')->count();
    $pendingTasks = Task::where('status', 'معلقة')->count();
    $trashedTasks = Task::onlyTrashed()->count();

    $completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

    $categoriesWithCount = Category::withCount('tasks')->get();

    $recentTasks = Task::with(['category', 'user'])->latest()->take(5)->get();

    return view('dashboard', compact(
        'totalTasks',
        'completedTasks',
        'pendingTasks',
        'trashedTasks',
        'completionPercentage',
        'categoriesWithCount',
        'recentTasks'
    ));
}

    public function index()
    {
        $tasks = Task::with(['user', 'category'])->get();
        return view('back.index', compact('tasks'));
    }


    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'تم نقل المهمة إلى الأرشيف بنجاح.');
    }

    public function trashed()
    {
        $tasks = Task::onlyTrashed()->with(['user', 'category'])->get();
        return view('back.trashed', compact('tasks'));
    }

    public function restore(string $id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->restore();
        return redirect()->route('tasks.trashed')->with('success', 'تم استعادة المهمة بنجاح إلى القائمة النشطة.');
    }

    public function forceDelete(string $id)
    {
        $task = Task::onlyTrashed()->findOrFail($id);
        $task->forceDelete();
        return redirect()->route('tasks.trashed')->with('success', 'تم حذف المهمة نهائياً من قاعدة البيانات.');
    }
}
