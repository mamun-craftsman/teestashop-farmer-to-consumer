@extends('layouts.home')
@section('content')
<div class="max-w-md mx-auto bg-card-background p-1 sm:p-3 xl:p-5 sm:my-4 sm:rounded-xl shadow text-dark-gray" x-data="{ remember: false }">
	<h2 class="text-xl font-bold text-dark-brown mb-4 mt-5 text-center">🔐 Login</h2>
  
	<form method="POST" action="/login" class="space-y-2 md:space-y-4 xl:space-y-5">
	  @csrf
  
	  <!-- Identifier -->
	  <div>
		<label for="identifier" class="block text-sm font-medium text-dark-brown mb-1">
		  🪪 Email/Phone
		</label>
		<input type="text" id="identifier" name="identifier"
			   autocomplete="username"
			   placeholder="email or phone"
			   class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green"
			   required>
	  </div>
  
	  <!-- Password -->
	  <div>
		<label for="password" class="block text-sm font-medium text-dark-brown mb-1">
		  🔒 Password
		</label>
		<input type="password" id="password" name="password"
			   autocomplete="current-password"
			   placeholder="••••••••"
			   class="w-full px-4 py-2 rounded bg-secondary-beige border border-light-gray focus:outline-none focus:ring-2 focus:ring-primary-green"
			   required>
	  </div>
  
	  <!-- Remember + Forgot -->
	  <div class="flex items-center justify-between text-sm">
		<label class="inline-flex items-center space-x-2">
		  <input type="checkbox" name="remember" x-model="remember"
				 class="rounded border-light-gray text-primary-green">
		  <span class="text-dark-gray">Remember me</span>
		</label>
		<a href="/forgot-password" class="text-primary-green hover:underline">Forgot Password?</a>
	  </div>
  
	  <!-- Submit -->
	  <div>
		<button type="submit"
				class="w-full bg-action-button hover:bg-[#3B5A40] text-white font-semibold px-4 py-2 rounded-lg">
		  Login
		</button>
	  </div>
  
	  <!-- Register CTA -->
	  <p class="text-sm text-center">
		Not registered?
		<a href="/register" class="text-primary-green font-semibold hover:underline">Create an account</a>
	  </p>
	</form>
  </div>
  
@endsection
@push('scripts')
<script>
	function loginForm() {
	  return {
		form: {
		  identifier: '',
		  password: '',
		  remember: false
		},
		errors: {},
  
		submit() {
		  this.errors = {}
  
		  if (!this.form.identifier) {
			this.errors.identifier = "Email or phone is required"
		  }
  
		  if (!this.form.password) {
			this.errors.password = "Password is required"
		  }
  
		  if (Object.keys(this.errors).length === 0) {
			// Example for now
			alert("Login request ready to send")
  
			// Here you'd use fetch/ajax to send to backend route
			// or just trigger normal Laravel login route
		  }
		}
	  }
	}
  </script>
  
@endpush