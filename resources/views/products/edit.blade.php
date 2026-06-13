@extends('layouts.app')

{{-- 左側：要件に基づき何も表示しない --}}
@section('sidebar')
@endsection

{{-- 右側：メインコンテンツ --}}
@section('content')
<div class="max-w-5xl mx-auto">
    
    {{-- 1. 右側の一番上：パンくずリスト風ナビ --}}
    <nav class="flex items-center gap-2 text-sm text-gray-600 mb-8">
        <a href="{{ route('products.index') }}" class="hover:text-green-600 transition">商品一覧</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="font-medium text-gray-900">{{ $product->name }}</span>
    </nav>

    {{-- 更新用フォーム --}}
    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 2. 右側の中央：画像と基本情報 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start bg-white p-8 rounded-2xl border border-gray-200 shadow-sm mb-8">
            
            {{-- 中央左側：画像セクション --}}
            <div class="space-y-4">
                <div class="aspect-square w-full rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" id="preview" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                </div>
                
                <div class="flex items-center gap-4">
                    <label class="shrink-0 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg cursor-pointer transition text-sm font-medium border border-gray-300">
                        ファイルを選択
                        <input type="file" name="image" class="hidden" onchange="updateFileName(this)">
                    </label>
                    {{-- 選択ファイル名表示（なければ現在のファイル名） --}}
                    <span id="file-name" class="text-sm text-gray-500 truncate italic">
                        {{ $product->image ?? 'ファイルが選択されていません' }}
                    </span>
                </div>
                @error('image')
                    <p class="text-xs text-red-600 font-medium flex items-center gap-1">
                        <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                    </p>
                @enderror
            </div>

            {{-- 中央右側：基本情報入力 --}}
            <div class="space-y-6">
                {{-- 商品名 --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">商品名</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                     @error('name')
                        <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                            <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 価格 --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">価格</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                    @error('price')
                        <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                            <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 季節（チェックボックス） --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">季節</label>
                    <div class="flex flex-wrap gap-6">
                        @foreach($seasons as $season)
                            <label class="inline-flex items-center cursor-pointer group">
                                <input type="checkbox" name="season_ids[]" value="{{ $season->id }}" 
                                    {{ (is_array(old('season_ids')) && in_array($season->id, old('season_ids'))) || (!old('season_ids') && $product->seasons->contains('id', $season->id)) ? 'checked' : '' }}
                                    class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500 transition">
                                {{-- 画面の表示は日本語の名前（春・夏など）にする --}}
                                <span class="ml-2 text-gray-700 group-hover:text-gray-900 transition">{{ $season->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('season_ids')
                        <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                            <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 3. 右側の下：商品説明文 --}}
        <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm mb-12">
            <label class="block text-sm font-bold text-gray-700 mb-4">商品説明</label>
            <textarea name="description" rows="6" 
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition leading-relaxed"
                placeholder="商品の詳細な説明を入力してください">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                        <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                    </p>
                @enderror
        </div>

        {{-- 4. 右側の一番下：アクションボタン --}}
        <div class="flex items-center justify-between">
            <div class="flex gap-4 ml-auto">
                {{-- 戻るボタン --}}
                <a href="{{ route('products.index') }}" 
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-medium transition shadow-sm">
                    戻る
                </a>
                {{-- 変更保存ボタン --}}
                <button type="submit" 
                    class="bg-green-600 hover:bg-green-700 text-white px-10 py-3 rounded-lg font-bold transition shadow-md">
                    変更を保存
                </button>
            </div>

            {{-- ゴミ箱ボタン（右端） --}}
            <div class="ml-12 border-l pl-12 border-gray-200">
                <button type="button" onclick="confirmDelete()" 
                    class="text-gray-400 hover:text-red-600 transition p-2 rounded-full hover:bg-red-50" title="削除する">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>
    </form>

    {{-- 削除用隠しフォーム --}}
    <form id="delete-form" action="{{ route('products.destroy', $product) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
    // ファイル選択時に名前を更新し、プレビューを表示する
    function updateFileName(input) {
        const fileNameDisplay = document.getElementById('file-name');
        const preview = document.getElementById('preview');
        
        if (input.files && input.files[0]) {
            fileNameDisplay.textContent = input.files[0].name;
            
            // 簡易プレビュー機能
            const reader = new FileReader();
            reader.onload = function(e) {
                if(preview) preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // 削除確認
    function confirmDelete() {
        if (confirm('商品情報を完全に削除します。よろしいですか？')) {
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endsection