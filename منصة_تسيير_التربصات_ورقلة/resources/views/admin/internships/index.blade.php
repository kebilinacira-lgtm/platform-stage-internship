<div class="min-h-screen bg-gray-50 p-8 font-sans text-right" dir="rtl" style="font-family: 'Cairo', sans-serif;">
    <!-- Top Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div><p class="text-sm text-gray-400 font-medium">إجمالي طلبات التربص</p><h3 class="text-3xl font-bold text-gray-800 mt-1">142</h3></div>
            <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl text-xl">📄</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div><p class="text-sm text-gray-400 font-medium">طلبات معلقة</p><h3 class="text-3xl font-bold text-amber-500 mt-1">29</h3></div>
            <div class="p-4 bg-amber-50 text-amber-600 rounded-2xl text-xl">⏳</div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div><p class="text-sm text-gray-400 font-medium">مقبولة وممضاة</p><h3 class="text-3xl font-bold text-green-500 mt-1">113</h3></div>
            <div class="p-4 bg-green-50 text-green-600 rounded-2xl text-xl">✅</div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-l from-slate-50 to-white">
            <div>
                <h2 class="text-xl font-bold text-slate-800">تسيير تربصات كلية الرياضيات وعلوم المادة</h2>
                <p class="text-xs text-gray-400 mt-1">لوحة تحكم موظف الإدارة ومصلحة التربصات - جامعة ورقلة</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-100 text-sm font-semibold text-slate-600">
                        <th class="p-4">رقم التسجيل والاسم</th>
                        <th class="p-4">التخصص والمستوى</th>
                        <th class="p-4">المؤسسة المستقبلة</th>
                        <th class="p-4">نوع الملف</th>
                        <th class="p-4">حالة الطلب</th>
                        <th class="p-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-medium text-slate-900">قادري عبد الصمد<span class="block text-xs text-gray-400 mt-0.5">202039049140</span></td>
                        <td class="p-4"><span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs">كيمياء المواد</span></td>
                        <td class="p-4 font-medium text-slate-800">شركة سوناطراك - حوض بركاوي</td>
                        <td class="p-4 text-gray-600">طلب ترخيص إجراء تربص</td>
                        <td class="p-4"><span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-50 text-amber-700 border border-amber-200">قيد المراجعة</span></td>
                        <td class="p-4 flex justify-center gap-2">
                            <button class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-xl shadow-sm transition">قبول وإصدار</button>
                            <button class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 text-xs font-medium rounded-xl transition">رفض</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
