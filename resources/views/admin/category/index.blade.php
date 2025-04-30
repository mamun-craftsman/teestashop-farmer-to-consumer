@extends('layouts.admin')

@section('content')
    <div x-data="categoryManager()" x-init="init()" class="py-2 px-1 md:p-4">
        <!-- Toggle Header -->
        <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
            <div class="flex space-x-2">
                <button :class="mode==='category'? 'bg-action-button text-white':'bg-secondary-beige text-dark-brown'"
                        @click="switchMode('category')"
                        class="px-4 py-2 rounded font-semibold text-sm flex items-center gap-1">
                    <i class="fas fa-layer-group"></i> Category
                </button>
                <button :class="mode==='subcategory'? 'bg-action-button text-white':'bg-secondary-beige text-dark-brown'"
                        @click="switchMode('subcategory')"
                        class="px-4 py-2 rounded font-semibold text-sm flex items-center gap-1">
                    <i class="fas fa-sitemap"></i> Subcategory
                </button>
            </div>
            <div class="flex flex-wrap gap-2 justify-end">
                <input type="text" x-model="search" @input.debounce.500ms="fetchItems" placeholder="Search..."
                       class="px-3 py-2 border border-light-gray rounded w-full sm:w-60 bg-secondary-beige">
                <button @click="openAdd()"
                        class="bg-primary-green text-white px-4 py-2 rounded text-sm flex items-center gap-1">
                    <i class="fas fa-plus"></i> Add <span x-text="mode"></span>
                </button>
            </div>
        </div>

        <!-- List Container -->
        <div id="list-container" class="overflow-x-auto"></div>

        <!-- Modal -->
        <div x-show="showModal" x-cloak
             class="fixed inset-0 bg-black bg-opacity-40 z-50 flex items-center justify-center px-1 md:px-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md sm:max-w-lg p-6 relative min-h-[70vh] overflow-hidden">
                <button @click="closeModal()" class="absolute top-2 right-2 text-red-500 text-xl hover:text-red-700">
                    <i class="fas fa-times-circle"></i>
                </button>
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i :class="editId ? 'fas fa-edit':'fas fa-plus'"></i>
                    <span x-text="editId ? 'Edit':'Add'"></span> <span x-text="mode"></span>
                </h3>
                <form @submit.prevent="saveItem()" enctype="multipart/form-data">
                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block mb-1 font-semibold text-sm">Name</label>
                        <input type="text" x-model="form.name" required placeholder="Write name"
                               class="w-full px-3 py-2 border rounded bg-secondary-beige focus:ring-2 focus:ring-primary-green">
                    </div>
                    <!-- Image for Category -->
                    <template x-if="mode==='category'">
                        <div class="mb-4">
                            <label class="block mb-1 font-semibold text-sm">Icon</label>
                            <input type="file" x-ref="imageInput" @change="handleImage"
                                   class="w-full border p-2 rounded bg-secondary-beige">
                            <template x-if="form.icon">
                                <img :src="form.icon" alt="Icon" class="mt-2 w-16 h-16 rounded object-cover border">
                            </template>
                        </div>
                    </template>
                    <!-- Category selector for Subcategory -->
                    <template x-if="mode==='subcategory'">
                        <div class="mb-4">
                            <label class="block mb-1 font-semibold text-sm">Category</label>
                            <select x-ref="categorySelect" x-model="form.category_id" required
                                    class="w-full border p-2 rounded bg-secondary-beige">
                                <option value="" disabled>Search category...</option>
                                <template x-for="cat in allCategories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name"></option>
                                </template>
                            </select>
                        </div>
                    </template>
                    <!-- Submit -->
                    <button type="submit"
                            class="w-full bg-action-button text-white px-4 py-2 rounded">
                        <i class="fas fa-save mr-1"></i><span x-text="editId ? 'Update':'Save'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
  function categoryManager() {
      return {
          mode: 'category',
          search: '',
          showModal: false,
          editId: null,
          form: { name: '', image: null, category_id: '', icon: null },
          allCategories: [],
          tomSelectInstance: null,
  
          init() {
              window.categoryManager = this;
              this.fetchItems();
              this.fetchCategories();
              this.$watch('showModal', value => {
                  document.body.style.overflow = value ? 'hidden' : '';
              });
          },
  
          initSelect(el) {
              this.$nextTick(() => {
                  // destroy existing instance
                  if (this.tomSelectInstance) {
                      this.tomSelectInstance.destroy();
                      this.tomSelectInstance = null;
                  }
                  // initialise new
                  this.tomSelectInstance = new TomSelect(el, {
                      placeholder: 'Select category...',
                      allowEmptyOption: true,
                      onChange: value => { this.form.category_id = value; }
                  });
                  // set value if editing
                  if (this.form.category_id) {
                      this.tomSelectInstance.setValue(this.form.category_id);
                  }
              });
          },
  
          switchMode(type) {
              this.mode = type;
              this.search = '';
              this.fetchItems();
          },
  
          fetchItems(page = 1) {
              fetch(`/admin/category/partials/${this.mode}?search=${this.search}&page=${page}`)
                  .then(res => res.text())
                  .then(html => {
                      document.getElementById('list-container').innerHTML = html;
                      window.categoryManager = this;
                      document.querySelectorAll('.pagination-link').forEach(link => {
                          link.addEventListener('click', e => {
                              e.preventDefault();
                              this.fetchItems(e.target.closest('a').dataset.page);
                          });
                      });
                  });
          },
  
          fetchCategories() {
              fetch('/admin/category/json')
                  .then(res => res.json())
                  .then(data => this.allCategories = data);
          },
  
          openAdd() {
              this.resetForm();
              this.showModal = true;
              this.$nextTick(() => {
                  if (this.mode === 'subcategory') this.initSelect(this.$refs.categorySelect);
              });
          },
  
          openEdit(item) {
              this.editId = item.id;
              this.form.name = item.name;
              this.form.icon = item.icon && item.icon.length ?
                  (item.icon.startsWith('http') ? item.icon : `/storage/${item.icon}`) : null;
              this.form.category_id = item.category_id || '';
              this.showModal = true;
              this.$nextTick(() => {
                  if (this.mode === 'subcategory') this.initSelect(this.$refs.categorySelect);
              });
          },
  
          closeModal() {
              this.showModal = false;
              this.clearFile();
              // clean tomselect
              if (this.tomSelectInstance) {
                  this.tomSelectInstance.clear();
                  this.tomSelectInstance.destroy();
                  this.tomSelectInstance = null;
              }
          },
  
          handleImage(e) {
              this.form.image = e.target.files[0];
              this.form.icon = URL.createObjectURL(this.form.image);
          },
  
          clearFile() {
              if (this.$refs.imageInput) this.$refs.imageInput.value = null;
              this.form.image = null;
              this.form.icon = null;
          },
  
          deleteItem(id) {
              Swal.fire({
                  title: 'Are you sure?',
                  text: "This action can't be undone!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonText: 'Yes, delete it!'
              }).then(result => {
                  if (result.isConfirmed) {
                      fetch(`/admin/category/${this.mode}/${id}`, {
                          method: 'DELETE',
                          headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                      })
                      .then(res => {
                          if (res.ok) this.fetchItems();
                          else Swal.fire('Error','Delete failed','error');
                      })
                      .catch(() => Swal.fire('Error','Connection failed','error'));
                  }
              });
          },
  
          saveItem() {
              const url = this.editId ?
                  `/admin/category/${this.mode}/${this.editId}` :
                  `/admin/category/${this.mode}`;
              const fd = new FormData();
              fd.append('name', this.form.name);
              if (this.mode === 'category') {
                  if (this.form.image) fd.append('icon', this.form.image);
              } else {
                  fd.append('category_id', this.form.category_id);
              }
  
              fetch(url, {
                  method: 'POST',
                  headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                  body: fd
              })
              .then(async res => {
                  const data = await res.json().catch(() => ({}));
                  if (!res.ok) {
                      if (res.status === 422 && data.errors) {
                          const msgs = Object.values(data.errors).flat().join('<br>');
                          return Swal.fire({ icon:'error', title:'Validation Error', html:msgs });
                      }
                      return Swal.fire('Error', data.message||'Save failed','error');
                  }
                  Swal.fire({ icon:'success', title:'Saved!', toast:true, position:'top-end', timer:1500, showConfirmButton:false });
                  this.closeModal(); this.fetchItems();
              })
              .catch(() => Swal.fire('Error','Connection failed','error'));
          },
  
          resetForm() {
              this.form = { name:'', image:null, category_id:'', icon:null };
              this.editId = null;
          }
      };
  }
  </script>
  
  
@endpush
