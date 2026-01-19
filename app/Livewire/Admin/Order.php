<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Rule;

// Mengubah nama kelas untuk menghindari konflik dengan model Order
class Order extends Component 
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // State untuk mode tampilan/form
    public $isModalOpen = false;
    public $isEditMode = false;
    public $orderId;
    public $orders;
    public $search = '';

    // Properti Model & Rules
    #[Rule('required|exists:users,id')] 
    public $user_id = 1;

    #[Rule('required|numeric|min:0')] 
    public $grand_total = 0;

    #[Rule('required|in:pending,processing,completed,cancelled')] 
    public $status = 'pending';

    #[Rule('required|in:unpaid,paid,refunded')] 
    public $payment_status = 'unpaid';

    #[Rule('required|string|max:50')] 
    public $payment_method = 'Bank Transfer';

    #[Rule('nullable|string')]
    public $notes;

    // --- C (CREATE) & U (UPDATE) ---

    public function create()
    {
        $this->resetValidation();
        $this->reset(['orderId', 'grand_total', 'status', 'payment_status', 'payment_method', 'notes', 'user_id']); // Reset field
        $this->isModalOpen = true;
        $this->isEditMode = false;
    }

    public function edit(Order $order)
    {
        $this->resetValidation();
        $this->orderId = $order->id;
        $this->user_id = $order->user_id;
        $this->grand_total = $order->grand_total;
        $this->status = $order->status;
        $this->payment_status = $order->payment_status;
        $this->payment_method = $order->payment_method;
        $this->notes = $order->notes;
        
        $this->isModalOpen = true;
        $this->isEditMode = true;
    }

    public function store()
    {
        $validatedData = $this->validate();

        if ($this->orderId) {
            // UPDATE
            $order = Order::findOrFail($this->orderId);
            $order->update($validatedData);
            session()->flash('message', 'Pesanan #' . $this->orderId . ' berhasil diperbarui.');
        } else {
            // CREATE
            Order::create($validatedData);
            session()->flash('message', 'Pesanan baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    // --- R (READ) ---
    
    public function render()
    {
        // Query untuk daftar pesanan admin dengan filter pencarian
        $search = $this->search; // Ambil nilai search sekali

        $orders = Order::query()
            ->when($search, function ($query) use ($search) {
                // Cari berdasarkan ID atau kolom lain yang relevan (misal: payment_method, status)
                $query->where('id', 'like', '%' . $search . '%')
                      ->orWhere('payment_method', 'like', '%' . $search . '%')
                      ->orWhere('status', 'like', '%' . $search . '%');
            })
            ->latest()
            ->with('user') // Agar bisa menampilkan nama user
            ->paginate(10);

        return view('livewire.admin.order', [
            'orders' => $orders, // Variabel $orders yang dibutuhkan di Blade
            // Data untuk dropdown status/pembayaran di form
            'statuses' => ['pending', 'processing', 'completed', 'cancelled'],
            'paymentStatuses' => ['unpaid', 'paid', 'refunded'],
        ]);
    }

    // --- D (DELETE) ---

    public function delete(Order $order)
    {
        $orderId = $order->id;
        $order->delete();
        session()->flash('message', 'Pesanan #' . $orderId . ' berhasil dihapus.');
    }

    // --- Utility ---

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetValidation();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}