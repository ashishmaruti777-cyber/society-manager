<?php
class BookingController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('booking.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE society_id=$societyId" : '';
        $bookings = Database::fetchAll("SELECT * FROM bookings $where ORDER BY booking_date DESC");
        $this->view('booking/index', ['title' => 'Bookings', 'bookings' => $bookings]);
    }

    public function store(): void
    {
        $this->requirePermission('booking.create');
        Database::insert('bookings', [
            'society_id' => $this->societyId(),
            'facility' => $this->input('facility'),
            'resident_id' => $this->input('resident_id') ?: null,
            'booking_date' => $this->input('booking_date'),
            'start_time' => $this->input('start_time') ?: null,
            'end_time' => $this->input('end_time') ?: null,
            'amount' => (float) $this->input('amount', 0),
            'status' => 'pending',
        ]);
        Helpers::redirect(Helpers::baseUrl('bookings?success=Requested'));
    }
}
