<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Registration;
use App\Models\ParticipantProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('components.dashboard.app-shell')]
class AdminUserIndex extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterRole   = '';
    public string $filterStatus = '';
    public string $viewMode     = 'table'; // 'table' or 'grid'

    // Selected user for view / role update
    public ?int   $selectedId   = null;
    public ?User  $selectedUser = null;

    // View Drawer / Dossier Modal
    public bool $drawerOpen    = false;
    public bool $viewModalOpen = false;

    // Change Role Modal
    public bool   $roleModalOpen = false;
    public string $newRole       = '';

    // Create User Modal
    public bool   $createModalOpen = false;
    public string $create_name     = '';
    public string $create_email    = '';
    public string $create_role     = 'COUNTRY_ADMIN';
    public string $create_password = '';

    // Single Delete User Modal
    public bool   $deleteConfirmOpen = false;
    public ?int   $deleteTargetId    = null;

    // Purge All Non-Admin Users Modal
    public bool   $purgeConfirmOpen  = false;

    // Official Registration Gateway Status
    public bool $officialRegistrationOpen = true;

    protected $queryString = ['search', 'filterRole', 'filterStatus'];

    public function mount(): void
    {
        $status = \App\Models\GlobalSetting::getByKey('official_registration_open', '0');
        $this->officialRegistrationOpen = ($status === '1');
    }

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['table', 'grid'], true)) {
            $this->viewMode = $mode;
        }
    }

    public function toggleOfficialRegistration(): void
    {
        $current = \App\Models\GlobalSetting::getByKey('official_registration_open', '0');
        $newStatus = ($current === '1') ? '0' : '1';
        \App\Models\GlobalSetting::setByKey('official_registration_open', $newStatus);
        \App\Models\GlobalSetting::setByKey('public_registration_open', $newStatus);
        $this->officialRegistrationOpen = ($newStatus === '1');
        $this->dispatch('notify', [
            'type' => $newStatus === '1' ? 'success' : 'warning',
            'msg'  => $newStatus === '1' ? 'تم فتح جميع بوابات التسجيل المباشرة بنجاح' : 'تم تعليق وإغلاق بوابات التسجيل المباشرة في المنصة'
        ]);
    }

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingFilterRole(): void   { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function openDrawer(int $userId): void
    {
        $this->selectedId     = $userId;
        $this->selectedUser   = User::with(['roles', 'country', 'wilaya', 'organization'])->find($userId);
        $this->drawerOpen     = true;
        $this->viewModalOpen   = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen     = false;
        $this->viewModalOpen   = false;
        $this->selectedUser   = null;
        $this->selectedId     = null;
    }

    public function openRoleModal(int $userId): void
    {
        $this->selectedId     = $userId;
        $this->selectedUser   = User::with('roles')->find($userId);
        $this->newRole        = $this->selectedUser->roles->first()?->name ?? 'VISITOR';
        $this->roleModalOpen  = true;
    }

    public function saveRole(): void
    {
        if ($this->selectedId) {
            $user = User::findOrFail($this->selectedId);
            $user->syncRoles([$this->newRole]);
            $this->roleModalOpen = false;
            $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم تحديث صلاحية الحساب بنجاح']);
        }
    }

    /* ─── Create User Modal ─── */
    public function openCreateModal(): void
    {
        $this->reset(['create_name', 'create_email', 'create_role', 'create_password']);
        $this->create_role     = 'COUNTRY_ADMIN';
        $this->create_password = Str::random(10);
        $this->createModalOpen = true;
    }

    public function generateNewPassword(): void
    {
        $this->create_password = Str::random(10);
    }

    public function saveUser(): void
    {
        $this->validate([
            'create_name'     => 'required|string|max:200',
            'create_email'    => 'required|email|unique:users,email',
            'create_role'     => 'required|string',
            'create_password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'uuid'      => (string) Str::uuid(),
            'name'      => $this->create_name,
            'email'     => $this->create_email,
            'password'  => Hash::make($this->create_password),
            'is_active' => true,
        ]);

        $user->assignRole($this->create_role);

        $this->createModalOpen = false;
        $this->dispatch('notify', [
            'type' => 'success',
            'msg'  => "تم إنشاء حساب ({$this->create_role}) بنجاح. كلمة السر: {$this->create_password}"
        ]);
    }

    public function toggleActive(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->update(['is_active' => !$user->is_active]);
        $this->dispatch('notify', [
            'type' => 'success',
            'msg'  => $user->is_active ? 'تم تفعيل الحساب بنجاح' : 'تم تعطيل الحساب'
        ]);
    }

    public function toggleScanQrPermission(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->update(['can_scan_qr' => !$user->can_scan_qr]);
        $this->dispatch('notify', [
            'type' => 'success',
            'msg'  => $user->can_scan_qr ? 'تم تفعيل صلاحية مسح كود الـ QR' : 'تم سحب صلاحية مسح QR'
        ]);
    }

    public function confirmDelete(int $userId): void
    {
        $this->deleteTargetId    = $userId;
        $this->deleteConfirmOpen = true;
    }

    public function deleteUser(): void
    {
        if ($this->deleteTargetId) {
            $user = User::findOrFail($this->deleteTargetId);
            if ($user->hasRole('SUPER_ADMIN') && User::role('SUPER_ADMIN')->count() <= 1) {
                $this->deleteConfirmOpen = false;
                $this->dispatch('notify', ['type' => 'error', 'msg' => 'لا يمكن حذف حساب المسؤول الرئيسي Super Admin الوحيد']);
                return;
            }
            $user->delete();
            $this->deleteConfirmOpen = false;
            $this->resetPage();
            $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف المستخدم بنجاح']);
        }
    }

    /* ─── Purge All Non-Admin Users ─── */
    public function confirmPurgeAll(): void
    {
        $this->purgeConfirmOpen = true;
    }

    public function purgeAllNonAdminUsers(): void
    {
        // Delete all users that do NOT have SUPER_ADMIN role
        $nonAdminUsers = User::whereDoesntHave('roles', fn($q) => $q->where('name', 'SUPER_ADMIN'))->get();

        $count = 0;
        foreach ($nonAdminUsers as $u) {
            $u->delete();
            $count++;
        }

        $this->purgeConfirmOpen = false;
        $this->resetPage();
        $this->dispatch('notify', [
            'type' => 'success',
            'msg'  => "تم تنظيف النظام وحذف {$count} حساب وإبقاء المسؤولين الكبار فقط"
        ]);
    }

    /* ─── Export Users to Excel (CSV UTF-8) ─── */
    public function exportExcel()
    {
        $users = User::with('roles')->latest()->get();

        $filename = 'WSAP_System_Users_' . date('Y_m_d_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID الرقم',
                'الاسم واللقب',
                'البريد الإلكتروني',
                'الدور / الصلاحية الرسمية',
                'حالة الحساب',
                'صلاحية مسح QR',
                'تاريخ إنشاء الحساب'
            ]);

            foreach ($users as $u) {
                fputcsv($file, [
                    $u->id,
                    $u->name,
                    $u->email,
                    $u->roles->first()?->name ?? '—',
                    $u->is_active ? 'نشط' : 'معطل',
                    $u->can_scan_qr ? 'ممنوح' : 'غير ممنوح',
                    $u->created_at ? $u->created_at->format('Y-m-d H:i') : '—',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $query = User::with('roles')
            ->whereDoesntHave('roles', fn($r) => $r->where('name', 'EXECUTIVE_VIEWER'))
            ->when($this->search, fn($q) => $q->where(function ($sq) {
                $term = '%'.$this->search.'%';
                $sq->where('name', 'like', $term)
                   ->orWhere('email', 'like', $term);
            }))
            ->when($this->filterRole, fn($q) => $q->role($this->filterRole))
            ->when($this->filterStatus !== '', fn($q) => $q->where('is_active', $this->filterStatus === '1'))
            ->latest();

        $allRoles = Role::where('name', '!=', 'EXECUTIVE_VIEWER')->pluck('name');

        return view('livewire.admin.users.index', [
            'users'             => $query->paginate(15),
            'allRoles'          => $allRoles,
            'totalUsers'        => User::whereDoesntHave('roles', fn($r) => $r->where('name', 'EXECUTIVE_VIEWER'))->count(),
            'activeUsers'       => User::where('is_active', true)->whereDoesntHave('roles', fn($r) => $r->where('name', 'EXECUTIVE_VIEWER'))->count(),
            'superAdminCount'   => User::role('SUPER_ADMIN')->count(),
            'countryAdminCount' => User::role('COUNTRY_ADMIN')->count(),
        ]);
    }
}
