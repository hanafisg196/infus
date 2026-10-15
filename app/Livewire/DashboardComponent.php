<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardComponent extends Component
{
    use WithPagination;

    public ?string $searchUser = null;
    public ?string $searchPost = null;

    public function mount()
    {
        if (!Auth::user()) {
            redirect()->route('login');
        }
    }

    // public function updatingSearchUser()
    // {
    //     $this->resetPage('usersPage');
    // }

    // public function updatingSearchPost()
    // {
    //     $this->resetPage('postsPage');
    // }
    public function render()
    {
        $userBuilder = User::query()->with('roles');

        if ($this->searchUser) {
            $userBuilder->where(function ($q) {
                $q->where('name', 'like', "%{$this->searchUser}%")
                ->orWhere('email', 'like', "%{$this->searchUser}%");
            });
        }

        $postBuilder = Post::query();

        if ($this->searchPost) {
            $postBuilder->where('title', 'like', "%{$this->searchPost}%");
        }

        $users = $userBuilder->latest()->paginate(10);
        $posts = $postBuilder->latest()->paginate(10);

        return view('livewire.dashboard-component')->with([
            'users' => $users,
            'posts' => $posts,
        ]);
    }
}
