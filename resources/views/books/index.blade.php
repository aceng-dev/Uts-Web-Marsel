<x-default-layout title="Books" section_title ="Books">
    @if (session('success'))
    <div class="bg-amber-200 border-amber-600 text-gray-950 px-3 py-2">
        {{ session('success') }}
    </div>
    @endif

    <div class="flex">
        <a href="{{ route('books.cretae') }}" class="bg-amber-400 px-3 py-2 flex items-center gap-2">
            <i class="ph ph-plus block text-amber-50"></i>
            <div>Add Student</div>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow">
            <thead>
                <tr class="border-b border-zinc-200 text-sm leading-normal">
                    <th class="py-3 px-6 text-left">#</th>
                     <th class="py-3 px-6 text-left">Tiitle</th>
                     <th class="py-3 px-6 text-left">Author</th>
                     <th class="py-3 px-6 text-left">Publish Year</th>
                     <th class="py-3 px-6 text-left">Category</th>
                     <th class="py-3 px-6 text-left">Stock</th>
                </tr>
            </thead>
            <tbody class="text-zinc-700 text-sm">
                @forelse ($books as $bokks)
                <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                    <td class=" py-3 px-6 text-left">{{ $loop->iteration }}</td>
                    <td class=" py-3 px-6 text-left">{{ $books->title }}</td>
                    <td class=" py-3 px-6 text-left">{{ $books->author }}</td>
                    <td class=" py-3 px-6 text-left">{{ $books->publish_year }}</td>
                    <td class=" py-3 px-6 text-left">{{ $books->categories-> name}}</td>
                    <td class=" py-3 px-6 text-left">{{ $books->stock }}</td>
                    <td class="py-3 px-6 flex justify-center gap-1">
                        <a href="{{ route('books.show', $books->$id) }}" 
                        class="bg-amber-300 border border-yellow-50 p-2 inline-block">
                        <i class="ph ph-eye block text-blue-200"></i>
                    </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-zinc-500">No Books Found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-default-layout>