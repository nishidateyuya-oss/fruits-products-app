@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8 font-sans text-gray-900">
    
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. 商品登録(見出し) --}}
        <h1 class="text-3xl font-extrabold tracking-tight border-b pb-4 mb-6">商品登録</h1>

        {{-- 2. 商品名(文字だけ、その右側に必須という文字) --}}
        <div class="flex items-center mb-1">
            <label class="block text-sm font-bold text-gray-700">商品名</label>
            <span class="ml-2 text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded border border-red-200">必須</span>
        </div>
        {{-- 3. 登録用の商品名(商品名を入力) --}}
        <div>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="商品名を入力"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 outline-none transition @error('name') border-red-500 focus:ring-red-200 @else border-gray-300 focus:ring-green-500 @enderror">
            @error('name')
                <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                    <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                </p>
            @enderror
        </div>

        {{-- 4. 値段(文字だけ、その右側に必須という文字) --}}
        <div class="flex items-center mb-1">
            <label class="block text-sm font-bold text-gray-700">値段</label>
            <span class="ml-2 text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded border border-red-200">必須</span>
        </div>
        {{-- 5. 登録用の値段(値段を入力) --}}
        <div>
            <input type="number" name="price" value="{{ old('price') }}" placeholder="値段を入力"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 outline-none transition @error('price') border-red-500 focus:ring-red-200 @else border-gray-300 focus:ring-green-500 @enderror">
            @error('price')
                <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                    <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                </p>
            @enderror
        </div>

        {{-- 6. 商品画像(文字だけ、その右側に必須という文字) --}}
        <div class="flex items-center mb-1">
            <label class="block text-sm font-bold text-gray-700">商品画像</label>
            <span class="ml-2 text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded border border-red-200">必須</span>
        </div>

        {{-- ★追加★ ボタンの上に選択されてる画像を表示するエリア --}}
        <div>
            <div class="mb-3 w-full max-w-sm bg-gray-50 border border-gray-200 rounded-xl overflow-hidden flex items-center justify-center shadow-inner relative" style="height: 200px;">
                {{-- 初期状態のダミー表示（画像が選ばれたらJSで隠します） --}}
                <div id="preview-placeholder" class="text-center text-gray-400 p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs italic">ここにプレビューが表示されます</span>
                </div>
                {{-- 実際に選択された画像が映るタグ（最初は非表示） --}}
                <img id="image-preview" src="" alt="商品画像プレビュー" class="hidden w-full h-full object-contain">
            </div>
        </div>

        {{-- 7. ファイル選択のボタン --}}
        <div>
            <div class="flex items-center gap-4">
                <label class="shrink-0 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg cursor-pointer transition text-sm font-medium border border-gray-300">
                    ファイルを選択
                    <input type="file" name="image" id="product-image-input" accept=".png, .jpeg, .jpg" class="hidden" onchange="previewAndFileName(this)">
                </label>
                <span id="file-name" class="text-sm text-gray-500 truncate italic">
                    ファイルが選択されていません
                </span>
            </div>
            @error('image')
                <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                    <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                </p>
            @enderror
        </div>

        {{-- 8. 季節(文字だけ、その右側に必須という文字、さらにその右側に複数選択可の文字) --}}
        <div class="flex items-center mb-2">
            <label class="block text-sm font-bold text-gray-700">季節</label>
            <span class="ml-2 text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded border border-red-200">必須</span>
            <span class="ml-2 text-xs text-gray-400 font-medium">複数選択可</span>
        </div>
        {{-- 9. チェックボックス($season->nameを左から表示) --}}
        <div>
            <div class="flex flex-wrap gap-6">
                @foreach($seasons as $season)
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="season_ids[]" value="{{ $season->id }}" 
                            {{ is_array(old('season_ids')) && in_array($season->id, old('season_ids')) ? 'checked' : '' }}
                            class="w-5 h-5 rounded border-gray-300 text-green-600 focus:ring-green-500 transition">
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

        {{-- 10. 商品説明(文字だけ、その右側に必須という文字) --}}
        <div class="flex items-center mb-1">
            <label class="block text-sm font-bold text-gray-700">商品説明</label>
            <span class="ml-2 text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded border border-red-200">必須</span>
        </div>
        {{-- 11. 登録用の商品説明文(商品の説明を入力) --}}
        <div>
            <textarea name="description" rows="5" 
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 outline-none transition leading-relaxed @error('description') border-red-500 focus:ring-red-200 @else border-gray-300 focus:ring-green-500 @enderror"
                placeholder="商品の説明を入力">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-xs text-red-600 mt-1.5 font-medium flex items-center gap-1">
                    <span class="inline-block w-1 h-1 bg-red-600 rounded-full"></span>{{ $message }}
                </p>
            @enderror
        </div>

        {{-- 12. 一番下の中央に、戻るボタン(商品一覧ページ)、その右側に登録ボタン --}}
        <div class="flex justify-center items-center gap-4 border-t pt-8">
            <a href="{{ route('products.index') }}" 
               class="px-8 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition font-medium text-sm shadow-sm border border-gray-200">
                戻る
            </a>
            <button type="submit" 
                    class="px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-xl transition font-bold text-sm shadow-md hover:shadow-lg">
                登録
            </button>
        </div>

    </form>
</div>

{{-- ★画像プレビュー＆ファイル名リアルタイム表示用のJavaScript --}}
<script>
function previewAndFileName(input) {
    const fileNameSpan = document.getElementById('file-name');
    const previewImg = document.getElementById('image-preview');
    const placeholder = document.getElementById('preview-placeholder');

    if (input.files && input.files.length > 0) {
        const file = input.files[0];
        
        // 1. ファイル名を表示
        fileNameSpan.textContent = file.name;
        fileNameSpan.classList.remove('text-gray-500');
        fileNameSpan.classList.add('text-gray-900', 'font-medium');

        // 2. 画像を読み込んでプレビューを表示
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('hidden'); // 画像を表示
            placeholder.classList.add('hidden');   // プレビューの文字を隠す
        }
        reader.readAsDataURL(file);

    } else {
        // ファイルが選択解除された場合の初期化
        fileNameSpan.textContent = 'ファイルが選択されていません';
        fileNameSpan.classList.remove('text-gray-900', 'font-medium');
        fileNameSpan.classList.add('text-gray-500');
        
        previewImg.src = '';
        previewImg.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}
</script>
@endsection

