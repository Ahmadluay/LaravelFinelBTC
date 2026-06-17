<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('أنشطة المهام الحالية') }}
            </h2>
            <!-- زر الانتقال للأرشيف أعلى الصفحة -->
            <a href="{{ route('tasks.trashed') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 active:bg-amber-900 focus:outline-none focus:border-amber-900 focus:ring ring-amber-300 disabled:opacity-25 transition ease-in-out duration-155">
                {{ __('عرض أرشيف المحذوفات مؤقتاً') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <!-- جدول عرض البيانات الرئيسي -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-right">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('العنوان') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('الفئة') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('المستخدم') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('الحالة') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($tasks as $task)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $task->title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <!-- استخدام الشارات الملونة المستمدة من قاعدة البيانات -->
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $task->category->color }}">
                                            {{ $task->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $task->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($task->status == 'مكتملة')
                                            <span class="text-green-600 font-bold">{{ $task->status }}</span>
                                        @else
                                            <span class="text-amber-600 font-bold">{{ $task->status }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <!-- زر حذف مؤقت بجانب كل مهمة -->
                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من نقل هذه المهمة للأرشيف؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition duration-150">
                                                {{ __('حذف مؤقت') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('لا يوجد مهام نشطة حالياً.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
