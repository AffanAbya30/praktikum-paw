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
                <nav class="flex items-center gap-1.5 text-xs mb-0.5" style="color: #9ca3af;">
                    <a href="{{ route('posts.index') }}" style="text-decoration: none; color: #9ca3af;" class="hover:text-indigo-600 transition-colors">Posts</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    <span>Tambah</span>
                </nav>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                    ✍️ Tambah Post Baru
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Bagikan ide dan cerita Anda</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="rounded-2xl px-5 py-4 mb-6 shadow-sm border" style="background-color: #fef2f2; border-color: #fca5a5;">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: #dc2626;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="white">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm mb-1.5" style="color: #b91c1c;">Terdapat beberapa kesalahan:</p>
                            <ul class="text-sm space-y-0.5" style="color: #dc2626; list-style: disc; padding-left: 1rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form Card --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

                {{-- Card Header --}}
                <div class="px-6 py-5" style="background: linear-gradient(to right, #4f46e5, #7c3aed);">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background-color: rgba(255,255,255,0.2);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="white">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg" style="color: #ffffff;">Buat Post Baru</h3>
                            <p class="text-xs mt-0.5" style="color: #c7d2fe;">Semua field wajib diisi</p>
                        </div>
                    </div>
                </div>

                {{-- Form Body --}}
                <form action="{{ route('posts.store') }}" method="POST" class="p-6 sm:p-8">
                    @csrf

                    {{-- Title Field --}}
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Post <span style="color: #dc2626;">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Masukkan judul yang menarik..."
                            class="w-full rounded-xl px-4 py-3 text-gray-900 text-sm transition-all duration-150 shadow-sm"
                            style="border: 2px solid {{ $errors->has('title') ? '#f87171' : '#e5e7eb' }}; background-color: {{ $errors->has('title') ? '#fef2f2' : '#ffffff' }}; outline: none;"
                            onfocus="this.style.borderColor='{{ $errors->has('title') ? '#ef4444' : '#6366f1' }}'; this.style.boxShadow='0 0 0 3px {{ $errors->has('title') ? 'rgba(239,68,68,0.15)' : 'rgba(99,102,241,0.15)' }}';"
                            onblur="this.style.borderColor='{{ $errors->has('title') ? '#f87171' : '#e5e7eb' }}'; this.style.boxShadow='none';"
                            required
                        >
                        @error('title')
                            <p class="mt-1.5 text-xs flex items-center gap-1" style="color: #dc2626;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Body Field --}}
                    <div class="mb-8">
                        <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">
                            Isi Konten <span style="color: #dc2626;">*</span>
                        </label>
                        <textarea
                            id="body"
                            name="body"
                            rows="10"
                            placeholder="Tulis isi post Anda di sini. Ceritakan ide, pengalaman, atau informasi yang ingin Anda bagikan..."
                            class="w-full rounded-xl px-4 py-3 text-gray-900 text-sm transition-all duration-150 shadow-sm resize-y"
                            style="border: 2px solid {{ $errors->has('body') ? '#f87171' : '#e5e7eb' }}; background-color: {{ $errors->has('body') ? '#fef2f2' : '#ffffff' }}; outline: none; line-height: 1.7; min-height: 200px;"
                            onfocus="this.style.borderColor='{{ $errors->has('body') ? '#ef4444' : '#6366f1' }}'; this.style.boxShadow='0 0 0 3px {{ $errors->has('body') ? 'rgba(239,68,68,0.15)' : 'rgba(99,102,241,0.15)' }}';"
                            onblur="this.style.borderColor='{{ $errors->has('body') ? '#f87171' : '#e5e7eb' }}'; this.style.boxShadow='none';"
                            required
                        >{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1.5 text-xs flex items-center gap-1" style="color: #dc2626;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex items-center justify-between gap-3 pt-5 border-t border-gray-100">
                        <a href="{{ route('posts.index') }}"
                           class="inline-flex items-center gap-2 font-semibold text-sm px-5 py-2.5 rounded-xl border transition-all duration-150"
                           style="background-color: #f9fafb; color: #374151; border-color: #d1d5db; text-decoration: none;"
                           onmouseenter="this.style.backgroundColor='#f3f4f6'"
                           onmouseleave="this.style.backgroundColor='#f9fafb'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 font-semibold text-sm px-6 py-2.5 rounded-xl shadow-md transition-all duration-200"
                            style="background: linear-gradient(to right, #059669, #10b981); color: #ffffff;"
                            onmouseenter="this.style.background='linear-gradient(to right, #047857, #059669)'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 8px 20px rgba(16,185,129,0.35)'"
                            onmouseleave="this.style.background='linear-gradient(to right, #059669, #10b981)'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)'"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Simpan Post
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>