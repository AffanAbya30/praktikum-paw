<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('posts.index') }}"
               class="inline-flex items-center justify-center w-9 h-9 rounded-xl transition-colors duration-150"
               style="background-color: #f3f4f6; color: #4b5563; text-decoration: none;"
               onmouseenter="this.style.backgroundColor='#e5e7eb'"
               onmouseleave="this.style.backgroundColor='#f3f4f6'">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <nav class="flex items-center gap-1.5 text-xs text-gray-400 mb-0.5">
                    <a href="{{ route('posts.index') }}" class="hover:text-indigo-600 transition-colors" style="text-decoration: none; color: #9ca3af;">Posts</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    <span style="color: #6b7280;">Detail</span>
                </nav>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                    Detail Post
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Article Card --}}
            <article class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

                {{-- Article Header Gradient --}}
                <div class="px-8 py-10" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                              style="background-color: rgba(255,255,255,0.2); color: #ffffff; border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(4px);">
                            📄 Artikel
                        </span>
                        @if($post->created_at)
                            <span class="text-xs flex items-center gap-1" style="color: rgba(255,255,255,0.75);">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                </svg>
                                {{ $post->created_at->format('d M Y, H:i') }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold leading-snug" style="color: #ffffff;">
                        {{ $post->title }}
                    </h1>
                </div>

                {{-- Article Meta Bar --}}
                <div class="flex items-center gap-6 px-8 py-3 border-b border-gray-100" style="background-color: #f9fafb;">
                    <div class="flex items-center gap-2 text-sm" style="color: #6b7280;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" style="color: #9ca3af;">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        <span>Admin</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm" style="color: #6b7280;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" style="color: #9ca3af;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ ceil(str_word_count($post->body) / 200) }} menit baca</span>
                    </div>
                </div>

                {{-- Article Body --}}
                <div class="px-8 py-8">
                    <p class="text-gray-700 text-base leading-8 whitespace-pre-line" style="font-size: 1rem; line-height: 1.9; color: #374151;">{{ $post->body }}</p>
                </div>

                {{-- Article Footer --}}
                <div class="px-8 py-5 border-t border-gray-100 flex items-center justify-between flex-wrap gap-3" style="background-color: #f9fafb;">

                    {{-- Back Button --}}
                    <a href="{{ route('posts.index') }}"
                       class="inline-flex items-center gap-2 font-medium text-sm px-4 py-2 rounded-lg border transition-colors duration-150"
                       style="background-color: #ffffff; color: #374151; border-color: #d1d5db; text-decoration: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali ke Daftar Post
                    </a>

                    @auth
                        <div class="flex items-center gap-3">
                            {{-- Edit Button --}}
                            <a href="{{ route('posts.edit', $post) }}"
                               class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm transition-all duration-150"
                               style="background-color: #f59e0b; color: #ffffff; text-decoration: none;"
                               onmouseenter="this.style.backgroundColor='#d97706'"
                               onmouseleave="this.style.backgroundColor='#f59e0b'">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                                Edit Post
                            </a>

                            {{-- Delete Button --}}
                            <button type="button"
                                    onclick="openDeleteModal()"
                                    class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm transition-all duration-150"
                                    style="background-color: #dc2626; color: #ffffff;"
                                    onmouseenter="this.style.backgroundColor='#b91c1c'"
                                    onmouseleave="this.style.backgroundColor='#dc2626'">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Hapus Post
                            </button>

                            {{-- Hidden Delete Form --}}
                            <form id="deleteForm" action="{{ route('posts.destroy', $post) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @endauth
                </div>

            </article>

        </div>
    </div>

    {{-- ============ Custom Delete Confirmation Modal ============ --}}
    @auth
    <div id="deleteModal"
         class="fixed inset-0 z-50 hidden"
         style="background-color: rgba(0, 0, 0, 0.55); backdrop-filter: blur(3px);">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md transform transition-all"
                 style="animation: modalIn 0.2s ease-out;">

                {{-- Modal Icon --}}
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0"
                         style="background-color: #fee2e2;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" style="color: #dc2626;">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Hapus Post?</h3>
                        <p class="text-sm text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                {{-- Post Title Preview --}}
                <div class="rounded-xl px-4 py-3 mb-6 border" style="background-color: #fef2f2; border-color: #fecaca;">
                    <p class="text-sm font-medium text-gray-700 mb-0.5">Post yang akan dihapus:</p>
                    <p class="text-sm font-bold text-gray-900 truncate">{{ $post->title }}</p>
                </div>

                {{-- Modal Actions --}}
                <div class="flex gap-3">
                    <button onclick="closeDeleteModal()"
                            class="flex-1 inline-flex items-center justify-center gap-2 font-semibold text-sm px-4 py-2.5 rounded-xl border transition-all duration-150"
                            style="background-color: #f9fafb; color: #374151; border-color: #d1d5db;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                        Batal
                    </button>
                    <button onclick="document.getElementById('deleteForm').submit()"
                            class="flex-1 inline-flex items-center justify-center gap-2 font-semibold text-sm px-4 py-2.5 rounded-xl shadow-md transition-all duration-150"
                            style="background-color: #dc2626; color: #ffffff;"
                            onmouseenter="this.style.backgroundColor='#b91c1c'"
                            onmouseleave="this.style.backgroundColor='#dc2626'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Ya, Hapus Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(-10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
    </style>

    <script>
        function openDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
        // Close on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>
    @endauth

</x-app-layout>