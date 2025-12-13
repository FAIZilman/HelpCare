<?php

namespace App\Livewire\Dokter\Article;

use App\Models\Article;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormEdit extends Component
{
    use WithFileUploads;


    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $status = 'draft';
    #[Validate('required')]
    public $content;
    #[Validate('required')]
    public $kategori_artikel_id = 1;

    #[Validate('required|image|max:10240')]
    public $path_file;
    public $path_file_lama;
    public $article;

    public function mount($id)
    {
        $this->article = Article::find(Crypt::decrypt($id));
        // $this->path_file = $this->article->path_file;
        $this->path_file_lama = $this->article->path_file;
        $this->title = $this->article->title;
        $this->content = $this->article->content;
        $this->status = $this->article->status;
        $this->kategori_artikel_id = $this->article->kategori_artikel_id;
    }
    public function render()
    {
        return view('livewire.dokter.article.form-edit');
    }
}