<?php

namespace App\Livewire\Dokter\Chat;

use App\Models\User;
use Livewire\Component;
use App\Events\UserTyping;
use App\Models\ChatMessage;
use Livewire\Attributes\On;
use App\Events\MessageSentEvent;
use Illuminate\Support\Facades\Auth;

class Chat extends Component
{
    public $user;
    public $message;
    public $senderId;
    public $receiverId;
    public $messages;
    public $lastMessage;
    public $checkMessageUser;

    protected $listeners = ['messageSent' => 'checkMessageUser'];
    #[On('messageSent')]

    public function mount($userId)
    {
        $this->dispatch('messages-updated');
        $this->user = $this->getUser($userId);
        $this->senderId = Auth::user()->id;
        $this->receiverId = $userId;
        $this->messages = $this->getMessages();
        $this->checkMessageUser = $this->checkMessageUser($userId);
        $this->readAllMessages();

    }



    public function getMessages()
    {
        return ChatMessage::with('sender:id,name', 'receiver:id,name')
            ->where(function ($query) {
                $query->where('sender_id', $this->senderId)
                    ->where('receiver_id', $this->receiverId);
            })
            ->orWhere(function ($query) {
                $query->where('sender_id', $this->receiverId)
                    ->where('receiver_id', $this->senderId);
            })->orderBy('created_at')
            ->get();
    }

    public function userTyping()
    {
        broadcast(new UserTyping($this->senderId, $this->receiverId))->toOthers();
    }

    public function readAllMessages()
    {
        ChatMessage::where('sender_id', $this->receiverId)
            ->where('receiver_id', $this->senderId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function getUser($userId)
    {
        return User::find($userId);
    }

    public function sendMessage()
    {

        $sentMessage = $this->saveMessage();
        $this->messages[] = $sentMessage;

        broadcast(new MessageSentEvent($sentMessage));

        $this->message = null;
        $this->dispatch('messages-updated');
        $this->dispatch('messageSent', $this->receiverId);
    }

    #[On('echo-private:chat-channel.{senderId},MessageSentEvent')]
    public function listenMessage($event)
    {
        $newMessage = ChatMessage::find($event['message']['id'])->load('sender:id,name', 'receiver:id,name');


        $this->messages[] = $newMessage;
    }

    public function saveMessage()
    {
        return ChatMessage::create([
            'sender_id' => $this->senderId,
            'receiver_id' => $this->receiverId,
            'message' => $this->message
        ]);
    }

    public function users()
    {
        return User::where('role', 'user')->get();
    }

    public function refreshMessage($id)
    {
        $this->lastMessage = $this->checkMessageUser($id);
    }

    public function checkMessageUser($id)
    {
        return ChatMessage::where(function ($q) use ($id) {
            $q->where('sender_id', auth()->id())
                ->where('receiver_id', $id);
        })
            ->orWhere(function ($q) use ($id) {
                $q->where('sender_id', $id)
                    ->where('receiver_id', auth()->id());
            })
            ->latest()
            ->first();
    }


    public function render()
    {
        $this->readAllMessages();
        return view('livewire.dokter.chat.chat', [
            'users' => $this->users(),
            'userId' => $this->receiverId,
            // 'lastMessage' => $this->lastMessage,
        ]);
    }
}