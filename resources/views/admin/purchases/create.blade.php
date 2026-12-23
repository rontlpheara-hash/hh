@extends('layouts.admin')
@section('title', 'កត់ត្រាការទិញចូល')
@section('heading', 'កត់ត្រាការទិញចូល')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    @if ($suppliers->isEmpty() || $products->isEmpty())
        <div class="alert error">ត្រូវមានអ្នកផ្គត់ផ្គង់ និងទំនិញយ៉ាងតិចមួយ មុនពេលកត់ត្រាការទិញចូល។</div>
        <div class="actions">
            @if ($suppliers->isEmpty())<a class="btn" href="{{ route('admin.suppliers.create') }}">បង្កើតអ្នកផ្គត់ផ្គង់</a>@endif
            @if ($products->isEmpty())<a class="btn secondary" href="{{ route('admin.products.create') }}">បង្កើតទំនិញ</a>@endif
        </div>
    @else
        <form method="post" action="{{ route('admin.purchases.store') }}" id="purchase-form">
            @csrf
            <div class="form-grid">
                <div class="field"><label for="supplier_id">អ្នកផ្គត់ផ្គង់ *</label><select id="supplier_id" name="supplier_id" required><option value="">ជ្រើសរើស</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>@endforeach</select></div>
                <div class="field"><label for="purchased_at">កាលបរិច្ឆេទ *</label><input id="purchased_at" name="purchased_at" type="date" value="{{ old('purchased_at', now()->format('Y-m-d')) }}" required></div>
            </div>
            <h2>មុខទំនិញ</h2>
            <div id="purchase-lines" class="line-stack"></div>
            <template id="purchase-line-template">
                <div class="line-item card-lite">
                    <div class="field"><label>ទំនិញ</label><select name="items[__INDEX__][product_id]" required>@foreach ($products as $product)<option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }}) — ស្តុក {{ $product->quantity }}</option>@endforeach</select></div>
                    <div class="field"><label>ចំនួន</label><input name="items[__INDEX__][quantity]" type="number" min="1" max="1000000" value="1" required></div>
                    <div class="field"><label>ថ្លៃដើម/ឯកតា (USD)</label><input name="items[__INDEX__][unit_cost_usd]" type="number" step="0.01" min="0" max="99999999.99" value="0.00" required></div>
                    <button class="btn danger remove-line" type="button">ដកជួរ</button>
                </div>
            </template>
            <button class="btn secondary" type="button" id="add-line">+ បន្ថែមជួរ</button>
            <div class="field" style="max-width:500px;margin-top:18px"><label for="notes">កំណត់ចំណាំ</label><input id="notes" name="notes" value="{{ old('notes') }}" maxlength="500"></div>
            <div class="row spread total-box"><span>សរុបប្រហែល</span><strong id="purchase-total">$0.00</strong></div>
            <div class="actions" style="margin-top:18px"><button class="btn" type="submit">រក្សាទុក និងបន្ថែមស្តុក</button><a class="btn secondary" href="{{ route('admin.purchases.index') }}">បោះបង់</a></div>
        </form>
        <script>
            (() => {
                const list = document.getElementById('purchase-lines');
                const template = document.getElementById('purchase-line-template');
                let nextIndex = 0;
                const addLine = () => {
                    const row = template.content.cloneNode(true);
                    row.querySelectorAll('[name]').forEach((input) => input.name = input.name.replace('__INDEX__', nextIndex));
                    nextIndex++;
                    list.appendChild(row);
                    calculateTotal();
                };
                const calculateTotal = () => {
                    let total = 0;
                    list.querySelectorAll('.line-item').forEach((row) => {
                        const quantity = Number(row.querySelector('[name$="[quantity]"]').value || 0);
                        const price = Number(row.querySelector('[name$="[unit_cost_usd]"]').value || 0);
                        total += quantity * price;
                    });
                    document.getElementById('purchase-total').textContent = '$' + total.toFixed(2);
                };
                list.addEventListener('input', calculateTotal);
                list.addEventListener('click', (event) => {
                    if (event.target.classList.contains('remove-line')) {
                        if (list.querySelectorAll('.line-item').length > 1) event.target.closest('.line-item').remove();
                        calculateTotal();
                    }
                });
                document.getElementById('add-line').addEventListener('click', addLine);
                addLine();
            })();
        </script>
    @endif
</section>
@endsection
