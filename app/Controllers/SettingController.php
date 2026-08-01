<?php
class SettingController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $societyId = $this->authUser['society_id'];
        $settings = Database::fetchAll("SELECT `key`,value FROM settings WHERE society_id " . ($societyId ? "=$societyId" : "IS NULL"));
        $this->view('setting/index', ['title' => 'Settings', 'settings' => array_column($settings, 'value', 'key')]);
    }

    public function save(): void
    {
        $this->requireAuth();
        $societyId = $this->authUser['society_id'];
        foreach (['currency','language','theme','maintenance_rate'] as $k) {
            $val = $this->input($k);
            if ($val === null) continue;
            if ($k === 'language') {
                setcookie('lang', $val, time() + (365 * 24 * 3600), '/');
            }
            if ($k === 'theme') {
                setcookie('theme', $val, time() + (365 * 24 * 3600), '/');
            }
            $exists = Database::fetch("SELECT 1 FROM settings WHERE society_id " . ($societyId ? "=$societyId" : "IS NULL") . " AND `key`=?", [$k]);
            if ($exists) {
                Database::update('settings', ['value' => $val], ['society_id' => $societyId, 'key' => $k]);
            } else {
                Database::insert('settings', ['society_id' => $societyId, 'key' => $k, 'value' => $val]);
            }
        }
        Helpers::redirect(Helpers::baseUrl('settings?success=Saved'));
    }
}
