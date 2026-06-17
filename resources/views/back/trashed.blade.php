<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('أرشيف المهام المحذوفة مؤقتاً (Trashed)') }}
            </h2>
            <!-- زر العودة لصفحة المهام النشطة -->
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-155">
                {{ __('العودة لقائمة المهام النشطة') }}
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
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-right">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('العنوان') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('الفئة') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('المستخدم') }}</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-550 uppercase tracking-wider">{{ __('الإجراءات') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($tasks as $task)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 line-through">{{ $task->title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $task->category->color }}">
                                            {{ $task->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $task->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-4 space-x-reverse">
                                        <!-- 4. زر الاستعادة (Restore) -->
                                        <form action="{{ route('tasks.restore', $task->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-indigo-600 hover:text-indigo-900 transition duration-150">
                                                {{ __('استعادة') }}
                                            </button>
                                        </form>

                                        <!-- 5. زر الحذف النهائي (Force Delete) -->
                                        <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" onsubmit="return confirm('تحذير! سيتم حذف هذه المهمة نهائياً من قاعدة البيانات ولا يمكن استرجاعها. هل تريد الاستمرار؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition duration-150">
                                                {{ __('حذف نهائي') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('الأرشيف فارغ حالياً.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
