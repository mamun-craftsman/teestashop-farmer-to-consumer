@if(count($stores))
<div class="w-full overflow-x-auto rounded border">
  <table class="min-w-full text-sm text-left">
    <thead class="bg-secondary-beige text-dark-brown border-b">
      <tr>
        <th class="px-3 py-2 whitespace-nowrap">Id</th>
        <th class="px-3 py-2 whitespace-nowrap">Name</th>
        <th class="px-3 py-2 whitespace-nowrap">Contact</th>
        <th class="px-3 py-2 whitespace-nowrap">Division</th>
        <th class="px-3 py-2 whitespace-nowrap">District</th>
        <th class="px-3 py-2 whitespace-nowrap">Upazila</th>
        <th class="px-3 py-2 whitespace-nowrap">Union</th>
        <th class="px-3 py-2 whitespace-nowrap">Address</th>
        <th class="px-3 py-2 text-right">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 bg-white">
      @foreach($stores as $store)
      <tr class="hover:bg-gray-50 transition">
        <td class="px-3 py-2 truncate">{{ $store->id }}</td>
        <td class="px-3 py-2 truncate">{{ $store->name }}</td>
        <td class="px-3 py-2">{{ $store->contact }}</td>
        <td class="px-3 py-2 truncate">{{ $store->division->name ?? '—' }}</td>
        <td class="px-3 py-2 truncate">{{ $store->district->name ?? '—' }}</td>
        <td class="px-3 py-2 truncate">{{ $store->upazila->name ?? '—' }}</td>
        <td class="px-3 py-2 truncate">{{ $store->union->name ?? '—' }}</td>
        <td class="px-3 py-2 truncate">{{ $store->address }}</td>
        <td class="px-3 py-2 text-right">
          <div class="flex justify-end gap-2">
            <a href="{{ route('store.edit', $store->id) }}" title="Edit"
				class="inline-flex items-center px-2 py-1 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded transition text-xs">
			   <i class="fas fa-pen pr-1"></i>Edit
			 </a>		 
			 <button @click="confirmDelete({{ $store->id }})"
					title="Delete"
					class="inline-flex items-center px-2 py-1 text-red-500 hover:text-white hover:bg-red-500 border border-red-400 rounded transition text-xs">
			<i class="fas fa-trash-alt pr-1"></i> Delete
			</button>
		
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Pagination -->
<div class="mt-4">
  {{ $stores->onEachSide(1)->links('vendor.pagination.alpine') }}
</div>
@else
<div class="text-center py-6 text-gray-500">
  No stores found matching your criteria.
</div>
@endif
