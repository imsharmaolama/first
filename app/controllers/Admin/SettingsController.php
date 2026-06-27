<?php
namespace Admin;

use Controller;

class SettingsController extends Controller
{
    private array $keys = [
        'store_email', 'store_phone', 'store_address',
        'hero_title', 'hero_subtitle', 'announcement', 'instagram',
    ];

    public function index(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/settings/index', [
            'pageTitle' => 'Settings',
            'active'    => 'settings',
            'settings'  => \Setting::all(),
        ]);
    }

    public function save(): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/settings'); }

        foreach ($this->keys as $key) {
            if (isset($_POST[$key])) {
                \Setting::set($key, \trim($_POST[$key]));
            }
        }
        \flash('success', 'Settings saved.');
        \redirect('admin/settings');
    }
}
