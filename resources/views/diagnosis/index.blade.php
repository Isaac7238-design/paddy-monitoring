@extends('layouts.app')

@section('title', __('diagnosis_history'))

@section('content')
<div class="min-h-screen bg-gray-50 pb-20">
    
    <!-- Header -->
    <div class="bg-gradient-to-br from-green-600 to-green-700 text-white px-4 py-6 rounded-b-3xl shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ __('diagnosis_history') }}</h1>
                <p class="text-green-100 text-sm mt-1">{{ __('view_all_scans') }}</p>
            </div>
            <a href="{{ route('diagnosis.create') }}" class="bg-white/20 p-2 rounded-full">
                <i class="fas fa-plus text-white"></i>
            </a>
        </div>
    </div>
    
    <div class="p-4 space-y-4">

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 flex items-center gap-2 text-sm">
            <i class="fas fa-check-circle text-green-600"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Filter Section -->
        <div class="bg-white rounded-xl p-4 shadow-sm">
            <form method="GET" action="{{ route('diagnosis.index') }}" class="flex gap-2">
                <select name="disease" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">{{ __('all_diseases') }}</option>
                    <option value="healthy">{{ __('healthy') }}</option>
                    <option value="blast">{{ __('rice_blast') }}</option>
                    <option value="brown_spot">{{ __('brown_spot') }}</option>
                    <option value="leaf_smut">{{ __('leaf_smut') }}</option>
                    <option value="bacterial_leaf_blight">{{ __('bacterial_leaf_blight') }}</option>
                </select>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-filter"></i>
                </button>
            </form>
        </div>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                <p class="text-2xl font-bold text-green-700">{{ $diagnoses->where('predicted_disease', 'healthy')->count() }}</p>
                <p class="text-sm text-green-600">{{ __('healthy_count') }}</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 border border-red-200">
                <p class="text-2xl font-bold text-red-700">{{ $diagnoses->where('predicted_disease', '!=', 'healthy')->count() }}</p>
                <p class="text-sm text-red-600">{{ __('disease_count') }}</p>
            </div>
        </div>
        
        <!-- Diagnosis List -->
        @if($diagnoses->count() > 0)
            <div class="space-y-3">
                @foreach($diagnoses as $diagnosis)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="flex">
                        <!-- Image -->
                        <div class="w-24 h-24 flex-shrink-0">
                            <img src="{{ asset('storage/' . $diagnosis->image_path) }}" 
                                 alt="Paddy leaf" 
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-1 p-3">
                            <div class="flex items-center justify-between mb-1">
                                <h3 class="font-semibold text-gray-800 text-sm">
                                    {{ $diagnosis->predicted_disease }}
                                </h3>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ 
                                    $diagnosis->predicted_disease === 'healthy' ? 'bg-green-100 text-green-700' : 
                                    ($diagnosis->severity === 'high' || $diagnosis->severity === 'critical' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')
                                }}">
                                    {{ $diagnosis->predicted_disease === 'healthy' ? __('healthy') : __($diagnosis->severity) }}
                                </span>
                            </div>
                            
                            <p class="text-xs text-gray-500 mb-2">
                                <i class="far fa-clock mr-1"></i>
                                {{ $diagnosis->diagnosed_at->format('M d, Y H:i') }}
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-1.5 mr-2">
                                        <div class="bg-green-600 h-1.5 rounded-full confidence-bar" 
                                             data-confidence="{{ $diagnosis->confidence }}"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600">
                                        {{ round($diagnosis->confidence * 100) }}%
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('diagnosis.show', $diagnosis) }}" class="text-green-600 text-xs font-semibold">
                                        {{ __('view') }} <i class="fas fa-chevron-right ml-1"></i>
                                    </a>
                                    <button type="button"
                                            class="text-red-500 hover:text-red-700 text-xs font-semibold delete-diagnosis-btn"
                                            data-url="{{ route('diagnosis.destroy', $diagnosis) }}"
                                            data-token="{{ csrf_token() }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-4">
                {{ $diagnoses->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-gray-400 text-3xl"></i>
                </div>
                <p class="text-gray-500 mb-4">{{ __('no_diagnoses_yet') }}</p>
                <a href="{{ route('diagnosis.create') }}" class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg">
                    <i class="fas fa-camera mr-2"></i>{{ __('make_first_scan') }}
                </a>
            </div>
        @endif
        
    </div>
</div>
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-diagnosis-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Delete this diagnosis and its image permanently?')) return;

            var url   = btn.dataset.url;
            var token = btn.dataset.token;
            var card  = btn.closest('.bg-white.rounded-xl.shadow-sm');

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    card.style.transition = 'opacity 0.3s';
                    card.style.opacity = '0';
                    setTimeout(function () { card.remove(); }, 300);
                }
            })
            .catch(function () {
                alert('Failed to delete. Please try again.');
            });
        });
    });
});
</script>
@endsection

@endsection
