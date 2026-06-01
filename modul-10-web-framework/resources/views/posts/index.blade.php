<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                    📝 Daftar Post
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Kelola semua artikel dan postingan Anda</p>
            </div>
            @auth
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center gap-2 font-semibold px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5"
               style="background-color: #2563eb; color: #ffffff; text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                + Tambah Post
            </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl mb-6 shadow-sm border"
                     style="background-color: #ecfdf5; border-color: #6ee7b7; color: #065f46;">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
                         style="background-color: #10b981;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="white">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Post Grid --}}
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($posts as $post)
                        <div class="group bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col"
                             style="transform: translateY(0); transition: transform 0.3s, box-shadow 0.3s;"
                             onmouseenter="this.style.transform='translateY(-4px)'"
                             onmouseleave="this.style.transform='translateY(0)'">

                            {{-- Card Top Color Bar --}}
                            <div class="h-1.5 w-full" style="background: linear-gradient(to right, #4f46e5, #7c3aed);"></div>

                            <div class="p-5 flex flex-col flex-1">

                                {{-- Badge & Timestamp --}}
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                          style="background-color: #eef2ff; color: #4338ca;">
                                        📄 Artikel
                                    </span>
                                    @if($post->created_at)
                                        <span class="text-xs text-gray-400 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            {{ $post->created_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Title --}}
                                <h3 class="text-base font-bold text-gray-900 mb-2 leading-snug"
                                    style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em;">
                                    {{ $post->title }}
                                </h3>

                                {{-- Excerpt --}}
                                <p class="text-gray-500 text-sm leading-relaxed flex-1"
                                   style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ Str::limit($post->body, 120) }}
                                </p>

                                {{-- Divider --}}
                                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between gap-2 flex-wrap">

                                    {{-- Read More --}}
                                    <a href="{{ route('posts.show', $post) }}"
                                       class="inline-flex items-center gap-1.5 font-semibold text-sm transition-colors duration-150"
                                       style="color: #4f46e5; text-decoration: none;">
                                        Baca Selengkapnya
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </a>

                                    {{-- Action Buttons --}}
                                    @auth
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('posts.edit', $post) }}"
                                               class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg border transition-all duration-150"
                                               style="background-color: #fef3c7; color: #92400e; border-color: #fde68a; text-decoration: none;">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus post ini? Tindakan tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg border transition-all duration-150"
                                                        style="background-color: #fff1f2; color: #be123c; border-color: #fecdd3;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                {{-- Empty State --}}
                <div class="bg-white border-2 border-dashed border-gray-200 rounded-2xl py-20 px-8 text-center shadow-sm">
                    <div class="mx-auto w-24 h-24 rounded-full flex items-center justify-center mb-5"
                         style="background: linear-gradient(135deg, #eef2ff, #e0e7ff);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="color: #818cf8;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Post</h3>
                    <p class="text-gray-500 text-sm max-w-xs mx-auto mb-7 leading-relaxed">
                        Mulai bagikan ide dan cerita Anda dengan dunia. Buat post pertama Anda sekarang!
                    </p>
                    @auth
                        <a href="{{ route('posts.create') }}"
                           class="inline-flex items-center gap-2 font-semibold px-6 py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5"
                           style="background: linear-gradient(to right, #4f46e5, #7c3aed); color: #ffffff; text-decoration: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Buat Post Pertama
                        </a>
                    @endauth
                </div>
            @endif

        </div>
    </div>
</x-app-layout>