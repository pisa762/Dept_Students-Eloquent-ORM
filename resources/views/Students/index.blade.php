<x-app>
    <div class="space-y-8 p-6 max-w-7xl mx-auto bg-slate-50/50 min-h-screen">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-slate-200">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Student Management</h1>
                <p class="text-sm text-slate-500 mt-1">Manage students, assign them to departments, and keep the roster clean.</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <button type="button" onclick="toggleCategoryModal(true)"
                    class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 w-full md:w-auto">
                    <i class="bi bi-tag-fill"></i> Add Department
                </button>
                <button type="button" onclick="toggleStudentModal(true)"
                    class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 w-full md:w-auto cursor-pointer">
                    <i class="bi bi-plus-lg"></i> Add Student
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between p-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                            <i class="bi bi-people-fill text-indigo-600"></i> Student List
                        </h2>
                        <span class="inline-flex items-center bg-slate-100 text-slate-700 text-xs font-medium px-2.5 py-1 rounded-full">
                            {{ count($students) }} Enrolled
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse align-middle">
                            <thead>
                                <tr class="bg-slate-50/70 border-b border-slate-200/80">
                                    <th class="w-16 pl-6 pr-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">ID</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">Student</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">Department</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">Email</th>
                                    <th class="w-28 pl-3 pr-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($students as $student)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-100">
                                        <td class="pl-6 pr-3 py-4 text-xs font-mono text-slate-400">#{{ $student->id }}</td>
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                @if ($student->image)
                                                    <img src="{{ asset("storage/{$student->image}") }}" alt="{{ $student->name }}"
                                                        class="w-11 h-11 rounded-lg border border-slate-200 object-cover bg-slate-50">
                                                @else
                                                    <div class="w-11 h-11 rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-slate-400">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <span class="block text-sm font-medium text-slate-900">{{ $student->name }}</span>
                                                    <span class="block text-xs text-slate-500">Joined {{ $student->created_at->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200/60">
                                                {{ optional($student->dept)->name ?? 'No department' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="text-sm font-semibold text-slate-900">{{ $student->email }}</span>
                                        </td>
                                        <td class="pl-3 pr-6 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('students.edit', $student->id) }}"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition-all duration-150"
                                                    title="Edit student">
                                                    <i class="bi bi-pencil-fill text-xs"></i>
                                                </a>
                                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all duration-150"
                                                        onclick="return confirm('Delete this student permanently?')"
                                                        title="Delete student">
                                                        <i class="bi bi-trash3-fill text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-12 px-4 text-slate-500">
                                            <i class="bi bi-inbox block text-3xl mb-3 text-slate-300"></i>
                                            <span class="text-sm block">No students found in the system.</span>
                                            <a href="{{ route('students.create') }}"
                                                class="text-indigo-600 hover:text-indigo-700 font-medium text-sm inline-block mt-1 transition-colors">
                                                Add the first student
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                            <i class="bi bi-tags-fill text-emerald-600"></i> Departments
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse align-middle">
                            <thead>
                                <tr class="bg-slate-50/70 border-b border-slate-200/80">
                                    <th class="pl-6 pr-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">Department Name</th>
                                    <th class="w-24 pl-3 pr-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($depts as $dept)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-100">
                                        <td class="pl-6 pr-3 py-4">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                                                <span class="text-sm font-medium text-slate-800">{{ $dept->name }}</span>
                                            </div>
                                        </td>
                                        <td class="pl-3 pr-6 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('depts.edit', $dept->id) }}"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition-all duration-150"
                                                    title="Edit department">
                                                    <i class="bi bi-pencil-fill text-xs"></i>
                                                </a>
                                                <form action="{{ route('depts.destroy', $dept->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all duration-150"
                                                        onclick="return confirm('Delete this department permanently?')"
                                                        title="Delete department">
                                                        <i class="bi bi-trash3-fill text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-12 px-4 text-slate-500">
                                            <i class="bi bi-folder-x block text-3xl mb-3 text-slate-300"></i>
                                            <span class="text-sm block">No departments configured.</span>
                                            <a href="{{ route('depts.create') }}"
                                                class="text-emerald-600 hover:text-emerald-700 font-medium text-sm inline-block mt-1 transition-colors">
                                                Add a department
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('Students.create')
    @include('Dept.create')
</x-app>
