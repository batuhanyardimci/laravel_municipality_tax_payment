@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-12">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Hızlı Vergi Sorgulama</h1>
        <p class="mt-4 text-lg text-slate-600">TC Kimlik veya Sicil numaranız ile borçlarınızı anında sorgulayabilirsiniz.</p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('taxes.search') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="tax_number" class="block text-sm font-semibold text-slate-700 mb-2">TC Kimlik / Sicil No</label>
                <input type="text" name="tax_number" id="tax_number" required 
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none text-lg tracking-wider"
                       placeholder="Örn: 12345678901">
            </div>
            
            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 flex items-center justify-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Borç Sorgula</span>
            </button>
        </form>
    </div>

    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-100 flex items-start space-x-4">
            <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Güvenli Ödeme</h3>
                <p class="text-sm text-slate-500 mt-1">Tüm ödemeleriniz 256-bit SSL sertifikası ile korunmaktadır.</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-100 flex items-start space-x-4">
            <div class="p-3 bg-green-50 rounded-lg text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Anında Onay</h3>
                <p class="text-sm text-slate-500 mt-1">Ödemeniz gerçekleştikten sonra makbuzunuz anında oluşturulur.</p>
            </div>
        </div>
    </div>
</div>
@endsection
