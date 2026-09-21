<?php

namespace App\Livewire\Admin;

use App\Models\Country;
use App\Models\Registration;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.dashboard.app-shell')]
class AdminCountryIndex extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $filterStatus = '';
    public string $viewMode     = 'table'; // 'table' or 'grid'

    public bool  $formOpen      = false;
    public bool  $isEditing     = false;
    public ?int  $editingId     = null;
    
    public bool  $drawerOpen    = false;
    public bool  $viewModalOpen  = false;
    public ?Country $selected   = null;
    
    public bool  $deleteConfirmOpen = false;
    public ?int  $deleteTargetId   = null;

    #[Validate('required|min:2')] public string $name_ar   = '';
    #[Validate('required|min:2')] public string $name_fr   = '';
    public string $name_en   = '';
    public string $code      = '';
    public string $flag_emoji = '';
    public string $continent  = 'أفريقيا';
    public bool   $is_active  = true;

    protected $queryString = ['search', 'filterStatus'];

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['table', 'grid'], true)) {
            $this->viewMode = $mode;
        }
    }

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingFilterStatus(): void  { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->formOpen  = true;
    }

    public function openEdit(int $id): void
    {
        $country = Country::findOrFail($id);
        $this->editingId    = $id;
        $this->name_ar      = $country->name_ar ?? '';
        $this->name_fr      = $country->name_fr ?? '';
        $this->name_en      = $country->name_en ?? '';
        $this->code         = $country->code;
        $this->flag_emoji   = $country->flag ?? '';
        $this->continent    = 'أفريقيا';
        $this->is_active    = (bool)($country->is_active ?? true);
        $this->isEditing    = true;
        $this->formOpen     = true;
    }

    public function save(): void
    {
        $this->validate([
            'name_ar' => 'required|min:2',
            'name_fr' => 'required|min:2'
        ]);

        $codeClean = strtoupper(trim($this->code));
        if (empty($codeClean)) {
            $nameStr = strtoupper(trim($this->name_en ?: $this->name_fr));
            $codeClean = substr(preg_replace('/[^A-Z]/', '', $nameStr) ?: 'XX', 0, 2);
        }

        $iso2Val   = strlen($codeClean) >= 2 ? substr($codeClean, 0, 2) : $codeClean;
        $iso3Val   = strlen($codeClean) === 3 ? $codeClean : (strlen($iso2Val) === 2 ? $iso2Val . 'A' : 'XXX');

        $data = [
            'name_ar'    => $this->name_ar,
            'name_fr'    => $this->name_fr,
            'name_en'    => $this->name_en ?: $this->name_fr,
            'iso2'       => $iso2Val,
            'iso3'       => $iso3Val,
            'flag'       => $this->flag_emoji,
            'is_active'  => $this->is_active,
        ];

        if ($this->isEditing) {
            Country::findOrFail($this->editingId)->update($data);
            $msg = 'تم تحديث بيانات الدولة بنجاح';
        } else {
            Country::create($data);
            $msg = 'تم إضافة الدولة والوفد بنجاح';
        }

        $this->formOpen = false;
        $this->resetForm();
        $this->dispatch('notify', ['type' => 'success', 'msg' => $msg]);
    }

    public function toggleActive(int $id): void
    {
        $c = Country::findOrFail($id);
        $c->update(['is_active' => !$c->is_active]);
        $this->dispatch('notify', [
            'type' => 'success',
            'msg'  => $c->is_active ? 'تم تفعيل مشاركة الدولة والوفد' : 'تم تعطيل الدولة'
        ]);
    }

    public function openDrawer(int $id): void
    {
        $this->selected      = Country::withCount(['registrations'])->find($id);
        $this->drawerOpen    = true;
        $this->viewModalOpen = true;
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteTargetId    = $id;
        $this->deleteConfirmOpen = true;
    }

    public function deleteCountry(): void
    {
        if ($this->deleteTargetId) {
            Country::findOrFail($this->deleteTargetId)->delete();
            $this->deleteConfirmOpen = false;
            $this->resetPage();
            $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف الدولة من النظام']);
        }
    }

    private function resetForm(): void
    {
        $this->editingId  = null;
        $this->name_ar    = $this->name_fr = $this->name_en = $this->code = $this->flag_emoji = '';
        $this->continent  = 'أفريقيا';
        $this->is_active  = true;
        $this->resetErrorBag();
    }

    public function exportExcel()
    {
        $countries = Country::withCount('registrations')->orderBy('name_ar')->get();

        $csvData = [];
        $csvData[] = ['#ID', 'الرمز ISO', 'اسم الدولة / الوفد بالعربية', 'الاسم بالفرنسية', 'القارة', 'عدد المسجلين والمعتمدين', 'حالة المشاركة'];

        foreach ($countries as $c) {
            $csvData[] = [
                $c->id,
                $c->code ?: '—',
                $c->name_ar,
                $c->name_fr,
                'أفريقيا',
                $c->registrations_count,
                $c->is_active ? 'نشطة ومشاركة' : 'معطلة',
            ];
        }

        $filename = 'WSAP_Delegations_Countries_' . date('Y_m_d_His') . '.csv';

        return response()->streamDownload(function () use ($csvData) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function render()
    {
        $query = Country::withCount(['registrations'])
            ->when($this->search, fn($q) => $q->where(fn($sq) =>
                $sq->where('name_ar','like','%'.$this->search.'%')
                  ->orWhere('name_fr','like','%'.$this->search.'%')
                  ->orWhere('name_en','like','%'.$this->search.'%')
                  ->orWhere('iso2','like','%'.$this->search.'%')->orWhere('iso3','like','%'.$this->search.'%')
            ))
            ->when($this->filterStatus !== '', fn($q) => $q->where('is_active', $this->filterStatus === '1'))
            ->orderBy('name_ar');

        return view('livewire.admin.countries.index', [
            'countries'       => $query->paginate(15),
            'totalCountries'  => Country::count(),
            'activeCountries' => Country::where('is_active', true)->count(),
            'totalDelegates'  => Registration::count(),
        ]);
    }
}
