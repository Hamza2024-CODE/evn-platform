<?php

namespace App\Livewire\Admin;

use App\Models\Edition;
use App\Models\EditionDate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.dashboard.app-shell')]
class AdminEditionIndex extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterStatus = '';
    public string $viewMode     = 'table'; // 'table' or 'grid'

    // Form Modal
    public bool   $formOpen  = false;
    public bool   $isEditing = false;
    public ?int   $editingId = null;

    #[Validate('required|integer|min:2020|max:2050')]
    public ?int   $year     = null;

    #[Validate('required|min:2')]
    public string $name_ar  = '';

    #[Validate('required|min:2')]
    public string $name_fr  = '';

    #[Validate('nullable')]
    public string $name_en  = '';

    #[Validate('required|in:DRAFT,ONGOING,COMPLETED,draft,ongoing,completed')]
    public string $status   = 'ONGOING';

    public bool   $is_active = false;

    // Sub-form for important dates
    public array $dates = [];

    // View Details Modal
    public bool     $drawerOpen      = false;
    public bool     $viewModalOpen   = false;
    public ?Edition $selectedEdition = null;

    // Delete Modal
    public bool $deleteConfirmOpen = false;
    public ?int $deleteTargetId   = null;

    protected $queryString = ['search', 'filterStatus'];

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['table', 'grid'], true)) {
            $this->viewMode = $mode;
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->formOpen  = true;
    }

    public function openEdit(int $id): void
    {
        $e = Edition::with('dates')->findOrFail($id);
        $this->editingId = $id;
        $this->year      = $e->year;
        $this->name_ar   = $e->name_ar ?? '';
        $this->name_fr   = $e->name_fr ?? '';
        $this->name_en   = $e->name_en ?? '';
        $this->status    = strtoupper($e->status ?? 'ONGOING');
        $this->is_active = (bool) $e->is_active;

        $this->dates = $e->dates->map(fn($d) => [
            'id'          => $d->id,
            'label_ar'    => $d->location_ar ?? '',
            'label_fr'    => $d->location_fr ?? '',
            'event_date'  => $d->start_at?->format('Y-m-d') ?? '',
            'end_date'    => $d->end_at?->format('Y-m-d') ?? '',
        ])->toArray();

        $this->isEditing = true;
        $this->formOpen  = true;
    }

    public function addDate(): void
    {
        $this->dates[] = [
            'id'         => null,
            'label_ar'   => '',
            'label_fr'   => '',
            'event_date' => '',
            'end_date'   => '',
        ];
    }

    public function removeDate(int $idx): void
    {
        unset($this->dates[$idx]);
        $this->dates = array_values($this->dates);
    }

    public function save(): void
    {
        $this->validate([
            'year'    => 'required|integer|min:2020|max:2050',
            'name_ar' => 'required|min:2',
            'name_fr' => 'required|min:2',
            'status'  => 'required',
        ]);

        $data = [
            'year'      => $this->year,
            'name_ar'   => $this->name_ar,
            'name_fr'   => $this->name_fr,
            'name_en'   => $this->name_en ?: $this->name_fr,
            'status'    => strtoupper($this->status),
            'is_active' => $this->is_active,
        ];

        if ($this->is_active) {
            // Deactivate other editions if setting this one active
            Edition::where('id', '!=', $this->editingId)->update(['is_active' => false]);
        }

        if ($this->isEditing) {
            $edition = Edition::findOrFail($this->editingId);
            $edition->update($data);
            $edition->dates()->delete();
        } else {
            $edition = Edition::create($data);
        }

        foreach ($this->dates as $date) {
            if (!empty($date['event_date']) || !empty($date['label_ar'])) {
                $edition->dates()->create([
                    'location_ar' => $date['label_ar'] ?? '',
                    'location_fr' => $date['label_fr'] ?? '',
                    'start_at'    => !empty($date['event_date']) ? $date['event_date'] : null,
                    'end_at'      => !empty($date['end_date']) ? $date['end_date'] : null,
                    'is_active'   => true,
                ]);
            }
        }

        $this->formOpen = false;
        $this->resetForm();
        $this->dispatch('notify', ['type' => 'success', 'msg' => $this->isEditing ? 'تم تحديث الدورة بنجاح' : 'تم إضافة الدورة الفعالية بنجاح']);
    }

    public function toggleActive(int $id): void
    {
        $edition = Edition::findOrFail($id);
        $newActive = !$edition->is_active;

        if ($newActive) {
            Edition::where('id', '!=', $id)->update(['is_active' => false]);
        }

        $edition->update(['is_active' => $newActive]);
        $this->dispatch('notify', ['type' => 'success', 'msg' => $newActive ? 'تم تفعيل الدورة كطبعة رسمية حية' : 'تم تعطيل نشاط الطبعة']);
    }

    public function openDrawer(int $id): void
    {
        $this->selectedEdition = Edition::with(['dates', 'countries'])->find($id);
        $this->drawerOpen    = true;
        $this->viewModalOpen = true;
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteTargetId    = $id;
        $this->deleteConfirmOpen = true;
    }

    public function deleteEdition(): void
    {
        if ($this->deleteTargetId) {
            Edition::findOrFail($this->deleteTargetId)->delete();
            $this->deleteConfirmOpen = false;
            $this->resetPage();
            $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف الدورة بنجاح']);
        }
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->year      = date('Y');
        $this->name_ar   = $this->name_fr = $this->name_en = '';
        $this->status    = 'ONGOING';
        $this->is_active = false;
        $this->dates     = [];
        $this->resetErrorBag();
    }

    public function render()
    {
        $query = Edition::withCount(['countries', 'dates'])
            ->when($this->search, fn($q) => $q->where(function ($sq) {
                $term = '%'.$this->search.'%';
                $sq->where('name_ar', 'like', $term)
                   ->orWhere('name_fr', 'like', $term)
                   ->orWhere('name_en', 'like', $term)
                   ->orWhere('year',    'like', $term);
            }))
            ->when($this->filterStatus, fn($q) => $q->where('status', strtoupper($this->filterStatus)))
            ->orderByDesc('year');

        return view('livewire.admin.editions.index', [
            'editions'            => $query->paginate(12),
            'totalEditions'       => Edition::count(),
            'activeEditionsCount' => Edition::where('is_active', true)->count(),
            'completedCount'      => Edition::whereIn('status', ['COMPLETED', 'completed'])->count(),
            'draftCount'          => Edition::whereIn('status', ['DRAFT', 'draft'])->count(),
            'activeEdition'       => Edition::where('is_active', true)->first(),
        ]);
    }
}
