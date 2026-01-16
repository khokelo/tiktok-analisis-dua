<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            @can('upload files')
                <a href="{{ route('upload.form') }}" class="px-4 py-2 bg-blue-500 text-white rounded-md">Upload Data</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if ($salesData->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @if (auth()->user()->hasRole('Admin'))
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uploaded By</th>
                                    @endif
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sale Price</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($salesData as $data)
                                    <tr>
                                        @if (auth()->user()->hasRole('Admin'))
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $data->upload->user->name }}</td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $data->order_id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $data->product_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $data->quantity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $data->sale_price }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $data->order_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $salesData->links() }}
                        </div>
                    @else
                        <p>No sales data available yet.</p>
                        @can('upload files')
                            <p><a href="{{ route('upload.form') }}" class="text-blue-500">Upload your first sales data file.</a></p>
                        @endcan
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
