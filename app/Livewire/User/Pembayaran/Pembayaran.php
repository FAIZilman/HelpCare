<?php

namespace App\Livewire\User\Pembayaran;

// use Midtrans\Snap;
use Livewire\Component;
use App\Models\Transaction;
use Livewire\Attributes\On;
use App\Models\TransactionItem;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Crypt;

class Pembayaran extends Component
{
    public $id;
    public $items;

    #[Validate('required')]
    public $alamat;

    #[Validate('required')]
    public $provinsi;

    #[Validate('required')]
    public $kota;

    #[Validate('required')]
    public $kodepos;

    #[Validate('required')]
    public $total = 0;
    public $qty;

    public $pengiriman;

    // public $snapToken;

    public function mount($id, $items)
    {
        $this->qty = request()->get('qty');
        $this->id = Crypt::decrypt($id);
        $this->items = $items;
        // $this->snapToken = $snapToken;
    }

    public function bayar()
    {
        $validated = $this->validate();
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');

        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

        $params = array(
            'transaction_details' => array(
                'order_id' => rand(),
                'gross_amount' => $this->total,
            ),
            'customer_details' => array(
                'user_id' => auth()->user()->id,
                'alamat_lengkap' => $this->alamat,
                'provinsi' => $this->provinsi,
                'kota' => $this->kota,
                'kode_pos' => $this->kodepos,
                'pengiriman' => $this->pengiriman,
                'metode_pembayaran' => 'online',
                'tipe_transaksi' => 'buy_now',
                'total_bayar' => $this->total,
                // 'status_pembayaran' => $this->total,
                // 'nama_obat' => $item->nama_obat,
                // 'total_harga' => $total,
            ),
        );
        // @dd(phpinfo());
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $this->dispatch('midtrans:token', token: $snapToken);

        // $params = [
        //     'transaction_details' => [
        //         'order_id' => 'ORDER-' . time(),
        //         'gross_amount' => $this->total,
        //     ],
        //     'customer_details' => [
        //         'name' => auth()->user()->name,
        //         'email' => auth()->user()->email,
        //         'phone' => '081234567',
        //     ]
        // ];

        // // Generate Snap Token
        // $snapToken = Snap::getSnapToken($params);

        // // Emit event ke frontend
        // $this->dispatchBrowserEvent('snap-pay', [
        //     'token' => $snapToken
        // ]);

        // $this->dispatch('snapPayment', token: $snapToken);
    }

    #[On('payment-success')]
    public function handleSuccess($result)
    {
        // Simpan order
        $transact = Transaction::create([
            'user_id' => auth()->user()->id,
            'alamat_lengkap' => $this->alamat,
            'provinsi' => $this->provinsi,
            'kota/kabupaten' => $this->kota,
            'kode_pos' => $this->kodepos,
            'pengiriman' => $this->pengiriman,
            'metode_pembayaran' => 'online',
            'tipe_transaksi' => 'buy_now',
            'total_bayar' => $this->total,
            'status_pembayaran' => 'success',
        ]);

        TransactionItem::create([
            'transaction_id' => $transact->id,
            'obat_id' => $this->id,
            'jumlah' => 0,
            'harga_satuan' => 0,
            'subtotal' => 0,
        ]);

        // Redirect ke halaman sukses
        flash()->success('Pembayaran Anda berhasil dilakukan. Terima kasih telah berbelanja di toko kami!');
        return redirect()->route('transaksi.all');
    }

    #[On('payment-pending')]
    public function handlePending($result)
    {
        $transact = Transaction::create([
            'user_id' => auth()->user()->id,
            'alamat_lengkap' => $this->alamat,
            'provinsi' => $this->provinsi,
            'kota/kabupaten' => $this->kota,
            'kode_pos' => $this->kodepos,
            'pengiriman' => $this->pengiriman,
            'metode_pembayaran' => 'online',
            'tipe_transaksi' => 'buy_now',
            'total_bayar' => $this->total,
            'status_pembayaran' => 'pending',
        ]);

        TransactionItem::create([
            'transaction_id' => $transact->id,
            'obat_id' => $this->id,
            'jumlah' => 0,
            'harga_satuan' => 0,
            'subtotal' => 0,
        ]);

        flash()->info('Pembayaran Anda sedang diproses dan menunggu konfirmasi. Silakan cek email Anda untuk informasi lebih lanjut.');
        return redirect()->route('transaksi.all');
    }

    #[On('payment-error')]
    public function handleError($result)
    {
        flash()->error('Terjadi kesalahan pada proses pembayaran. Silakan coba lagi.');
        return redirect()->back();
    }


    public function buyNow(Request $request)
    {
        $user = auth()->user();
        $obat = Obat::findOrFail($request->obat_id);

        $order = Order::create([
            'user_id' => $user->id,
            'source_type' => 'buy_now',
            'total' => $obat->harga * $request->qty,
            'status' => 'pending',
        ]);

        $order->items()->create([
            'obat_id' => $obat->id,
            'qty' => $request->qty,
            'price' => $obat->harga,
            'subtotal' => $obat->harga * $request->qty,
        ]);

        // return redirect()->route('payment.page', $order->id);
    }
    public function render()
    {
        return view('livewire.user.pembayaran.pembayaran');
    }
}