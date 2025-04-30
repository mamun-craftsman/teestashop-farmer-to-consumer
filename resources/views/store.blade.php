@extends('layouts.home')

@section('content')
<div x-data="storeListPage" x-init="init()" class="mb-24 px-1 sm:px-2 md:px-3 lg:px-4">


  <!-- Filters -->
  <div class="bg-white p-2 md:p-4 rounded-md shadow mx-auto max-w-6xl flex flex-col sm:flex-row gap-3 sm:gap-6 items-center justify-center">
    <!-- Division -->
    <select
      x-model="selectedDivision"
      @change="fetchDistricts(); fetchStores()"
      class="w-full sm:w-1/4 border rounded-md px-3 py-2"
    >
      <option value="">All Divisions</option>
      <template x-for="(division, i) in divisions" :key="division.id">
        <option :value="division.id" x-text="division.name"></option>
      </template>
    </select>

    <!-- District -->
    <select
      x-model="selectedDistrict"
      :disabled="!selectedDivision"
      @change="fetchUpazilas(); fetchStores()"
      class="w-full sm:w-1/4 border rounded-md px-3 py-2"
    >
      <option value="">All Districts</option>
      <template x-for="(district, i) in districts" :key="district.id">
        <option :value="district.id" x-text="district.name"></option>
      </template>
    </select>

    <!-- Upazila -->
    <select
      x-model="selectedUpazila"
      :disabled="!selectedDistrict"
      @change="fetchUnions(); fetchStores()"
      class="w-full sm:w-1/4 border rounded-md px-3 py-2"
    >
      <option value="">All Upazilas</option>
      <template x-for="(upa, i) in upazilas" :key="upa.id">
        <option :value="upa.id" x-text="upa.name"></option>
      </template>
    </select>

    <!-- Union -->
    <select
      x-model="selectedUnion"
      :disabled="!selectedUpazila"
      @change="fetchStores()"
      class="w-full sm:w-1/4 border rounded-md px-3 py-2"
    >
      <option value="">All Unions</option>
      <template x-for="(uni, i) in unions" :key="uni.id">
        <option :value="uni.id" x-text="uni.name"></option>
      </template>
    </select>
  </div>

 <!-- Inline Loader (only for grid) -->
 <div x-show="loading" class="flex justify-center py-10" x-cloak>
    <div class="w-12 h-12 border-4 border-green-500 border-t-transparent rounded-full animate-spin"></div>
  </div

  <div x-show="!loading" x-cloak>
	  <!-- Store Grid -->
	  <div  class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-1 sm:gap-2 md:gap-3 lg:gap-4 mt-4 md:mt-6">
		<template x-for="store in stores.data" :key="store.id">
		  <div class="bg-white rounded-lg shadow hover:shadow-md transition p-2 md:p-4 flex flex-col justify-between">
			<div>
			  <h2 class="text-lg font-bold text-gray-800" x-text="store.name"></h2>
			  <p class="text-gray-600 text-sm" x-text="'📞 ' + (store.contact || 'N/A')"></p>
			  <p class="text-gray-500 text-xs mt-1" x-text="store.address"></p>
			</div>
			<div class="flex gap-2 mt-4">
			  <a
				:href="store.map_url"
				target="_blank"
				class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white text-xs py-2 rounded-full"
			  >View on Map</a>
			  <a
				:href="`/shop/${slugify(store.name)}/${store.id}`"
				class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white text-xs py-2 rounded-full"
				>
				Shop Now
			</a>
	
			</div>
		  </div>
		</template>
	  </div>
	
	  <!-- Empty State -->
	  <div x-show="!loading && stores.data.length === 0" class="text-center py-20 text-gray-500" x-cloak>
		<svg class="mx-auto mb-4 w-12 h-12 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
		  <path stroke-linecap="round" stroke-linejoin="round"
			d="M9.75 9.75h.008v.008H9.75V9.75z
			   M14.25 9.75h.008v.008H14.25V9.75z
			   M9 13.5c.75.75 1.5 1.5 3 1.5
				 s2.25-.75 3-1.5
			   m-9 6.75h12
			   a2.25 2.25 0 002.25-2.25V6.75
			   A2.25 2.25 0 0018 4.5H6
			   a2.25 2.25 0 00-2.25 2.25v11.25
			   A2.25 2.25 0 006 20.25z" />
		</svg>
		<p class="text-lg">Currently we don’t have a store in your area.</p>
		<p class="text-sm mt-1">But we will be there soon. Thank you! 💚</p>
	  </div>
	
	  <!-- Pagination -->
	  <div x-show="stores.data.length > 0 && !loading" class="flex justify-center mt-6" x-cloak>
		<template x-for="page in stores.last_page" :key="page">
		  <button
			@click="fetchStores(page)"
			:class="page === stores.current_page
			  ? 'bg-green-600 text-white'
			  : 'bg-gray-200 text-gray-700 hover:bg-green-500 hover:text-white'"
			class="mx-1 px-3 py-1 rounded text-sm"
		  ><span x-text="page"></span></button>
		</template>
	  </div>

  </div>


</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('storeListPage', () => ({
    divisions: [], districts: [], upazilas: [], unions: [],
    selectedDivision: '', selectedDistrict: '', selectedUpazila: '', selectedUnion: '',
    stores: { data: [], current_page: 1, last_page: 1, total: 0 },
    loading: false,

    async init() {
      await this.fetchDivisions();
      await this.fetchStores();
    },

    async fetchDivisions() {
      const res = await fetch('/api/divisions');
      this.divisions = await res.json();       // raw array
    },
	slugify(text) {
		return text
		.toString()
		.trim()
		.toLowerCase()
		.replace(/[^a-z0-9]+/g, '-')  // anything non-alnum → hyphen
		.replace(/(^-|-$)/g, '');     // trim leading/trailing hyphens
	},

    async fetchDistricts() {
      this.districts = []; this.upazilas = []; this.unions = [];
      this.selectedDistrict = this.selectedUpazila = this.selectedUnion = '';
      if (!this.selectedDivision) return;
      const res = await fetch(`/api/districts/${this.selectedDivision}`);
      this.districts = await res.json();      // raw array
    },

    async fetchUpazilas() {
      this.upazilas = []; this.unions = [];
      this.selectedUpazila = this.selectedUnion = '';
      if (!this.selectedDistrict) return;
      const res = await fetch(`/api/subdistricts/${this.selectedDistrict}`);
      this.upazilas = await res.json();       // raw array
    },

    async fetchUnions() {
      this.unions = [];
      this.selectedUnion = '';
      if (!this.selectedUpazila) return;
      const res = await fetch(`/api/unions/${this.selectedUpazila}`);
      this.unions = await res.json();         // raw array
    },

    async fetchStores(page = 1) {
      this.loading = true;
      try {
        const params = new URLSearchParams({
          page,
          division_id: this.selectedDivision,
          district_id: this.selectedDistrict,
          upazila_id: this.selectedUpazila,
          union_id: this.selectedUnion
        });
        const res = await fetch(`/api/stores?${params.toString()}`);
        const json = await res.json();
        this.stores = json.stores;             // as before
      } catch (e) {
        console.error(e);
      } finally {
        this.loading = false;
      }
    }

  }));
});
</script>
@endpush
