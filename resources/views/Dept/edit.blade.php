<x-app>
    <div class="py-12 px-4 max-w-2xl mx-auto bg-slate-50/50 min-h-screen flex items-center justify-center">
        <form method="POST" action="{{ route('depts.update', $dept) }}" class="bg-white w-full rounded-xl border border-slate-200 shadow-xl overflow-hidden" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-pencil-square text-indigo-600"></i> Edit Department
                </h2>
                <p class="text-xs text-slate-500 mt-1">Update the department name used by students in the roster.</p>
            </div>

            <div class="p-6 space-y-5">
                <div class="space-y-1.5">
                    <label for="dept_name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Department Name</label>
                    <input type="text" id="dept_name" name="name" required placeholder="Electronics, Furniture, etc"
                        value="{{ old('name', $dept->name) }}"
                        class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                    <a href="{{ route('students.index') }}"
                        class="inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 cursor-pointer">
                        Cancel
                    </a>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 cursor-pointer">
                        Save Department
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app>
