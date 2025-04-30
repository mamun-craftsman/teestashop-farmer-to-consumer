@extends('layouts.admin')

@section('content')
<div x-data="storeManager()" x-init="init()" class="p-2 sm:p-4">

  <!-- Filter and Search -->
  <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 mb-4">
    <select x-model="filters.division_id" @change="fetchLocations('district')"
            class="border p-2 rounded bg-secondary-beige">
      <option value="">Division</option>
      <template x-for="d in divisions" :key="d.id">
        <option :value="d.id" x-text="d.name"></option>
      </template>
    </select>
    <select x-model="filters.district_id" @change="fetchLocations('upazila')"
            class="border p-2 rounded bg-secondary-beige">
      <option value="">District</option>
      <template x-for="d in districts" :key="d.id">
        <option :value="d.id" x-text="d.name"></option>
      </template>
    </select>
    <select x-model="filters.upazila_id" @change="fetchLocations('union')"
            class="border p-2 rounded bg-secondary-beige">
      <option value="">Upazila</option>
      <template x-for="u in upazilas" :key="u.id">
        <option :value="u.id" x-text="u.name"></option>
      </template>
    </select>
    <select x-model="filters.union_id" class="border p-2 rounded bg-secondary-beige">
      <option value="">Union</option>
      <template x-for="u in unions" :key="u.id">
        <option :value="u.id" x-text="u.name"></option>
      </template>
    </select>
  </div>

  <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
    <input type="text" x-model="search" @input.debounce.500ms="fetchStores"
           placeholder="Search store by name/contact..."
           class="px-3 py-2 border border-light-gray rounded w-full sm:w-1/2 bg-secondary-beige">
	<a href="{{ route('store.create') }}"
		class="bg-primary-green text-white px-4 py-2 rounded text-sm flex items-center gap-1">
		<i class="fas fa-plus"></i> Add Store
	</a>
		
  </div>

  <!-- Store List -->
  <div id="store-list"></div>

  <!-- Pagination Loaded via Partial -->
</div>
@endsection

@push('scripts')
<script>
  function storeManager() {
    return {
      filters: { division_id: '', district_id: '', upazila_id: '', union_id: '' },
      divisions: [], districts: [], upazilas: [], unions: [],
      search: '',
      openForm: false,

      init() {
        this.fetchDivisions();
        this.fetchStores();
        window.storeManager = this;
      },

      fetchDivisions() {
        fetch('/api/divisions')
          .then(res => res.json())
          .then(data => this.divisions = data);
      },

      fetchLocations(level) {
        const ids = this.filters;
        let url = '';
        if (level === 'district') url = `/api/districts/${ids.division_id}`;
        if (level === 'upazila') url = `/api/subdistricts/${ids.district_id}`;
        if (level === 'union') url = `/api/unions/${ids.upazila_id}`;

        fetch(url)
          .then(res => res.json())
          .then(data => {
            if (level === 'district') this.districts = data;
            if (level === 'upazila') this.upazilas = data;
            if (level === 'union') this.unions = data;
            this.fetchStores();
          });
      },

      fetchStores(page = 1) {
  const params = new URLSearchParams({ ...this.filters, search: this.search });
  fetch(`/admin/store/partials/list?page=${page}&${params}`)
    .then(res => res.text())
    .then(html => {
      document.getElementById('store-list').innerHTML = html;

      // Bind click event to new pagination links
      document.querySelectorAll('.pagination-link').forEach(link => {
        link.addEventListener('click', e => {
          e.preventDefault();
          const page = e.target.closest('a').dataset.page;
          if (page) this.fetchStores(page);
        });
      });
    });
},
confirmDelete(id) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'This store will be permanently deleted!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then(result => {
    if (result.isConfirmed) {
      fetch(`/admin/store/${id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            toast: true,
            timer: 1500,
            showConfirmButton: false,
            position: 'top-end'
          });
          this.fetchStores(); // Refresh list
        } else {
          Swal.fire('Error', 'Something went wrong!', 'error');
        }
      });
    }
  });
},

    };
  }
</script>
@endpush
