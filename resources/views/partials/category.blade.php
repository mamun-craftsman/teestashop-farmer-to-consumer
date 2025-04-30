@if($mode == 'category')
<table class="w-full mx-auto bg-white shadow-sm rounded-lg border border-gray-200">
  <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
    <tr>
      <th class="px-4 py-3 text-left">Image</th>
      <th class="px-4 py-3 text-left">Name</th>
      <th class="px-4 py-3 text-left">Slug</th>
      <th class="px-4 py-3 text-right">Actions</th>
    </tr>
  </thead>
  <tbody class="divide-y divide-gray-200 text-gray-700">
    @forelse($categories as $category)
    <tr class="hover:bg-gray-50 transition">
      <td class="px-2 py-1">
        @if($category->icon)
          <x-image-loader
    src="{{ Storage::url($category->icon) }}"
    alt="Category Icon"
    class="w-10 h-10 object-cover border"
/>

        @else
          <span class="text-gray-400 italic">N/A</span>
        @endif
      </td>
      <td class="px-2 py-1 truncate max-w-[200px]">{{ Str::limit($category->name, 30) }}</td>
      <td class="px-2 py-1 truncate max-w-[200px]">{{ Str::limit($category->slug, 40) }}</td>
      <td class="px-2 py-1 text-right space-x-2 min-w-[200px]">
        <button
          onclick='window.categoryManager.openEdit({!! json_encode([
            "id" => $category->id,
            "name" => $category->name,
            "icon" => $category->icon
          ]) !!})'
          class="inline-flex items-center px-2 py-1 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded transition text-xs">
          <i class="fas fa-edit mr-1"></i> Edit
        </button>
        <button
          onclick="window.categoryManager.deleteItem({{ $category->id }})"
          class="inline-flex items-center px-2 py-1 text-red-500 hover:text-white hover:bg-red-500 border border-red-400 rounded transition text-xs">
          <i class="fas fa-trash mr-1"></i> Delete
        </button>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="4" class="text-center text-gray-400 py-4">No categories found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
@else
<table class="min-w-full bg-white shadow-sm rounded-lg border border-gray-200">
  <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
    <tr>
      <th class="px-4 py-3 text-left">Category</th>
      <th class="px-4 py-3 text-left">Name</th>
      <th class="px-4 py-3 text-left">Slug</th>
      <th class="px-4 py-3 text-right">Actions</th>
    </tr>
  </thead>
  <tbody class="divide-y divide-gray-200 text-gray-700">
    @forelse($subcategories as $subcategory)
    <tr class="hover:bg-gray-50 transition">
      <td class="px-4 py-3">{{ $subcategory->category->name ?? '—' }}</td>
      <td class="px-4 py-3 truncate max-w-[200px]">{{ Str::limit($subcategory->name, 30) }}</td>
      <td class="px-4 py-3 truncate max-w-[200px]">{{ Str::limit($subcategory->slug, 40) }}</td>
      <td class="px-1 md:px-2 py-3 text-right space-x-1 md:space-x-2 min-w-[200px]">
        <button
          onclick='window.categoryManager.openEdit({!! json_encode([
            "id" => $subcategory->id,
            "name" => $subcategory->name,
            "category_id" => $subcategory->category_id
          ]) !!})'
          class="inline-flex items-center px-2 py-1 text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-500 rounded transition text-xs">
          <i class="fas fa-edit mr-1"></i> Edit
        </button>
        <button
          onclick="window.categoryManager.deleteItem({{ $subcategory->id }})"
          class="inline-flex items-center px-2 py-1 text-red-500 hover:text-white hover:bg-red-500 border border-red-400 rounded transition text-xs">
          <i class="fas fa-trash mr-1"></i> Delete
        </button>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="4" class="text-center text-gray-400 py-4">No subcategories found.</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endif

@if($mode == 'category' && method_exists($categories, 'links'))
  <div class="my-2 text-center">
    {!! $categories->appends(request()->except('page'))->onEachSide(1)->links('vendor.pagination.alpine') !!}
  </div>
@elseif($mode == 'subcategory' && method_exists($subcategories, 'links'))
  <div class="my-2 text-center">
    {!! $subcategories->appends(request()->except('page'))->onEachSide(1)->links('vendor.pagination.alpine') !!}
  </div>
@endif

