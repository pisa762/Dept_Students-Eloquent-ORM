<x-app>
    <div class="py-12 px-4 max-w-2xl mx-auto bg-slate-50/50 min-h-screen flex items-center justify-center">
        <div class="bg-white w-full rounded-xl border border-slate-200 shadow-xl overflow-hidden">

            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-pencil-square text-indigo-600"></i> Edit Student
                </h2>
                <p class="text-xs text-slate-500 mt-1">Modify student profile details and department assignment.</p>
            </div>

            <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data"
                class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="student_name"
                        class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Student
                        Name</label>
                    <input type="text" id="student_name" name="name" required placeholder="Enter student name"
                        value="{{ old('name', $student->name) }}"
                        class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="student_email"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Email</label>
                        <input type="email" id="student_email" name="email" required placeholder="student@example.com"
                            value="{{ old('email', $student->email) }}"
                            class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label for="student_dept"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Department</label>
                        <select id="student_dept" name="dept_id" required
                            class="w-full text-sm text-slate-900 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none cursor-pointer">
                            <option value="" disabled hidden>Select a department</option>
                            @foreach ($depts as $dept)
                                <option value="{{ $dept->id }}" {{ old('dept_id', $student->dept_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Replace
                        Profile Image</label>
                    <div class="flex items-center justify-center w-full">
                        <label
                            class="flex flex-col items-center justify-center w-full h-28 border-2 border-slate-200 border-dashed rounded-lg cursor-pointer bg-slate-50/50 hover:bg-slate-50 hover:border-indigo-300 transition-all duration-150 group">
                            <div class="flex flex-col items-center justify-center pt-4 pb-5">
                                <i
                                    class="bi bi-cloud-arrow-up-fill text-slate-400 group-hover:text-indigo-500 text-xl mb-1 transition-colors"></i>
                                <p class="text-xs text-slate-600 font-medium mt-1">Click to drop or select replacement image</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Leave blank to keep the existing image</p>
                            </div>
                            <input type="file" name="image" accept="image/*" class="hidden" />
                        </label>
                    </div>
                </div>

                @if ($student->image)
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center gap-4">
                        <div
                            class="relative w-16 h-16 rounded-md overflow-hidden border border-slate-200 bg-white flex-shrink-0">
                            <img src="{{ asset("storage/{$student->image}") }}" alt="{{ $student->name }}"
                                class="w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Current Image</span>
                            <span class="text-sm font-medium text-slate-700 truncate max-w-xs block mt-0.5">{{ basename($student->image) }}</span>
                        </div>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 cursor-pointer">
                        Cancel
                    </a>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 cursor-pointer">
                        Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app>
