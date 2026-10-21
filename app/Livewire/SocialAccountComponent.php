<?php

namespace App\Livewire;

use App\Models\SocialAccount;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SocialAccountComponent extends Component
{
    public ?string $notice = null;

    public function mount(): void
    {
        $this->notice = session('status');
    }

    public function disconnect(int $id): void
    {
        SocialAccount::where('user_id', auth()->id())->findOrFail($id)->delete();

        unset($this->accounts, $this->bySlug); // buang cache computed
        $this->notice = 'Akun diputuskan dan tokennya dihapus.';
    }

    #[Computed]
    public function accounts(): Collection
    {
        return SocialAccount::with('platform')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
    }

    #[Computed]
    public function bySlug(): Collection
    {
        return $this->accounts->groupBy(fn ($a) => Str::slug($a->platform?->name ?? ''));
    }

    #[Computed]
    public function providers(): array
    {
        return [
            'facebook' => [
                'label' => 'Facebook',
                'desc'  => 'Tampilkan postingan Halaman Facebook.',
                'need'  => 'Untuk Halaman (Page) yang kamu kelola, bukan profil pribadi.',
                'ready' => true,
                'icon'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
            ],
            'instagram' => [
                'label' => 'Instagram',
                'desc'  => 'Tampilkan postingan akun Instagram.',
                'need'  => 'Akun harus bertipe Business atau Creator.',
                'ready' => false,
                'icon'  => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
            ],
            'tiktok' => [
                'label' => 'TikTok',
                'desc'  => 'Tampilkan video dari akun TikTok.',
                'need'  => 'Memakai izin resmi TikTok; aplikasi perlu disetujui TikTok.',
                'ready' => false,
                'icon'  => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
            ],
            'youtube' => [
                'label' => 'YouTube',
                'desc'  => 'Tampilkan video dari channel YouTube.',
                'need'  => 'Masuk lewat akun Google pemilik channel (akses hanya-baca).',
                'ready' => false,
                'icon'  => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
            ],
        ];
    }

    public function render()
    {
        return view('livewire.social-account-component');
    }
}