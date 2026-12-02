<div class="space-y-4">
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari nama atau email..."
            class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-navy-700 outline-none">

        @if(auth()->user()->canModule('pengguna', 'create'))
        <button wire:click="openCreateModal" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium">
            + Undang Guru / Pengguna
        </button>
        @endif
    </div>

    @if($generatedInviteUrl)
        <div class="rounded-xl bg-amber-50 border border-amber-300 p-4 text-sm">
            <div class="font-semibold text-amber-900 mb-1">Tautan Undangan Aktivasi (berlaku 24 jam):</div>
            <input type="text" readonly value="{{ $generatedInviteUrl }}" onclick="this.select()"
                class="w-full rounded bg-white border border-amber-300 px-3 py-1.5 text-xs font-mono text-slate-800">
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $u->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $u->email }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-navy-100 text-navy-800">
                            {{ $u->roles->pluck('label')->join(', ') ?: '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                        @if(! $u->activated_at)
                            <button wire:click="resendInvite({{ $u->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs hover:bg-slate-50">Kirim Ulang Invite</button>
                        @endif
                        @if(auth()->user()->isAdmin() && ! $u->isAdmin())
                            <button wire:click="openPermissionModal({{ $u->id }})" class="px-2.5 py-1 rounded border border-navy-300 text-navy-800 text-xs hover:bg-navy-50">Permission</button>
                        @endif
                        @if($u->id !== auth()->id())
                            <button wire:click="toggleActive({{ $u->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs hover:bg-slate-50">
                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

    @if($showCreateModal)
    <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-5 space-y-4">
            <h3 class="font-semibold text-navy-900">Undang Pengguna Baru</h3>
            <form wire:submit="createUser" class="space-y-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input wire:model="name" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Username (opsional)</label>
                    <input wire:model="username" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('username') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                    <input wire:model="email" type="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Role</label>
                    <select wire:model="roleName" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="guru">Guru</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showCreateModal', false)" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-900 text-white text-sm font-medium">Buat & Generate Invite</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showPermissionModal)
    <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-2xl w-full p-5 max-h-[85vh] overflow-y-auto space-y-4">
            <h3 class="font-semibold text-navy-900">Atur Permission Per Modul</h3>
            <div class="space-y-4">
                @foreach($permissionsByModule as $module => $perms)
                <div class="border border-slate-200 rounded-lg p-3">
                    <div class="font-semibold text-xs uppercase text-navy-800 mb-2">{{ $module }}</div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @foreach($perms as $perm)
                        <label class="flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" wire:model="selectedPermissions.{{ $perm->id }}" class="rounded border-slate-300">
                            <span>{{ ucfirst($perm->action) }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" wire:click="$set('showPermissionModal', false)" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm">Tutup</button>
                <button type="button" wire:click="savePermissions" class="px-4 py-2 rounded-lg bg-navy-900 text-white text-sm font-medium">Simpan Permission</button>
            </div>
        </div>
    </div>
    @endif
</div>
