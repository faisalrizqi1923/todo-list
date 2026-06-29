@php
    $todosJson = $todos->toJson();
@endphp

<x-layouts.app>
    <div x-data="todoApp({{ $todosJson }})" class="space-y-6">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Todo List</h1>
            <span class="text-sm text-gray-500" x-text="`${todos.filter(t => t.is_completed).length} / ${todos.length} selesai`"></span>
        </div>

        {{-- Toolbar --}}
        <div class="flex flex-wrap gap-3">
            <select x-model="filter" class="border rounded-lg px-3 py-2 text-sm">
                <option value="all">Semua</option>
                <option value="active">Aktif</option>
                <option value="completed">Selesai</option>
            </select>
            <select x-model="sortBy" class="border rounded-lg px-3 py-2 text-sm">
                <option value="latest">Terbaru</option>
                <option value="priority">Prioritas</option>
                <option value="due_date">Tenggat</option>
            </select>
            <button @click="openCreateModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 ml-auto">
                + Tambah Todo
            </button>
        </div>

        {{-- Daftar Todo --}}
        <div class="space-y-3">
            <template x-for="todo in filteredTodos" :key="todo.id">
                <div class="bg-white rounded-xl shadow-sm border p-4 flex items-start gap-3"
                     :class="{ 'opacity-60': todo.is_completed }">
                    {{-- Checkbox --}}
                    <input type="checkbox" :checked="todo.is_completed"
                           @click="toggleTodo(todo.id)"
                           class="mt-1 rounded border-gray-300 text-blue-600">

                    {{-- Konten --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium"
                            x-text="todo.title"
                            :class="{ 'line-through text-gray-400': todo.is_completed }">
                        </h3>
                        <p x-show="todo.description" x-text="todo.description"
                           class="text-sm text-gray-500 truncate mt-1"></p>
                        <div class="flex gap-2 mt-2 text-xs">
                            <span class="px-2 py-0.5 rounded-full font-medium"
                                  :class="{
                                      'bg-red-100 text-red-700': todo.priority === 'tinggi',
                                      'bg-yellow-100 text-yellow-700': todo.priority === 'sedang',
                                      'bg-green-100 text-green-700': todo.priority === 'rendah'
                                  }"
                                  x-text="todo.priority">
                            </span>
                            <span x-show="todo.due_date" class="text-gray-400"
                                  x-text="'📅 ' + todo.due_date">
                            </span>
                        </div>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex gap-1">
                        <button @click="editTodo(todo)" class="p-1.5 hover:bg-gray-100 rounded text-gray-400 hover:text-blue-600" title="Edit">
                            ✏️
                        </button>
                        <button @click="confirmDeleteId = todo.id" class="p-1.5 hover:bg-gray-100 rounded text-gray-400 hover:text-red-600" title="Hapus">
                            🗑️
                        </button>
                    </div>

                    {{-- Konfirmasi hapus --}}
                    <div x-show="confirmDeleteId === todo.id"
                         @click.away="confirmDeleteId = null"
                         class="fixed inset-0 bg-black/30 flex items-center justify-center z-50"
                         x-transition>
                        <div class="bg-white rounded-xl p-6 shadow-xl max-w-sm mx-4">
                            <p class="mb-4">Hapus todo ini?</p>
                            <div class="flex gap-2 justify-end">
                                <button @click="confirmDeleteId = null" class="px-4 py-2 text-sm rounded-lg border hover:bg-gray-50">Batal</button>
                                <button @click="deleteTodo(todo.id)" class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <div x-show="filteredTodos.length === 0" class="text-center py-12 text-gray-400">
                Belum ada todo.
            </div>
        </div>

        {{-- Modal Form --}}
        <div x-show="showModal"
             @keydown.escape.window="showModal = false"
             class="fixed inset-0 bg-black/30 flex items-center justify-center z-50"
             x-transition>
            <div @click.away="showModal = false" class="bg-white rounded-xl p-6 shadow-xl w-full max-w-lg mx-4">
                <h2 class="text-lg font-bold mb-4" x-text="editId ? 'Edit Todo' : 'Tambah Todo'"></h2>
                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Judul</label>
                        <input type="text" x-model="form.title" required
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Deskripsi</label>
                        <textarea x-model="form.description" rows="3"
                                  class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Prioritas</label>
                            <select x-model="form.priority" class="w-full border rounded-lg px-3 py-2 text-sm">
                                <option value="rendah">Rendah</option>
                                <option value="sedang">Sedang</option>
                                <option value="tinggi">Tinggi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Tenggat</label>
                            <input type="date" x-model="form.due_date"
                                   class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="flex gap-2 justify-end pt-2">
                        <button type="button" @click="showModal = false"
                                class="px-4 py-2 text-sm rounded-lg border hover:bg-gray-50">Batal</button>
                        <button type="submit"
                                class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                                x-text="editId ? 'Simpan' : 'Tambah'"></button>
                    </div>
                </form>
                <p x-show="error" x-text="error" class="text-red-500 text-sm mt-2"></p>
            </div>
        </div>
    </div>
</x-layouts.app>

<script>
function todoApp(initialTodos) {
    return {
        todos: initialTodos,
        filter: 'all',
        sortBy: 'latest',
        showModal: false,
        editId: null,
        confirmDeleteId: null,
        error: null,
        form: {
            title: '',
            description: '',
            priority: 'sedang',
            due_date: '',
        },

        get filteredTodos() {
            let result = this.todos.filter(t => {
                if (this.filter === 'active') return !t.is_completed;
                if (this.filter === 'completed') return t.is_completed;
                return true;
            });

            if (this.sortBy === 'priority') {
                const order = { tinggi: 0, sedang: 1, rendah: 2 };
                result.sort((a, b) => order[a.priority] - order[b.priority]);
            } else if (this.sortBy === 'due_date') {
                result.sort((a, b) => {
                    if (!a.due_date) return 1;
                    if (!b.due_date) return -1;
                    return new Date(a.due_date) - new Date(b.due_date);
                });
            } else {
                result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
            }

            return result;
        },

        openCreateModal() {
            this.editId = null;
            this.form = { title: '', description: '', priority: 'sedang', due_date: '' };
            this.error = null;
            this.showModal = true;
        },

        editTodo(todo) {
            this.editId = todo.id;
            this.form = {
                title: todo.title,
                description: todo.description || '',
                priority: todo.priority,
                due_date: todo.due_date || ''
            };
            this.error = null;
            this.showModal = true;
        },

        async submitForm() {
            this.error = null;
            try {
                const url = this.editId ? `/todos/${this.editId}` : '/todos';
                const method = this.editId ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify(this.form),
                });

                const data = await res.json();

                if (!res.ok) {
                    this.error = Object.values(data.errors || {}).flat().join(', ');
                    return;
                }

                if (this.editId) {
                    const idx = this.todos.findIndex(t => t.id === this.editId);
                    if (idx !== -1) this.todos[idx] = data;
                } else {
                    this.todos.unshift(data);
                }

                this.showModal = false;
            } catch (e) {
                this.error = 'Gagal menyimpan todo';
            }
        },

        async toggleTodo(id) {
            const res = await fetch(`/todos/${id}/toggle`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            });
            if (res.ok) {
                const data = await res.json();
                const idx = this.todos.findIndex(t => t.id === id);
                if (idx !== -1) this.todos[idx] = data;
            }
        },

        async deleteTodo(id) {
            const res = await fetch(`/todos/${id}`, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            });
            if (res.ok) {
                this.todos = this.todos.filter(t => t.id !== id);
                this.confirmDeleteId = null;
            }
        },
    };
}
</script>
