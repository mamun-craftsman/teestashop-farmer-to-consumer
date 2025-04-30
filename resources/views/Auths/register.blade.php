@extends('layouts.home')
@section('content')
	<!-- Registration Role Selection Section -->
<section x-data="{ selected: null, requirements: {
    'Farmer': ['NID or Birth Registration No', 'Mobile Number', 'Passport size photo of clear face'],
    'Consumer': ['Valid E-mail'],
    'Agent': ['Phone number', 'Passport size photo of clear face'],
    'Store Manager': ['NID', 'Passport size photo of clear face', 'Contact Number'],
    'Business (Medium)': ['Trade License', 'Business Address', 'Contact Number'],
    'Business (Small)': ['NID', 'Mobile Number', 'Shop Address']
  },
  links: {
    'Farmer': '{{route('farmers.register')}}',
    'Consumer': '{{route('consumer.register')}}',
    'Agent': '{{route('agents.register')}}',
    'Store Manager': '{{route('storeManagers.register')}}',
    'Business (Medium)': '{{route('mediumBusiness.register')}}',
    'Business (Small)': '{{route('smallBusiness.register')}}'
  } }"
  class="mt-6 py-3" x-init="$watch('selected', value => { if(value) $nextTick(() => document.getElementById('requirements').scrollIntoView({ behavior: 'smooth' })); })">
    <h2 class="text-xl font-semibold text-dark-brown mb-4 text-center">I want to be a</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <template x-for="(role, index) in Object.keys(requirements)" :key="index">
        <div @click="selected = role" class="flex items-center space-x-4 p-4  cursor-pointer transition border shadow"
             :class="selected == role ? 'bg-primary-green text-white ring-2 ring-offset-2 ring-green-700' : 'bg-card-background text-dark-gray opacity-40'">
          <img :src="'{{asset('icons/register')}}' + role.charAt(0) +'.png'" class="w-12 h-12 rounded-full object-cover object-center" alt="">
          <span class="text-base font-medium" x-text="role"></span>
        </div>
      </template>
    </div>

    <!-- Requirements & Link -->
    <div id="requirements" x-cloak x-show="selected" x-transition class="mt-6 p-4 bg-white border  shadow">
      <p class="text-sm text-dark-gray mb-2">You've selected: <strong x-text="selected"></strong></p>
      <p class="text-sm mb-2">Please check the requirements before registering:</p>
      <ul class="list-disc list-inside text-left text-sm text-dark-gray mb-4" x-show="selected">
        <template x-for="(item, i) in requirements[selected]" :key="i">
          <li x-text="item"></li>
        </template>
      </ul>
      <a :href="links[selected]" class="mt-3 inline-block px-4 py-2 bg-action-button text-white rounded hover:bg-green-700 transition">
        Go to Registration Form
      </a>
    </div>
  </section>

@endsection