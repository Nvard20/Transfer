@extends('layouts.page', ['layout' => 'public', 'page' => 'fakePayment', 'title' => 'testPaymentTitle', 'nav' => null, 'scripts' => ['pages']])

@section('content')
    <section class="section">
        <div class="container narrow-sm">
            <form class="card form-card" method="post" action="{{ route('payments.fake.submit', $payment) }}">
                @csrf
                <div class="alert alert-warn" data-i18n="testPaymentWarning"></div>
                <h1 data-i18n="testPaymentTitle"></h1>
                <dl class="meta-list">
                    <div><dt data-i18n="bookingCode"></dt><dd>{{ $payment->booking->code }}</dd></div>
                    <div><dt data-i18n="total"></dt><dd id="fakeAmount" data-amount="{{ $payment->amount }}"></dd></div>
                </dl>
                <div class="form-actions">
                    <button type="submit" name="outcome" value="declined" class="btn btn-danger-ghost" data-i18n="testPaymentDecline"></button>
                    <button type="submit" name="outcome" value="paid" class="btn btn-accent" data-i18n="testPaymentPay"></button>
                </div>
            </form>
        </div>
    </section>
@endsection
