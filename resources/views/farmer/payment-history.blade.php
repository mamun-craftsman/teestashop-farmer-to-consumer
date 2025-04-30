@extends('layouts.farmer')

@section('content')
<div x-data="paymentHistory({{ auth()->id() }})" class="p-1 md:p-3 mb-16">
    <h2 class="text-xl font-bold text-dark-brown mb-4">💸 Your Payment History</h2>

    <input type="text" x-model="searchTerm" @input.debounce.500="fetchHistory()"
           placeholder="Search by name or phone..."
           class="w-full p-2 border border-light-gray rounded text-sm mb-4">

    <!-- 🔄 Loader -->
    <div x-show="loading" class="text-center text-gray-500 text-sm">Fetching records...</div>

    <div x-show="!loading && payments.length === 0"
         class="text-center text-sm text-gray-500">
        No records found.
    </div>

    <!-- ✅ History List -->
    <div class="space-y-1 md:space-y-3" x-show="!loading && payments.length > 0">
        <template x-for="payment in payments" :key="payment.id">
            <div class="bg-white shadow-sm border border-gray-100 rounded p-3 text-sm">
                <p class="text-dark-brown leading-snug font-medium" x-text="payment.message"></p>
                <p class="text-xs text-gray-500 mt-1" x-text="payment.date"></p>
            </div>
        </template>

        <!-- 🔢 Pagination -->
        <div class="mt-4 flex flex-wrap justify-center gap-2" x-html="paginationLinks"></div>
    </div>
</div>

<!-- Alpine Logic -->
<script>
function paymentHistory(userId) {
    return {
        payments: [],
        searchTerm: '',
        paginationLinks: '',
        loading: false,

        init() {
            this.fetchHistory();
        },

        fetchHistory(url = null) {
            this.loading = true;
            const query = `?search=${this.searchTerm}`;
            const fetchUrl = url || `/product/payment/history/${userId}${query}`;

            fetch(fetchUrl)
                .then(res => res.json())
                .then(data => {
                    this.payments = data.data || [];
                    this.renderPagination(data.links);
                    this.loading = false;
                });
        },

        renderPagination(links) {
            let html = '';
            (links || []).forEach(link => {
                if (link.url) {
                    html += `<a href="#" @click.prevent="fetchHistory('${link.url}')"
                        class="px-3 py-1 border rounded text-xs ${link.active ? 'bg-green-200 font-semibold' : ''}">
                        ${link.label.replace('&laquo;', '«').replace('&raquo;', '»')}
                    </a>`;
                }
            });
            this.paginationLinks = html;
        }
    }
}
</script>
@endsection
