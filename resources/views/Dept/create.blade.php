<div id="createCategoryModal"
    class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-sm transition-opacity duration-300 flex items-center justify-center p-4 overflow-y-auto">

    <div class="relative bg-white w-full max-w-xl rounded-xl border border-slate-200 shadow-2xl transform transition-all duration-300 scale-95 opacity-0 my-auto"
        id="CategorymodalCard">

        <div class="flex items-center justify-between p-3 border-b border-slate-100">

            <h2 class="text-base font-bold text-slate-900">Create New Department</h2>

            <button type="button" onclick="toggleCategoryModal(false)"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-50 hover:text-slate-600 transition-colors cursor-pointer">
                <i class="bi bi-xl"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('depts.store') }}" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="space-y-1">
                <label for="category_name"
                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Department Name</label>
                <input type="text" id="category_name" name="name" required placeholder="Electronics, Furniture, etc"
                    class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                <button type="button" onclick="toggleCategoryModal(false)"
                    class="bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 cursor-pointer">
                    Discard
                </button>
                <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 cursor-pointer">
                    Save Department
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    function toggleCategoryModal(show) {
        const modal = document.getElementById('createCategoryModal');
        const card = document.getElementById('CategorymodalCard');

        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 20);
        } else {
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }
    }

    document.getElementById('createCategoryModal').addEventListener('click', function (e) {
        if (e.target === this) {
            toggleCategoryModal(false);
        }
    });
</script>
