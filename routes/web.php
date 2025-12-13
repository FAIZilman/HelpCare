<?php

// use Edit;
use App\Models\Cart;
use App\Models\Obat;
use App\Models\User;
use App\Models\Article;
use App\Models\CartItem;
use Illuminate\Http\Request;
use App\Models\KategoriArticle;
use App\Livewire\User\Chat\Chat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Dokter\DokterController;
use App\Models\Prescription;

Route::get('/logout/user', App\Http\Controllers\Auth\LogoutController::class)->name('logout.allUser');

Route::get('/', function () {
    return view('welcome', [
        'obats' => Obat::select('id', 'nama_obat', 'stok_obat', 'path_obat', 'harga_obat', 'slug')->latest()->limit(15)->get(),
        'artikels' => Article::select('id', 'slug', 'title', 'content', 'path_file', 'kategori_artikel_id')->with('KategoriArtikel:id,nama_kategori')->latest()->limit(4)->get()
    ]);
})->name('index');

Route::get('/syarat&ketentuan', function () {
    return view('pages.user.syarat&ketentuan.syarat&ketentuan');
})->name('syarat&ketentuan');

Route::get('chat-app', function () {

    if (!auth()->user()) {
        flash()->info('Anda Harus Login Terlebih Dahulu!');
        return redirect()->back();
    }

    function getInitials($name)
    {
        if (!$name)
            return '';

        $words = preg_split('/\s+/', trim($name));
        $words = array_filter($words); // hilangkan string kosong

        $count = count($words);

        // Ambil huruf pertama setiap kata
        $initials = array_map(fn($w) => strtoupper(mb_substr($w, 0, 1)), $words);

        if ($count === 1) {
            return $initials[0];
        }

        if ($count === 2) {
            return $initials[0] . $initials[1];
        }

        // Jika 3 kata atau lebih → hanya 2 huruf awal pertama
        return $initials[0] . $initials[1];
    }

    if (auth()->user()->role == 'dokter') {
        $users = User::where('role', '=', 'user')->withCount(['unreadMessages'])->get();
    } else {
        $users = User::where('role', '=', 'dokter')->withCount(['unreadMessages'])->get();
    }
    return view('pages.user.chat.chat-app', [
        'users' => $users
    ]);
})->name('chat-app');
Route::middleware('auth')->group(function () {

    Route::get('/transaksi/all', [App\Http\Controllers\user\TransactionController::class, 'index'])->name('transaksi.all');

    Route::get('chatting/{id}', function ($userId) {
        return view('pages.user.chat.chatting', compact('userId'));
    })->name('chatting');

    Route::get('/transaction', function (Request $request) {
        // if ($request->obatId) {
        //     Cart::firstOrCreate(
        //         [
        //             'user_id' => auth()->user()->id,
        //             'status' => 'active',
        //         ],
        //         [
        //             'total' => 0
        //         ]
        //     );
        // @dd($request->obatId);
        $items = Obat::where('id', Crypt::decrypt($request->obatId))->get();
        // } else {

        $total = 0;
        foreach ($items as $item) {
            $total += $item->harga_obat * $request->qty;
        }


        // }
        return view('pages.user.pembayaran.pembayaran', ['items' => $items, 'id' => $request->obatId]);
    })->name('pembayaran');

    Route::post('/transaction/process/{obatId}', function (Request $request, $obatId) {


        // Proses pembayaran di sini
//SAMPLE REQUEST START HERE
        $item = Obat::where('id', Crypt::decrypt($request->obatId))->first();


        return redirect()->route('index');
    })->name('pembayaran.process');
});

Route::get('/about', function () {
    return view('pages.user.about.about');
})->name('about');

Route::get('/faq', function () {
    return view('pages.user.faq.faq');
})->name('faq');

Route::get('/articles', function () {
    $artikels = Article::select('id', 'title', 'slug', 'path_file', 'content', 'kategori_artikel_id', 'created_at')->with('KategoriArtikel:id,nama_kategori,slug_kategori')->filter()->latest()->cursorPaginate(16);

    $artikelPopuler = Article::select('id', 'title', 'slug', 'path_file', 'content', 'created_at')->orderBy('views', 'desc')->first();
    return view('pages.user.artikel.allArtikel', [
        'artikels' => $artikels,
        'artikelPopuler' => $artikelPopuler,
        'artikelSide' => Article::with('KategoriArtikel')->limit(3)->latest()->get()
    ]);
})->name('all.artikel');

Route::get('/article/{slug}', function ($slug) {
    $artikel = Article::select('id', 'title', 'content', 'path_file', 'published_at', 'created_at', 'slug')->where('slug', '=', $slug)->first();
    $artikelTerkinis = Article::select('id', 'title', 'content', 'path_file', 'kategori_artikel_id', 'published_at', 'created_at', 'slug')->with('KategoriArtikel')->orderBy('views', 'desc')->limit(5)->get();
    // $artikelPopuler = Article::orderBy('views', 'desc')->first();
    return view('pages.user.artikel.article', [
        'artikel' => $artikel,
        'artikelTerkinis' => $artikelTerkinis
    ]);
})->name('show.detail.artikel');

Route::get('/article/kategori/{slug}', function (KategoriArticle $slug) {
    return view('pages.user.artikel.kategoriArtikel', [
        'artikels' => KategoriArticle::where('slug_kategori', '=', $slug)->latest()->get()
    ]);
})->name('artikel.kategori');

// Cart
Route::controller(App\Http\Controllers\user\CartController::class)->group(function () {
    Route::get('/cart', 'index')->name('cart');
    Route::post('/cart/{slug}', 'addToCart')->name('addToCart');
});


// Bagian User Obat
Route::controller(App\Http\Controllers\user\ObatController::class)->group(function () {
    Route::get('/obat', 'index')->name('obat');
    Route::get('/detail/{slug}', 'obatDetail')->name('obat.detail');
});

// Dokter Routes
Route::middleware(['role:dokter', 'auth'])->group(function () {
    Route::get('/dokter/dashboard', [App\Http\Controllers\Dokter\DokterController::class, 'index'])->name('dashboard.dokter');
    Route::get('/dokter/permintaanResepObat', [App\Http\Controllers\Dokter\RequestResepObatController::class, 'index'])->name('dashboard.dokter.permintaanResepObat');

    Route::controller(App\Http\Controllers\Dokter\ResepController::class)->group(function () {
        Route::get('/dokter/resepObat', 'index')->name('dokter.resepObat');
        Route::get('/dokter/resepObat/edit/{id}', 'edit')->name('dokter.resepObat.edit');
        Route::get('/dokter/resepObat/show/{id}', 'show')->name('dokter.resepObat.show');
        Route::get('/dokter/resepObat/pdf/{id}', 'view_pdf')->name('dokter.resepObat.pdf');
    });

    Route::controller(App\Http\Controllers\Dokter\ArticleController::class)->group(function () {
        Route::get('/dokter/articles', 'index')->name('dokter.article');
        Route::get('/dokter/article/edit/{id}', 'edit')->name('dokter.article.edit');
        Route::get('/dokter/article/show/{id}', 'show')->name('dokter.article.show');
        Route::get('/dokter/article/pdf/{id}', 'view_pdf')->name('dokter.article.pdf');
    });

    Route::controller(App\Http\Controllers\Dokter\ChatMessageController::class)->group(function () {
        Route::get('/dokter/chatting/', 'introduceChat')->name('dokter.chatting.introduce');
        Route::get('/dokter/chatting/{userId}', 'index')->name('dokter.chatting');
    });

});

Route::get('/dashboard', function () {
    $reseps = Prescription::with('dokter')->limit(5)->orderByDesc('created_at')->get();

    $obats = Obat::limit(5)->where('stok_obat', '<=', 20)->latest()->get();
    $countStokObat = Obat::count();
    $countResep = Prescription::where('status', 'pending')->count();
    $countUser = User::where('created_at', '>=', now()->subDays(30))->count();
    $users = User::count();
    $countStokObatKritis = Obat::where('stok_obat', '<=', 20)->count();
    return view('dashboard', [
        'reseps' => $reseps,
        'obats' => $obats,
        'users' => $users,
        'countStokObat' => $countStokObat,
        'countResep' => $countResep,
        'countUser' => $countUser,
        'countStokObatKritis' => $countStokObatKritis
    ]);
})->middleware(['auth', 'verified', 'role:admin'])
    ->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {

    // User Routes
    Route::controller(App\Http\Controllers\admin\UserController::class)->group(function () {
        Route::get('/admin/user', 'index')->name('admin.user');
        Route::get('/admin/user/{id}/edit', 'edit')->name('admin.user.edit');
        Route::get('/admin/user/{id}/show', 'show')->name('admin.user.show');
        Route::get('/admin/user/exportExcel/{range}', 'export')->name('admin.user.exportExcel');
    });

    Route::controller(App\Http\Controllers\admin\ResepObatController::class)->group(function () {
        Route::get('/admin/resepObat', 'index')->name('admin.resepObat');
        Route::get('/admin/resepObat/{id}/edit', 'edit')->name('admin.resepObat.edit');
        Route::get('/admin/resepObat/{id}/show', 'show')->name('admin.resepObat.show');
        Route::get('/admin/resepObat/pdf/{id}', 'view_pdf')->name('admin.resepObat.pdf');
        Route::post('/admin/resepObat/tandai_selesai/{id}', 'tandai_selesai')->name('admin.resepObat.tandai_selesai');
        Route::post('/admin/resepObat/tandai_gagal/{id}', 'tandai_gagal')->name('admin.resepObat.tandai_gagal');
        Route::get('/admin/resepObat/exportExcel/{range}', 'export')->name('admin.resepObat.exportExcel');
    });

    Route::get('/admin/notifications', function () {
        return view('pages.admin.allNotif.Notif');
    })->name('admin.allNotifications');

    // Obat Routes
    Route::controller(App\Http\Controllers\admin\ObatController::class)->group(function () {
        Route::get('/admin/obat', 'index')->name('admin.obat');
        Route::get('/admin/obat/{id}/edit', 'edit')->name('admin.obat.edit');
        Route::get('/admin/obat/{id}/show', 'show')->name('admin.obat.show');
        Route::get('/admin/obat/exportExcel/{range}', 'export')->name('admin.obat.exportExcel');
    });

    Route::controller(App\Http\Controllers\admin\DokterController::class)->group(function () {
        Route::get('/admin/dokter', 'index')->name('admin.dokter');
        Route::get('/admin/dokter/{id}/edit', 'edit')->name('admin.dokter.edit');
        Route::get('/admin/dokter/{id}/show', 'show')->name('admin.dokter.show');
        Route::get('/admin/dokter/exportExcel/{range}', 'export')->name('admin.dokter.exportExcel');
    });
    // kirim id lewat url
    // Route::get('/admin/obat/{id}/edit', App\Livewire\Admin\Obat\FormEdit::class)->name('admin.obat.edit');

    // Request Resep Routes
    Route::get('/admin/requestResepObat', [App\Http\Controllers\admin\RequestResepObatController::class, 'index'])->name('admin.requestResepObat');
    Route::get('/admin/requestResepObat/{id}/edit', [App\Http\Controllers\admin\RequestResepObatController::class, 'edit'])->name('admin.requestResepObat.edit');
    Route::get('/admin/requestResepObat/{id}/show', [App\Http\Controllers\admin\RequestResepObatController::class, 'show'])->name('admin.requestResepObat.show');
    Route::get('/admin/requestResepObat/{id}/show/pdf', [App\Http\Controllers\admin\RequestResepObatController::class, 'view_pdf'])->name('admin.requestResepObat.show');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';