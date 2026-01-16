<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="col-lg-3 col-6">
                        <div class="col-md-12">
                            <div class="small-box bg-success shadow-lg text-white rounded-lg shadow-sm p-3" style="border-left: 5px solid #6c757d;">
                                <div class="inner text-center mb-3">
                                    <h1 class="mb-0" style="font-size: 2.5rem; font-weight: 900;"><i class="bi bi-person me-1"></i>{{ \App\Models\ProductModel::productCount() }}</h1>
                                    <p class="mb-2" style="font-size: 1rem;">Total Products</p>
                                </div>
                                <a href="{{ route('products.list') }}" class="small-box-footer shadow-md d-block py-2 text-white text-center text-decoration-none" 
                                style="background: rgba(0,0,0,0.1); border-radius: 8px;">
                                <i class="bi bi-info-circle-fill me-2"></i>More info
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
