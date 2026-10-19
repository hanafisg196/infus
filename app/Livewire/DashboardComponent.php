<?php

namespace App\Livewire;

use App\Models\Opd;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use App\Models\Platform;
class DashboardComponent extends Component
{
    use WithPagination;

    public string $judul = '';
    public string $url = '';
    public ?int $platformId = null;
    #[Locked]
    public ?int $deleteId = null;
    public string $deleteName = '';
    public string $nama = '';
    public string $email = '';
    public string $password = '';
    public ?int $opd = null;
    public int $role = 2;
    #[Locked]
    public ?int $editId = null;
    public ?string $searchUser = null;
    public ?string $searchPost = null;

    public function mount()
    {
        if (!Auth::user()) {
            return redirect()->route('login');
        }
    }
    public function confirmDelete(string $id)
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        $user = User::findOrFail(decrypt($id));
        $this->deleteId = $user->id;
        $this->deleteName = $user->name;
    }
    public function deleteUser()
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);
        abort_unless($this->deleteId, 404);

        if ($this->deleteId === Auth::id()) {
            session()->flash('error', 'Tidak bisa menghapus akun sendiri.');
        } else {
            User::findOrFail($this->deleteId)->delete();
            $this->resetPage('usersPage');
            session()->flash('success', 'Berhasil.');
        }

        $this->reset(['deleteId', 'deleteName']);
        $this->dispatch('user-deleted');
    }
    public function resetForm()
    {
        $this->reset(['nama', 'email', 'password', 'opd', 'role', 'editId', 'judul', 'url', 'platformId']);
        $this->resetValidation();
    }
    public function updatingSearchUser()
    {
        $this->resetPage('usersPage');
    }

    public function updatingSearchPost()
    {
        $this->resetPage('postsPage');
    }

    public function detailUser(string $id)
    {
        $id = decrypt($id);
        $user = User::with('roles')->findOrFail($id);

        $this->resetValidation();
        $this->editId = $user->id;
        $this->email = $user->email;
        $this->nama = $user->name;
        $this->opd = $user->opd_id;
        $this->role = (int) ($user->roles->first()?->id ?? 2);
        $this->password = '';
    }

    public function updateUser()
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);
        abort_unless($this->editId, 404);

        $validated = $this->validate(
            [
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($this->editId)],
                'password' => ['nullable', 'string', 'min:8', 'max:72'],
                'opd' => ['required', 'integer', 'exists:opds,id'],
                'role' => ['required', 'integer', 'in:1,2'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.min' => 'Password minimal 8 karakter.',
                'opd.required' => 'Pilih salah satu OPD dari daftar.',
                'opd.exists' => 'OPD tidak valid.',
                'role.in' => 'Peran tidak valid.',
            ],
        );

        DB::transaction(function () use ($validated) {
            $user = User::findOrFail($this->editId);

            $user->fill([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'opd_id' => $validated['opd'],
            ]);

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();
            $user->syncRoles((int) $validated['role']);
        });

        $this->reset(['nama', 'email', 'password', 'opd', 'role', 'editId']);
        $this->resetValidation();
        session()->flash('success', 'Berhasil.');
        $this->dispatch('user-updated');
    }
    public function addUser()
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);

        $validated = $this->validate(
            [
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'max:72'],
                'opd' => ['required', 'integer', 'exists:opds,id'],
                'role' => ['required', 'integer', 'in:1,2'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'opd.required' => 'Pilih salah satu OPD dari daftar.',
                'opd.exists' => 'OPD tidak valid.',
                'role.in' => 'Peran tidak valid.',
            ],
        );

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'opd_id' => $validated['opd'],
            ]);

            $user->assignRole((int) $validated['role']);
        });

        $this->reset(['nama', 'email', 'password', 'opd', 'role']);
        $this->resetValidation();
        $this->resetPage('usersPage');
        session()->flash('success', 'Berhasil.');
        $this->dispatch('user-saved');
    }
    private function urlPatterns(): array
    {
        return [
            'youtube' => ['#^https?://(www\.|m\.)?youtube\.com/watch\?(.*&)?v=[\w-]{11}#i', '#^https?://(www\.|m\.)?youtube\.com/(shorts|live)/[\w-]{11}#i', '#^https?://youtu\.be/[\w-]{11}#i'],
            'instagram' => ['#^https?://(www\.)?instagram\.com/(p|reel|reels|tv)/[\w-]+#i'],
            'tiktok' => ['#^https?://(www\.)?tiktok\.com/@[\w.]+/video/\d+#i', '#^https?://(vm|vt)\.tiktok\.com/[\w-]+#i'],
            'facebook' => ['#^https?://(www\.|m\.|web\.)?facebook\.com/share/(p|v|r)/[\w-]+#i', '#^https?://(www\.|m\.|web\.)?facebook\.com/[\w.]+/(posts|videos)/[\w-]+#i', '#^https?://(www\.|m\.|web\.)?facebook\.com/reel/\d+#i', '#^https?://(www\.|m\.|web\.)?facebook\.com/watch/?\?v=\d+#i', '#^https?://fb\.watch/[\w-]+#i'],
        ];
    }
    public function addPost()
    {
        $validated = $this->validate(
            [
                'judul' => ['required', 'string', 'max:255'],
                'url' => [
                    'required',
                    'url',
                    'max:2048',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        $platform = Platform::find($this->platformId);

                        if (!$platform) {
                            return;
                        }

                        $patterns = $this->urlPatterns()[Str::slug($platform->name)] ?? [];

                        foreach ($patterns as $pattern) {
                            if (preg_match($pattern, $value)) {
                                return;
                            }
                        }

                        $fail("Link tidak sesuai dengan platform {$platform->name}.");
                    },
                ],
                'platformId' => ['required', 'integer', 'exists:platforms,id'],
            ],
            [
                'judul.required' => 'Judul wajib diisi.',
                'url.required' => 'Link wajib diisi.',
                'url.url' => 'Format link tidak valid.',
                'platformId.required' => 'Pilih platform.',
                'platformId.exists' => 'Platform tidak valid.',
            ],
        );

        Post::create([
            'judul' => $validated['judul'],
            'url' => $validated['url'],
            'platform_id' => $validated['platformId'],
            'user_id' => Auth::id(),
        ]);

        $this->reset(['judul', 'url', 'platformId']);
        $this->resetValidation();
        $this->resetPage('postsPage');
        session()->flash('success', 'Berhasil.');
        $this->dispatch('post-saved');
    }
    public function detailPost(string $id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail(decrypt($id));

        $this->resetValidation();
        $this->editId = $post->id;
        $this->judul = $post->judul;
        $this->url = $post->url;
        $this->platformId = $post->platform_id;
    }

    public function updatePost()
    {
        abort_unless($this->editId, 404);

        $validated = $this->validate(
            [
                'judul' => ['required', 'string', 'max:255'],
                'url' => [
                    'required',
                    'url',
                    'max:2048',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        $platform = Platform::find($this->platformId);

                        if (!$platform) {
                            return;
                        }

                        $patterns = $this->urlPatterns()[Str::slug($platform->name)] ?? [];

                        foreach ($patterns as $pattern) {
                            if (preg_match($pattern, $value)) {
                                return;
                            }
                        }

                        $fail("Link tidak sesuai dengan platform {$platform->name}.");
                    },
                ],
                'platformId' => ['required', 'integer', 'exists:platforms,id'],
            ],
            [
                'judul.required' => 'Judul wajib diisi.',
                'url.required' => 'Link wajib diisi.',
                'url.url' => 'Format link tidak valid.',
                'platformId.required' => 'Pilih platform.',
                'platformId.exists' => 'Platform tidak valid.',
            ],
        );

        Post::where('user_id', Auth::id())
            ->findOrFail($this->editId)
            ->update([
                'judul' => $validated['judul'],
                'url' => $validated['url'],
                'platform_id' => $validated['platformId'],
            ]);

        $this->reset(['judul', 'url', 'platformId', 'editId']);
        $this->resetValidation();
        session()->flash('success', 'Berhasil.');
        $this->dispatch('post-updated');
    }

    public function confirmDeletePost(string $id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail(decrypt($id));

        $this->deleteId = $post->id;
        $this->deleteName = $post->judul;
    }

    public function deletePost()
    {
        abort_unless($this->deleteId, 404);

        Post::where('user_id', Auth::id())->findOrFail($this->deleteId)->delete();

        $this->resetPage('postsPage');
        session()->flash('success', 'Berhasil.');

        $this->reset(['deleteId', 'deleteName']);
        $this->dispatch('post-deleted');
    }

    public function render()
    {
        $userBuilder = User::query()->with(['roles', 'opd']);
        $userId = Auth::user()->id;
        if ($this->searchUser) {
            $term = "%{$this->searchUser}%";

            $userBuilder->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhereHas('opd', fn($o) => $o->where('name', 'like', $term));
            });
        }

        $postBuilder = Post::query()
            ->with(['platform', 'user'])
            ->where('user_id', $userId);

        if ($this->searchPost) {
            $postBuilder->where('judul', 'like', "%{$this->searchPost}%");
        }
        $postCount = Auth::user()->posts()->count();
        $platforms = Platform::orderBy('id')
            ->withCount([
                'posts' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ])
            ->get();
        return view('livewire.dashboard-component', [
            'users' => $userBuilder->latest()->paginate(10, pageName: 'usersPage'),
            'posts' => $postBuilder->latest()->paginate(10, pageName: 'postsPage'),
            'opds' => Opd::latest()->get(),
            'postCount' => $postCount,
            'platforms' => $platforms,
        ]);
    }
}
