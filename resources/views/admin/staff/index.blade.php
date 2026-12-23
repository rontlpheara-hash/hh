@extends('layouts.admin')
@section('title', 'បុគ្គលិក')
@section('heading', 'គ្រប់គ្រងបុគ្គលិក')
@section('body') @include('layouts.admin-nav') @endsection
@section('content')
<section class="card">
    <h2>បន្ថែមគណនីបុគ្គលិក</h2>
    <p class="muted">បុគ្គលិកអាចប្រើ POS បាន ប៉ុន្តែមិនអាចចូលទំព័រ Admin ឬកែស្តុកផ្ទាល់បានទេ។ ពាក្យសម្ងាត់យ៉ាងតិច 12 តួអក្សរ។</p>
    <form method="post" action="{{ route('admin.staff.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field"><label for="new-name">ឈ្មោះ</label><input id="new-name" name="name" value="{{ old('name') }}" required maxlength="255"></div>
            <div class="field"><label for="new-email">អ៊ីមែល</label><input id="new-email" name="email" type="email" value="{{ old('email') }}" required maxlength="191"></div>
            <div class="field"><label for="new-password">ពាក្យសម្ងាត់</label><input id="new-password" name="password" type="password" minlength="12" required autocomplete="new-password"></div>
            <div class="field"><label for="new-password-confirmation">បញ្ជាក់ពាក្យសម្ងាត់</label><input id="new-password-confirmation" name="password_confirmation" type="password" minlength="12" required autocomplete="new-password"></div>
        </div>
        <button class="btn" type="submit">បង្កើតបុគ្គលិក</button>
    </form>
</section>
<section class="card">
    <h2>គណនីដែលមាន</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>ឈ្មោះ</th><th>អ៊ីមែល</th><th>ស្ថានភាព</th><th>កែព័ត៌មាន/កំណត់ពាក្យសម្ងាត់ថ្មី</th><th>សកម្មភាព</th></tr></thead>
        <tbody>
        @forelse ($staffMembers as $member)
            <tr>
                <td>{{ $member->name }}</td><td>{{ $member->email }}</td>
                <td><span class="badge {{ $member->is_active ? '' : 'low' }}">{{ $member->is_active ? 'សកម្ម' : 'បានបិទ' }}</span></td>
                <td>
                    <form method="post" action="{{ route('admin.staff.update', $member) }}" class="inline-form" style="min-width:400px;grid-template-columns:1fr 1fr auto">
                        @csrf @method('put')
                        <input name="name" value="{{ $member->name }}" required aria-label="ឈ្មោះ">
                        <input name="email" type="email" value="{{ $member->email }}" required aria-label="អ៊ីមែល">
                        <button class="btn secondary" type="submit">រក្សាទុក</button>
                    </form>
                    <span class="muted">ដើម្បីកំណត់ពាក្យសម្ងាត់ថ្មី សូមបញ្ចូលបញ្ជាក់ដូចគ្នា៖</span>
                    <form method="post" action="{{ route('admin.staff.update', $member) }}" class="inline-form" style="min-width:400px;grid-template-columns:1fr 1fr auto">
                        @csrf @method('put')
                        <input type="hidden" name="name" value="{{ $member->name }}">
                        <input type="hidden" name="email" value="{{ $member->email }}">
                        <input name="password" type="password" minlength="12" placeholder="ពាក្យសម្ងាត់ថ្មី" required autocomplete="new-password">
                        <input name="password_confirmation" type="password" minlength="12" placeholder="បញ្ជាក់" required autocomplete="new-password">
                        <button class="btn secondary" type="submit">កំណត់ថ្មី</button>
                    </form>
                </td>
                <td>
                    <form method="post" action="{{ route('admin.staff.toggle', $member) }}" onsubmit="return confirm('{{ $member->is_active ? 'បិទ' : 'បើក' }}គណនីនេះ?')">
                        @csrf<button class="btn {{ $member->is_active ? 'danger' : 'secondary' }}" type="submit">{{ $member->is_active ? 'បិទគណនី' : 'បើកគណនី' }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">មិនទាន់មានបុគ្គលិកទេ។</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="pagination">{{ $staffMembers->links() }}</div>
</section>
@endsection
