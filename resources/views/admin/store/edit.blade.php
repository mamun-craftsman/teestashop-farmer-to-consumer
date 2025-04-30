@extends('layouts.admin')

@section('content')
<div class="p-4 max-w-3xl mx-auto mb-16">
  <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
    <i class="fas fa-edit"></i> Edit Store
  </h2>

  <form x-data="storeForm({{ $store->toJson() }})" @submit.prevent="submit" class="space-y-4">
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
        <select x-model="form.division_id" @change="loadLocation('district')" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in divisions" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">District</label>
        <select x-model="form.district_id" @change="loadLocation('upazila')" class="w-full p-2 border rounded bg-secondary-beige">
          <option value="">Select</option>
          <template x-for="item in districts" :key="item.id">
            <option :value="item.id" x-text="item.name"></option>
          </template>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Upazila</label>
        <select x-model="form.upazila_id" @change="loadLocation('union')" class="w-full p-2 border rounded bg-secondary-beige">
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
        <i class="fas fa-save"></i> Update Store
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
function storeForm(initialData) {
  return {
    form: { ...initialData },
    divisions: [], districts: [], upazilas: [], unions: [],

    init() {
      this.loadDivisions();
      if (this.form.division_id) this.loadLocation('district');
      if (this.form.district_id) this.loadLocation('upazila');
      if (this.form.upazila_id) this.loadLocation('union');
    },

    loadDivisions() {
      fetch('/api/divisions')
        .then(r => r.json())
        .then(data => this.divisions = data);
    },

    loadLocation(level) {
      const ids = this.form;
      let url = '';
      if (level === 'district') url = `/api/districts/${ids.division_id}`;
      if (level === 'upazila') url = `/api/subdistricts/${ids.district_id}`;
      if (level === 'union') url = `/api/unions/${ids.upazila_id}`;

      fetch(url)
        .then(r => r.json())
        .then(data => {
          if (level === 'district') this.districts = data;
          if (level === 'upazila') this.upazilas = data;
          if (level === 'union') this.unions = data;
        });
    },

    submit() {
      fetch(`/admin/store/${this.form.id}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: this.toFormData({ ...this.form, _method: 'POST' })
      })
      .then(r => r.json())
      .then(res => {
        if (res.success) {
          Swal.fire({
            icon: 'success',
            title: 'Updated successfully',
            toast: true,
            timer: 2000,
            showConfirmButton: false,
            position: 'top-end'
          });
          setTimeout(() => window.location.href = '/admin/store', 1500);
        } else {
          Swal.fire('Error', 'Something went wrong', 'error');
        }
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