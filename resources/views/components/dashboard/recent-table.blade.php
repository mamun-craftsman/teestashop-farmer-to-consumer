@props(['title', 'items'])
<div class="bg-white p-4 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold text-dark-brown mb-4">{{ $title }}</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="text-gray-600 border-b">
                    <th class="py-2">#</th>
                    <th class="py-2">Name</th>
                    <th class="py-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="border-b text-gray-800">
                        <td class="py-2">{{ $loop->iteration }}</td>
                        <td class="py-2">
                            {{ $item->name ?? $item->title ?? $item->order_number ?? 'N/A' }}
                        </td>
                        <td class="py-2">{{ $item->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-gray-400 py-6">No recent records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        
    </div>
</div>
