<?php

namespace App\Livewire\Dokter\Article;

use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;

class Tabel extends Component
{
    use WithPagination;

    public $userId;
    protected $listeners = ['resepObatDokterAdded' => '$refresh'];

    public function mount($id)
    {
        $this->userId = $id;
    }

    public function articles()
    {
        return Article::where('author_id', '=', $this->userId)->orderByDesc('created_at')->paginate(15);
    }

    public function delete($id)
    {
        Article::where('id', '=', $id)->delete();
        flash()->success('Data Berhasil Di Hapus!');

    }
    public function render()
    {
        return view('livewire.dokter.article.tabel', [
            'articles' => $this->articles()
        ]);
    }
}