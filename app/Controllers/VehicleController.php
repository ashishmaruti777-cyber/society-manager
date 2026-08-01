<?php
class VehicleController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('vehicle.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE v.society_id=$societyId" : '';
        $vehicles = Database::fetchAll("SELECT v.*, f.flat_number FROM vehicles v LEFT JOIN flats f ON f.id=v.flat_id $where AND v.deleted_at IS NULL ORDER BY v.id DESC");
        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $this->view('vehicle/index', ['title' => 'Vehicles', 'vehicles' => $vehicles, 'flats' => $flats]);
    }

    public function store(): void
    {
        $this->requirePermission('vehicle.create');
        $id = Database::insert('vehicles', [
            'society_id' => $this->societyId(),
            'flat_id' => $this->input('flat_id') ?: null,
            'vehicle_number' => strtoupper($this->input('vehicle_number')),
            'type' => $this->input('type', 'car'),
            'parking_slot' => $this->input('parking_slot'),
        ]);
        AuditLog::write('create', 'vehicles', $id, 'Vehicle registered');
        Helpers::redirect(Helpers::baseUrl('vehicles?success=Registered'));
    }
}
