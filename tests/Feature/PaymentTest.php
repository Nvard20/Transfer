<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Booking;
use App\Models\Payment;

class PaymentTest extends AppTestCase
{
    private function cardBooking(): array
    {
        $customer = $this->user(Role::Customer);
        $this->actingAs($customer)->post('/bookings', $this->bookingForm(['PaymentMethod' => 'Card']));

        return [$customer, Booking::firstOrFail()];
    }

    public function test_card_booking_is_paid_after_the_bank_confirms(): void
    {
        [$customer, $booking] = $this->cardBooking();

        $this->actingAs($customer)->post("/bookings/{$booking->code}/pay")
            ->assertRedirect(route('payments.fake.show', Payment::firstOrFail()));
        $payment = Payment::firstOrFail();
        $this->assertSame(PaymentStatus::Pending, $booking->fresh()->payment_status);
        $this->assertSame($booking->price, $payment->amount);

        $this->actingAs($customer)->post("/payments/fake/{$payment->id}", ['outcome' => 'paid'])
            ->assertRedirect(route('payments.return', ['gateway' => 'fake', 'orderID' => $payment->order_id]));
        $this->actingAs($customer)->get(route('payments.return', ['gateway' => 'fake', 'orderID' => $payment->order_id]))
            ->assertRedirect("/bookings/{$booking->code}");

        $booking->refresh();
        $this->assertSame(PaymentStatus::Paid, $booking->payment_status);
        $this->assertSame(BookingStatus::Confirmed, $booking->status);
        $this->assertSame('paid', $payment->fresh()->status);

        // Paid: no second payment
        $this->actingAs($customer)->post("/bookings/{$booking->code}/pay")->assertForbidden();
    }

    public function test_declined_payment_leaves_the_booking_unpaid(): void
    {
        [$customer, $booking] = $this->cardBooking();
        $this->actingAs($customer)->post("/bookings/{$booking->code}/pay");
        $payment = Payment::firstOrFail();

        $this->actingAs($customer)->post("/payments/fake/{$payment->id}", ['outcome' => 'declined']);
        $this->actingAs($customer)->get(route('payments.return', ['gateway' => 'fake', 'orderID' => $payment->order_id]));

        $this->assertSame(PaymentStatus::Unpaid, $booking->fresh()->payment_status);
        $this->assertSame(BookingStatus::New, $booking->fresh()->status);
        $this->assertSame('failed', $payment->fresh()->status);
    }

    public function test_opening_the_return_url_without_paying_does_not_mark_it_paid(): void
    {
        [$customer, $booking] = $this->cardBooking();
        $this->actingAs($customer)->post("/bookings/{$booking->code}/pay");
        $payment = Payment::firstOrFail();

        $this->get(route('payments.return', ['gateway' => 'fake', 'orderID' => $payment->order_id, 'resposneCode' => '00']));

        $this->assertFalse($booking->fresh()->isPaid());
    }

    public function test_only_the_owner_pays_and_only_for_card_bookings(): void
    {
        [, $booking] = $this->cardBooking();
        $this->actingAs($this->user(Role::Customer))->post("/bookings/{$booking->code}/pay")->assertForbidden();

        $cashOwner = $this->user(Role::Customer);
        $this->actingAs($cashOwner)->post('/bookings', $this->bookingForm());
        $cash = Booking::where('payment_method', 'Cash')->firstOrFail();
        $this->actingAs($cashOwner)->post("/bookings/{$cash->code}/pay")->assertForbidden();
    }

    public function test_someone_else_can_not_use_the_test_card_page(): void
    {
        [$customer, $booking] = $this->cardBooking();
        $this->actingAs($customer)->post("/bookings/{$booking->code}/pay");
        $payment = Payment::firstOrFail();

        $this->actingAs($this->user(Role::Customer))->post("/payments/fake/{$payment->id}", ['outcome' => 'paid'])->assertForbidden();
    }

    public function test_unknown_order_returns_404(): void
    {
        $this->get(route('payments.return', ['gateway' => 'fake', 'orderID' => 999999999]))->assertNotFound();
    }
}
