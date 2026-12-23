@extends('layouts.admin')
@section('title', 'លក់ទំនិញ')
@section('heading', 'លក់ទំនិញ')
@section('subheading', 'POS · តម្លៃគិតជា USD · ទូទាត់ជា USD និង/ឬ KHR')
@section('body') @include('layouts.pos-nav') @endsection
@section('content')
@if (! $exchangeRate)
    <div class="alert error">Admin មិនទាន់កំណត់អត្រាប្តូរប្រាក់ទេ។ @if (auth()->user()->isAdmin())<a href="{{ route('admin.settings.edit') }}">កំណត់ឥឡូវនេះ</a>@else សូមទាក់ទង Admin។@endif</div>
@endif
@if ($products->isEmpty())
    <section class="card"><h2>មិនមានទំនិញក្នុងស្តុក</h2><p class="muted">បន្ថែមស្តុកតាមរយៈការទិញចូល ឬការកែសម្រួលស្តុក មុនពេលលក់។</p></section>
@else
<form method="post" action="{{ route('pos.sales.store') }}" id="pos-form">
    @csrf
    <div class="pos-grid">
        <section class="card">
            <div class="row spread"><h2>កន្ត្រកទំនិញ</h2><button class="btn secondary" type="button" id="add-sale-line">+ បន្ថែមទំនិញ</button></div>
            <div id="sale-lines" class="line-stack"></div>
            <template id="sale-line-template">
                <div class="line-item card-lite">
                    <div class="field"><label>ទំនិញ</label><select name="items[__INDEX__][product_id]" required>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->selling_price_usd }}" data-stock="{{ $product->quantity }}">{{ $product->name }} ({{ $product->sku }}) · {{ $product->quantity }} នៅសល់ · ${{ number_format((float) $product->selling_price_usd, 2) }}</option>
                        @endforeach
                    </select></div>
                    <div class="field"><label>ចំនួន</label><input name="items[__INDEX__][quantity]" type="number" min="1" max="1000000" value="1" required></div>
                    <div class="line-subtotal">$0.00</div>
                    <button class="btn danger remove-line" type="button" aria-label="ដកទំនិញ">ដក</button>
                </div>
            </template>
            <div class="field" style="max-width:480px;margin-top:18px">
                <label for="customer_id">អតិថិជន (ស្រេចចិត្ត)</label>
                <select id="customer_id" name="customer_id"><option value="">អតិថិជនទូទៅ</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->name }}{{ $customer->phone ? ' · '.$customer->phone : '' }}</option>@endforeach</select>
            </div>
        </section>
        <section class="card checkout">
            <h2>សរុប និងទូទាត់</h2>
            <div class="amount-block"><span class="muted">សរុបដុល្លារ</span><strong id="sale-total-usd">$0.00</strong></div>
            <div class="amount-block"><span class="muted">សរុបប្រហែលជារៀល</span><strong id="sale-total-khr">៛0</strong></div>
            <p class="muted">អត្រាប្តូរ៖ 1 USD = {{ $exchangeRate ? number_format((int) $exchangeRate) : '—' }} KHR</p>
            <div class="field"><label for="paid_usd">ទទួលជា USD</label><input id="paid_usd" name="paid_usd" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('paid_usd') }}" placeholder="0.00"></div>
            <div class="field"><label for="paid_khr">ទទួលជា KHR</label><input id="paid_khr" name="paid_khr" type="number" min="0" max="999999999999" step="1" value="{{ old('paid_khr') }}" placeholder="0"></div>
            <div class="amount-block change"><span class="muted">អាប់ជាដុល្លារ (ប្រហែល)</span><strong id="change-usd">$0.00</strong></div>
            <button class="btn" type="submit" style="width:100%;margin-top:16px" @disabled(! $exchangeRate)>បញ្ចប់ការលក់ និងបោះពុម្ពវិក្កយបត្រ</button>
            @if (auth()->user()->isAdmin())<a class="btn secondary" style="width:100%;margin-top:8px" href="{{ route('admin.sales.index') }}">មើលប្រវត្តិលក់</a>@endif
        </section>
    </div>
</form>
<script>
    (() => {
        const list = document.getElementById('sale-lines');
        const template = document.getElementById('sale-line-template');
        const rate = Number(@json((int) ($exchangeRate ?? 0)));
        let nextIndex = 0;
        const addLine = () => {
            const row = template.content.cloneNode(true);
            row.querySelectorAll('[name]').forEach((input) => input.name = input.name.replace('__INDEX__', nextIndex));
            nextIndex++;
            list.appendChild(row);
            calculate();
        };
        const calculate = () => {
            let total = 0;
            list.querySelectorAll('.line-item').forEach((row) => {
                const select = row.querySelector('select');
                const quantity = Number(row.querySelector('[name$="[quantity]"]').value || 0);
                const price = Number(select.selectedOptions[0]?.dataset.price || 0);
                const lineTotal = price * quantity;
                row.querySelector('.line-subtotal').textContent = '$' + lineTotal.toFixed(2);
                total += lineTotal;
            });
            document.getElementById('sale-total-usd').textContent = '$' + total.toFixed(2);
            document.getElementById('sale-total-khr').textContent = '៛' + (rate ? Math.round(total * rate).toLocaleString('en-US') : '0');
            const paidUsd = Number(document.getElementById('paid_usd').value || 0);
            const paidKhr = Number(document.getElementById('paid_khr').value || 0);
            const change = Math.max(0, paidUsd + (rate ? paidKhr / rate : 0) - total);
            document.getElementById('change-usd').textContent = '$' + change.toFixed(2);
        };
        list.addEventListener('input', calculate);
        list.addEventListener('change', calculate);
        list.addEventListener('click', (event) => {
            if (event.target.classList.contains('remove-line')) {
                if (list.querySelectorAll('.line-item').length > 1) event.target.closest('.line-item').remove();
                calculate();
            }
        });
        document.getElementById('add-sale-line').addEventListener('click', addLine);
        document.getElementById('paid_usd').addEventListener('input', calculate);
        document.getElementById('paid_khr').addEventListener('input', calculate);
        addLine();
    })();
</script>
@endif
@endsection
