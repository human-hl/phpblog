<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Post;

class NewPostForAdmin extends Notification {
    use Queueable;
    protected $post;
    public function __construct(Post $post){ $this->post = $post; }
    public function via($notifiable){ return ['mail','database']; }
    public function toMail($notifiable){
        $url = route('admin.posts.edit',$this->post->id);
        return (new MailMessage)
            ->subject('Новый пост: '.$this->post->title)
            ->greeting('Привет!')
            ->line("Пользователь {$this->post->user->name} создал пост: {$this->post->title}")
            ->action('Открыть пост', $url);
    }
    public function toArray($notifiable){
        return ['post_id'=>$this->post->id,'title'=>$this->post->title];
    }
}

