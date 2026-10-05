<?php

namespace App\Livewire\Admin;

use App\Enums\ParticipantStatus;
use App\Models\Country;
use App\Models\Edition;
use App\Models\Registration;
use App\Models\Skill;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

use Livewire\WithFileUploads;

#[Layout('components.dashboard.app-shell')]
class AdminRegistrationIndex extends Component
{
    use WithPagination, WithFileUploads;

    public string $search        = '';
    public string $filterStatus  = '';
    public string $filterCountry = '';
    public string $filterSkill   = '';
    public string $filterEdition = '';
    public string $filterRole    = '';
    public string $viewMode      = 'table';

    // Bulk selection
    public array $selectedIds = [];
    public bool $selectAll = false;

    // In-App Document Preview Modal
    public bool   $previewDocModalOpen = false;
    public string $previewDocUrl       = "";
    public string $previewDocTitle     = "";
    public string $previewDocType      = "image";

    // Detail Drawer
    public bool          $drawerOpen          = false;
    public bool          $viewModalOpen       = false;
    public ?Registration $selectedRegistration = null;
    public ?Registration $selectedReg          = null;

    // Status change modal
    public bool    $statusModalOpen   = false;
    public ?int    $statusTargetId    = null;
    public string  $newStatus         = '';
    public string  $rejectionReason   = '';

    // Delete confirm
    public bool $deleteConfirmOpen = false;
    public bool $deleteModalOpen   = false;
    public bool $rejectModalOpen   = false;
    public ?int $deleteTargetId   = null;

    // Edit Registration Modal
    public bool $editModalOpen = false;
    public ?int $editRegistrationId = null;
    public string $editFirstNameAr = '';
    public string $editLastNameAr = '';
    public string $editFirstNameFr = '';
    public string $editLastNameFr = '';
    public string $editEmail = '';
    public string $editPhone = '';
    public string $editCapacityTitle = '';
    public string $editOrganizationName = '';
    public ?int $editSkillId = null;
    public ?int $editCountryId = null;
    public string $editStatus = '';
    public mixed $newPhotoFile = null;
    public mixed $newDocumentFile = null;

    protected $queryString = ['search', 'filterStatus', 'filterCountry', 'filterSkill', 'filterEdition', 'filterRole'];

    public function updatingSearch(): void        { $this->resetPage(); }
    public function updatingFilterStatus(): void  { $this->resetPage(); }
    public function updatingFilterCountry(): void { $this->resetPage(); }
    public function updatingFilterSkill(): void   { $this->resetPage(); }
    public function updatingFilterEdition(): void { $this->resetPage(); }
    public function updatingFilterRole(): void    { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->reset(['search', 'filterStatus', 'filterCountry', 'filterSkill', 'filterEdition', 'filterRole', 'selectedIds', 'selectAll']);
        $this->resetPage();
    }

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedIds = $this->getFilteredQuery()->pluck('id')->map(fn($id) => (string)$id)->all();
        } else {
            $this->selectedIds = [];
        }
    }

    /* ─── Drawer ─── */
    
    public function openRegistrationView(int $id): void
    {
        $this->selectedRegistration = Registration::with([
            'participant.user',
            'country',
            'skill',
            'edition',
            'documents',
        ])->findOrFail($id);
        $this->selectedReg   = $this->selectedRegistration;
        $this->viewModalOpen = true;
        $this->drawerOpen    = true;
    }

    public function openDrawer(int $id): void
    {
        $this->selectedRegistration = Registration::with([
            'participant.user',
            'country',
            'skill',
            'edition',
            'documents',
        ])->findOrFail($id);
        $this->drawerOpen = true;
    }

    /* ─── Status Actions ─── */
    public function approveRegistration(int $id): void
    {
        $reg = Registration::findOrFail($id);
        $reg->update(['status' => ParticipantStatus::APPROVED->value, 'reviewed_at' => now()]);
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم قبول واعتماد طلب التسجيل بنجاح']);
    }

    public function openRejectModal(int $id): void
    {
        $this->statusTargetId  = $id;
        $this->newStatus       = ParticipantStatus::REJECTED->value;
        $this->rejectionReason = '';
        $this->rejectModalOpen  = true;
    }

    public function rejectRegistration(): void
    {
        if ($this->statusTargetId) {
            $reg = Registration::findOrFail($this->statusTargetId);
            $reg->update([
                'status'           => ParticipantStatus::REJECTED->value,
                'rejection_reason' => $this->rejectionReason,
                'reviewed_at'      => now(),
            ]);
            $this->rejectModalOpen = false;
            $this->dispatch('notify', ['type' => 'warning', 'msg' => 'تم رفض طلب التسجيل']);
        }
    }

    public function approveSelected(): void
    {
        if (empty($this->selectedIds)) return;
        Registration::whereIn('id', $this->selectedIds)->update([
            'status' => ParticipantStatus::APPROVED->value,
            'reviewed_at' => now()
        ]);
        $this->selectedIds = [];
        $this->selectAll = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم اعتماد الطلبات المحددة بنجاح']);
    }

    public function printSelected(): void
    {
        if (empty($this->selectedIds)) return;
        $ids = implode(',', $this->selectedIds);
        $this->redirect(route('admin.accreditations.batch-print', ['ids' => $ids]));
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteTargetId    = $id;
        $this->deleteConfirmOpen = true;
    }

    public function deleteRegistration(): void
    {
        if ($this->deleteTargetId) {
            $reg = Registration::find($this->deleteTargetId);
            if ($reg) {
                $reg->documents()->delete();
                $reg->delete();
            }
        }
        $this->deleteConfirmOpen = false;
        $this->deleteTargetId    = null;
        $this->resetPage();
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف التسجيل نهائياً']);
    }

    public function deleteSelected(): void
    {
        if (empty($this->selectedIds)) return;
        
        $regs = Registration::whereIn('id', $this->selectedIds)->get();
        foreach ($regs as $reg) {
            $reg->documents()->delete();
            $reg->delete();
        }

        $this->selectedIds = [];
        $this->selectAll   = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف المسجلين المحددين بنجاح']);
    }

    /* ─── Edit Modal ─── */
    public function openEditModal(int $id): void
    {
        $reg = Registration::with(['participant.user', 'skill', 'country'])->findOrFail($id);
        $this->editRegistrationId   = $reg->id;
        $this->editFirstNameAr      = $reg->participant?->first_name_ar ?? '';
        $this->editLastNameAr       = $reg->participant?->last_name_ar ?? '';
        $this->editFirstNameFr      = $reg->participant?->first_name_fr ?? $reg->participant?->first_name_latin ?? '';
        $this->editLastNameFr       = $reg->participant?->last_name_fr ?? $reg->participant?->last_name_latin ?? '';
        $this->editEmail            = $reg->participant?->email ?? $reg->user?->email ?? '';
        $this->editPhone            = $reg->participant?->phone ?? '';
        $this->editCapacityTitle    = $reg->job_title ?: ($reg->user?->position ?: '');
        $this->editOrganizationName = $reg->organization_name ?? '';
        $this->editSkillId          = $reg->skill_id;
        $this->editCountryId        = $reg->country_id;
        $this->editStatus           = $reg->status instanceof \App\Enums\ParticipantStatus ? $reg->status->value : (string)$reg->status;
        $this->newPhotoFile         = null;
        $this->newDocumentFile      = null;
        $this->editModalOpen        = true;
    }

    public function saveRegistrationEdit(): void
    {
        if (!$this->editRegistrationId) return;

        $reg = Registration::with(['participant.user'])->findOrFail($this->editRegistrationId);

        // 1. Update Registration Job Title / Capacity
        $reg->job_title         = $this->editCapacityTitle;
        $reg->organization_name = $this->editOrganizationName;
        $reg->skill_id          = $this->editSkillId;

        // 2. Upload New Photo if provided
        if ($this->newPhotoFile) {
            $photoPath = $this->newPhotoFile->store('official_photos', 'public');
            $reg->photo_url = asset('storage/' . ltrim($photoPath, '/'));
            if ($reg->user) {
                $reg->user->update(['avatar_path' => $photoPath]);
            }
        }

        // 3. Upload New Document File if provided
        if ($this->newDocumentFile) {
            $docPath = $this->newDocumentFile->store('official_id_cards', 'public');
            $reg->national_id_pdf_path = $docPath;
        }

        $reg->save();

        // 4. Update Participant Profile
        if ($reg->participant) {
            $reg->participant->update([
                'first_name_ar' => $this->editFirstNameAr,
                'last_name_ar'  => $this->editLastNameAr,
                'first_name_fr' => $this->editFirstNameFr,
                'last_name_fr'  => $this->editLastNameFr,
                'first_name_en' => $this->editFirstNameFr,
                'last_name_en'  => $this->editLastNameFr,
                'email'         => $this->editEmail,
                'phone'         => $this->editPhone,
            ]);
        }

        // 5. Update User Record
        if ($reg->user) {
            $fullName = trim(($this->editFirstNameAr ?: $this->editFirstNameFr) . ' ' . ($this->editLastNameAr ?: $this->editLastNameFr));
            $reg->user->update([
                'name'     => $fullName ?: $reg->user->name,
                'email'    => $this->editEmail ?: $reg->user->email,
                'position' => $this->editCapacityTitle,
            ]);
        }

        $this->editModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم تحديث بيانات المسجل والصور والملفات بنجاح']);
    }

    private function getFilteredQuery()
    {
        return Registration::with(['participant.user', 'country', 'skill', 'edition'])
            ->when($this->search, fn($q) => $q->where(function ($sq) {
                $term = '%'.$this->search.'%';
                $sq->where('registration_number', 'like', $term)
                   ->orWhere('verification_token', 'like', $term)
                   ->orWhereHas('participant', fn($p) => 
                       $p->where('first_name_ar', 'like', $term)
                         ->orWhere('last_name_ar', 'like', $term)
                         ->orWhere('first_name_fr', 'like', $term)
                         ->orWhere('last_name_fr', 'like', $term)
                         ->orWhere('email', 'like', $term)
                         ->orWhere('phone', 'like', $term)
                         ->orWhere('national_id', 'like', $term)
                         ->orWhere('passport_number', 'like', $term)
                   )
                   ->orWhereHas('participant.user', fn($u) => 
                       $u->where('name', 'like', $term)
                         ->orWhere('email', 'like', $term)
                   );
            }))
            ->when($this->filterStatus,  fn($q) => $q->where('status',     $this->filterStatus))
            ->when($this->filterCountry, fn($q) => $q->where('country_id', $this->filterCountry))
            ->when($this->filterSkill,   fn($q) => $q->where('skill_id',   $this->filterSkill))
            ->when($this->filterEdition, fn($q) => $q->where('edition_id', $this->filterEdition))
            ->when($this->filterRole, function($q) {
                $role = strtoupper($this->filterRole);
                if ($role === 'VISITOR' || $role === 'PARTICIPANT') {
                    $q->where(function($subQ) {
                        $subQ->where(function($innerQ) {
                            $innerQ->whereHas('participant.user.roles', fn($rQ) => $rQ->whereIn('name', ['VISITOR', 'PARTICIPANT']))
                                   ->orWhereHas('user.roles', fn($rQ) => $rQ->whereIn('name', ['VISITOR', 'PARTICIPANT']));
                        })
                        ->whereDoesntHave('participant.user.roles', fn($rQ) => $rQ->whereIn('name', ['EXPERT', 'SPEAKER', 'COUNTRY_ADMIN', 'MEDIA_MANAGER']))
                        ->whereDoesntHave('user.roles', fn($rQ) => $rQ->whereIn('name', ['EXPERT', 'SPEAKER', 'COUNTRY_ADMIN', 'MEDIA_MANAGER']));
                    });
                } elseif ($role === 'COUNTRY_ADMIN') {
                    $q->where(function($subQ) {
                        $subQ->whereHas('participant.user.roles', fn($rQ) => $rQ->where('name', 'COUNTRY_ADMIN'))
                             ->orWhereHas('user.roles', fn($rQ) => $rQ->where('name', 'COUNTRY_ADMIN'))
                             ->orWhere('job_title', 'like', '%وزير%')
                             ->orWhere('job_title', 'like', '%وفد%')
                             ->orWhereHas('participant.user', fn($uQ) => $uQ->where('position', 'like', '%وزير%')->orWhere('position', 'like', '%وفد%'));
                    });
                } else {
                    $q->where(function($subQ) use ($role) {
                        $subQ->whereHas('participant.user.roles', fn($rQ) => $rQ->where('name', $role))
                             ->orWhereHas('user.roles', fn($rQ) => $rQ->where('name', $role));
                    });
                }
            })
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at');
    }

    
    
    /* ─── In-App Document Preview ─── */
    public function openDocPreview(string $url, string $title): void
    {
        $this->previewDocUrl   = $url;
        $this->previewDocTitle = $title;

        $cleanUrl = strtolower(strtok($url, "?"));
        if (str_ends_with($cleanUrl, ".pdf")) {
            $this->previewDocType = "pdf";
        } else {
            $this->previewDocType = "image";
        }

        $this->previewDocModalOpen = true;
    }

    public function closeDocPreview(): void
    {
        $this->previewDocModalOpen = false;
        $this->previewDocUrl       = "";
        $this->previewDocTitle     = "";
    }

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['table', 'grid'], true)) {
            $this->viewMode = $mode;
        }
    }

    public function exportExcel()
    {
        $registrations = $this->getFilteredQuery()->get();

        $csvFileName = 'africa_skills_registrations_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$csvFileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($registrations) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID',
                'Registration Number',
                'Full Name (Arabic)',
                'Full Name (Latin)',
                'Email',
                'Phone',
                'Country',
                'Capacity / Skill',
                'Status',
                'Submitted Date'
            ]);

            foreach ($registrations as $reg) {
                $nameAr = trim(($reg->participant?->first_name_ar ?? '') . ' ' . ($reg->participant?->last_name_ar ?? ''));
                $nameFr = trim(($reg->participant?->first_name_fr ?? '') . ' ' . ($reg->participant?->last_name_fr ?? ''));

                fputcsv($file, [
                    $reg->id,
                    $reg->registration_number,
                    $nameAr ?: ($reg->user?->name ?? 'N/A'),
                    $nameFr ?: ($reg->user?->name ?? 'N/A'),
                    $reg->participant?->email ?? $reg->user?->email ?? '',
                    $reg->participant?->phone ?? '',
                    $reg->country?->name_ar ?? '',
                    $reg->job_title ?: ($reg->skill?->name_ar ?? 'اعتماد عام'),
                    $reg->status instanceof \BackedEnum ? $reg->status->value : (string) ($reg->status ?? ""),
                    $reg->created_at?->format('Y-m-d H:i') ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $query = $this->getFilteredQuery();

        $statuses = ParticipantStatus::cases();

        return view('livewire.admin.registrations.index', [
            'registrations'      => $query->paginate(15),
            'statuses'           => $statuses,
            'countries'          => Country::orderBy('name_ar')->get(),
            'skills'             => Skill::where('is_active', true)->orderBy('name_ar')->get(),
            'editions'           => Edition::orderByDesc('year')->get(),
            'totalCount'         => Registration::count(),
            'totalRegistrations' => Registration::count(),
            'pendingCount'       => Registration::whereIn('status', [ParticipantStatus::PENDING->value, ParticipantStatus::SUBMITTED->value, ParticipantStatus::UNDER_REVIEW->value, 'PENDING', 'pending'])->count(),
            'approvedCount'      => Registration::whereIn('status', [ParticipantStatus::APPROVED->value, 'APPROVED', 'approved'])->count(),
            'rejectedCount'      => Registration::whereIn('status', [ParticipantStatus::REJECTED->value, 'REJECTED', 'rejected'])->count(),
        ]);
    }
}
