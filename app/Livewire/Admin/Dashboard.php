<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Order;

#[Layout('layouts.base')]
class Dashboard extends Component
{
    // Properti publik (data) yang dikirim ke view
    public string $pageTitle = 'Dashboard';
    public string $pageSubtitle = 'Statistik ringkas toko Anda.';
    public int $totalOrders = 0;
    public int $totalRevenue = 0;

    /**
     * mount() berjalan saat komponen pertama kali dimuat.
     */
    public function mount(): void
    {
        // Ambil data dari database
        $this->totalOrders   = Order::count();
        $this->totalRevenue  = Order::sum('total_price');
    }

    /**
     * render() untuk menampilkan view Blade.
     */
    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
