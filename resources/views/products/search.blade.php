@extends('layouts.app')

{{-- ヘッダー下の見出し＆追加ボタン --}}
@section('top-bar')
<div class="flex justify-between items-center border-b border-gray-200 pb-4">
    @if(request('search'))
        <h1 class="text-2xl font-bold text-gray-900">"{{ request('search') }}"の商品一覧</h1>
    @else
        <h1 class="text-2xl font-bold text-gray-900">商品一覧</h1>
    @endif
    <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        商品を追加
    </a>
</div>
@endsection

{{-- 左側：検索・ソート欄 --}}
@section('sidebar')
<div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm sticky top-24 space-y-6">
    
    <form action="{{ route('products.search') }}" method="GET" id="searchForm" class="space-y-6">
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">商品名で検索</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="商品名を入力"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
        </div>

        <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-medium py-2 px-4 rounded-lg transition text-center cursor-pointer">
            検索
        </button>

        <hr class="border-gray-200">

        <div>
            <span class="block text-sm font-medium text-gray-700 mb-2">価格順で表示</span>
            <select name="sort" onchange="this.form.submit()" 
                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 cursor-pointer">
                {{-- 未選択（デフォルト）のオプションを追加しておくとリセット時に便利です --}}
                <option value="" {{ request('sort') == '' ? 'selected' : '' }}>指定なし</option>
                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>価格の低い順</option>
                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>価格の高い順</option>
            </select>
        </div>
    </form>

    {{-- 追加機能：並び替え条件のモーダル（バッジ）表示とリセットボタン --}}
    @if(request('sort'))
        <div class="pt-2">
            <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">現在の並び替え条件</span>
            <div class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-sm font-medium px-3 py-1.5 rounded-full border border-green-200 animate-fade-in">
                <span>
                    @if(request('sort') == 'asc')
                        価格の低い順
                    @elseif(request('sort') == 'desc')
                        価格の高い順
                    @endif
                </span>
                <button type="button" onclick="resetSort()" class="hover:bg-green-200 p-0.5 rounded-full transition cursor-pointer focus:outline-none" title="並び替えをリセット">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    @endif

</div>

<script>
    function resetSort() {
        const form = document.getElementById('searchForm');
        // ソートのセレクトボックスの値を空（指定なし）にする
        form.querySelector('select[name="sort"]').value = '';
        // フォームを自動送信してページをリロード（並び替えが解除される）
        form.submit();
    }
</script>
@endsection

{{-- 右側：商品一覧（Flexbox）とページネーション --}}
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap -mx-3">
        @forelse($products as $product)
            <div class="w-full sm:w-1/2 lg:w-1/3 px-3 mb-6">
                <a href="{{ route('products.show', $product->id) }}" class="group block bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="aspect-square bg-gray-100 overflow-hidden relative">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">No Image</div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h2 class="font-bold text-gray-900 group-hover:text-green-600 transition truncate">{{ $product->name }}</h2>
                        <p class="text-lg font-extrabold text-gray-900 mt-1">¥{{ number_format($product->price) }}</p>
                    </div>
                </a>
            </div>
        @empty
            <div class="w-full py-12 text-center text-gray-500 bg-white rounded-xl border border-dashed border-gray-300">
                該当する商品が見つかりませんでした。
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection