<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('لوحة الإحصائيات العامة') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl text-right">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('إجمالي المهام') }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalTasks }}</p>
                    </div>
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('مهام مكتملة') }}</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $completedTasks }}</p>
                    </div>
                    <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('مهام معلقة') }}</p>
                        <p class="text-3xl font-bold text-amber-500 mt-1">{{ $pendingTasks }}</p>
                    </div>
                    <div class="p-3 bg-amber-50 text-amber-500 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('في الأرشيف (المحذوفة)') }}</p>
                        <p class="text-3xl font-bold text-red-500 mt-1">{{ $trashedTasks }}</p>
                    </div>
                    <div class="p-3 bg-red-50 text-red-500 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                </div>

            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8 text-right">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-800">{{ __('معدل إنجاز المهام الكلي') }}</h3>
                    <span class="text-sm font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">{{ $completionPercentage }}%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-4 overflow-hidden">
                    <div class="bg-indigo-600 h-4 rounded-full transition-all duration-500" style="width: {{ $completionPercentage }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 lg:col-span-2 text-right">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('آخر المهام المضافة') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 text-right">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-xs font-semibold text-gray-500">{{ __('المهمة') }}</th>
                                    <th class="px-4 py-2 text-xs font-semibold text-gray-500">{{ __('الفئة') }}</th>
                                    <th class="px-4 py-2 text-xs font-semibold text-gray-500">{{ __('الحالة') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recentTasks as $task)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 truncate max-w-xs">{{ $task->title }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="px-2 py-0.5 inline-flex text-xs font-medium rounded-full border {{ $task->category->color }}">
                                                {{ $task->category->name }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="{{ $task->status == 'مكتملة' ? 'text-green-600' : 'text-amber-500' }} font-medium">
                                                {{ $task->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-sm text-gray-450 text-center">{{ __('لا توجد مهام مؤخراً.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-right">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('توزيع المهام حسب الفئة') }}</h3>
                    <div class="space-y-4">
                        @foreach($categoriesWithCount as $cat)
                            <div class="flex justify-between items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    <span class="w-3 h-3 rounded-full {{ explode(' ', $cat->color)[0] ?? 'bg-gray-400' }}"></span>
                                    <span class="text-sm font-medium text-gray-700">{{ $cat->name }}</span>
                                </div>
                                <span class="text-xs bg-gray-100 text-gray-600 font-bold px-2.5 py-1 rounded-md">
                                    {{ $cat->tasks_count }} {{ __('مهمة') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
