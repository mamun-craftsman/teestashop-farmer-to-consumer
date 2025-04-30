@extends('layouts.admin')

@section('content')
<div class="p-4 max-w-3xl mx-auto mb-16">
  <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
    <i class="fas fa-plus"></i> Add New Store
  </h2>

  <form x-data="storeForm()" @submit.prevent="submit" class="space-y-4">
    <div>
      <label class="block text-sm font-medium mb-1">Store Name <span class="text-red-500">*</span></label>
      <input type="text" x-model="form.name" class="w-full p-2 border rounded bg-secondary-beige" required>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Contact</label>
      <input type="text" x-model="form.contact" class="w-full p-2 border rounded bg-secondary-beige">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
      <div>
        <label class="block text-sm font-medium mb-1">Division</label>
        <select x-model="form.division_id" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in divisions" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">District</label>
        <select x-model="form.district_id" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in districts" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Upazila</label>
        <select x-model="form.upazila_id" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in upazilas" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Union</label>
        <select x-model="form.union_id" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in unions" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Address</label>
      <textarea x-model="form.address" rows="2" class="w-full p-2 border rounded bg-secondary-beige"></textarea>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Map URL</label>
      <input type="url" x-model="form.map_url" class="w-full p-2 border rounded bg-secondary-beige">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Status</label>
      <select x-model="form.status" class="w-full p-2 border rounded bg-secondary-beige">
        <option value="Open">Open</option>
        <option value="Closed">Closed</option>
      </select>
    </div>

    <div class="text-right">
      <button type="submit" class="bg-primary-green text-white px-4 py-2 rounded">
        <i class="fas fa-save"></i> Save Store
      </button>
    </div>
  </form>
</div>
@endsection


@push('scripts')
<script>
function storeForm() {
  return {
    form: {
      name: '',
      contact: '',
      division_id: '',
      district_id: '',
      upazila_id: '',
      union_id: '',
      address: '',
      map_url: '',
      status: 'Open'
    },
    divisions: [], districts: [], upazilas: [], unions: [],

    init() {
      this.fetchDivisions();

      // watch for division -> district change
      this.$watch('form.division_id', (id) => {
        this.form.district_id = '';
        this.form.upazila_id = '';
        this.form.union_id = '';
        if (id) this.fetchDistricts(id);
        else this.districts = [];
      });

      // watch for district -> upazila change
      this.$watch('form.district_id', (id) => {
        this.form.upazila_id = '';
        this.form.union_id = '';
        if (id) this.fetchUpazilas(id);
        else this.upazilas = [];
      });

      // watch for upazila -> union change
      this.$watch('form.upazila_id', (id) => {
        this.form.union_id = '';
        if (id) this.fetchUnions(id);
        else this.unions = [];
      });
    },

    fetchDivisions() {
      fetch('/api/divisions')
        .then(res => res.json())
        .then(data => this.divisions = data);
    },
    fetchDistricts(divisionId) {
      fetch(`/api/districts/${divisionId}`)
        .then(res => res.json())
        .then(data => this.districts = data);
    },
    fetchUpazilas(districtId) {
      fetch(`/api/subdistricts/${districtId}`)
        .then(res => res.json())
        .then(data => this.upazilas = data);
    },
    fetchUnions(upazilaId) {
      fetch(`/api/unions/${upazilaId}`)
        .then(res => res.json())
        .then(data => this.unions = data);
    },

	submit() {
  fetch('/admin/store', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: this.toFormData(this.form)
  })
  .then(res => res.json())
  .then(res => {
    if (res.success) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Store created successfully!',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
      });
      setTimeout(() => window.location.href = '/admin/store', 2600); // Slight delay for toast
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: res.message || 'Failed to create store.',
      });
    }
  })
  .catch(() => {
    Swal.fire({
      icon: 'error',
      title: 'Unexpected Error',
      text: 'Please try again later.',
    });
  });
},


    toFormData(data) {
      const formData = new FormData();
      Object.entries(data).forEach(([key, val]) => formData.append(key, val));
      return formData;
    }
  }
}
</script>
@endpush

