<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $user1 = User::create([
            'name' => 'تامر علي',
            'email' => 'alyazorytamer@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'أحمد محمود',
            'email' => 'ahmed@example.com',
            'password' => Hash::make('password'),
        ]);

        $user3 = User::create([
            'name' => 'سارة حسن',
            'email' => 'sara@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. إنشاء 5 فئات متنوعة مع تحديد ألوان متوافقة مع Tailwind CSS
        $work = Category::create(['name' => 'العمل', 'color' => 'bg-blue-100 text-blue-800 border-blue-200']);
        $study = Category::create(['name' => 'الدراسة', 'color' => 'bg-green-100 text-green-800 border-green-200']);
        $health = Category::create(['name' => 'الصحة', 'color' => 'bg-red-100 text-red-800 border-red-200']);
        $personal = Category::create(['name' => 'شخصي', 'color' => 'bg-purple-100 text-purple-800 border-purple-200']);
        $shopping = Category::create(['name' => 'تسوق', 'color' => 'bg-yellow-100 text-yellow-800 border-yellow-200']);

        // 3. إنشاء 4 مهام افتراضية على الأقل (نشطة)
        Task::create([
            'user_id' => $user1->id,
            'category_id' => $work->id,
            'title' => 'إعداد التقرير المالي السنوي للشركة',
            'status' => 'معلقة'
        ]);

        Task::create([
            'user_id' => $user1->id,
            'category_id' => $study->id,
            'title' => 'مراجعة محاضرات هندسة البرمجيات المعمارية',
            'status' => 'مكتملة'
        ]);

        Task::create([
            'user_id' => $user2->id,
            'category_id' => $health->id,
            'title' => 'الفحص الطبي الدوري وجلسة الرياضة صباحاً',
            'status' => 'معلقة'
        ]);

        Task::create([
            'user_id' => $user3->id,
            'category_id' => $personal->id,
            'title' => 'تنظيم ملفات المشروع البرمجي الجديد وتسليمها',
            'status' => 'معلقة'
        ]);

        // 4. إنشاء مهمة محذوفة مؤقتاً لتظهر مباشرة في الأرشيف فور التشغيل
        $trashedTask = Task::create([
            'user_id' => $user1->id,
            'category_id' => $shopping->id,
            'title' => 'شراء مستلزمات المكتب وأجهزة الشبكة الافتراضية',
            'status' => 'معلقة'
        ]);
        $trashedTask->delete(); // تنفيذ الحذف المؤقت
    }
}
