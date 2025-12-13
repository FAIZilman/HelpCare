<?php

namespace App\Livewire\Dokter\Article;

use App\Models\Article;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

class Tambah extends Component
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

    public function save()
    {
        $validated = $this->validate();

        if ($this->path_file) {
            $validated['path_file'] = $this->path_file->store('articles', 'public');
        }
        try {
            $resep = Article::create([
                "title" => $this->title,
                "slug" => Str::slug($this->title),
                "path_file" => $validated['path_file'],
                "views" => 0,
                "kategori_artikel_id" => $this->kategori_artikel_id,
                "author_id" => auth()->user()->id,
                "content" => $this->content,
                "status" => $this->status,
                "published_at" => now(),
            ]);

            // broadcast(new ResepCreated($resep))->toOthers();
            // Success notification
            flash()->success('Data Berhasil Ditambahkan!');


            // Reset form
            $this->dispatch('resepObatDokterAdded');
            $this->reset(['title', 'path_file', 'content', 'status', 'kategori_artikel_id']);

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function render()
    {
        return view('livewire.dokter.article.tambah');
    }
}