<?php

namespace App\Livewire/Admin;

use App\Models\AuditLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.dashboard.app-shell')]
class AdminAuditLogIndex extends Component
{
    use WithPagination;

    public string $search      = '';
    public string $filterEvent = '';
    public string $filterDate  = '';

    // Drawer
    public bool      $drawerOpen  = false;
    public ?AuditLog $selectedLog = null;

    protected $queryString = ['search', 'filterEvent', 'filterDate'];

    public function updatedSearch(): void      { $this->resetPage(); }
    public function updatedFilterEvent(): void { $this->resetPage(); }
    public function updatedFilterDate(): void  { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->search      = '';
        $this->filterEvent = '';
        $this->filterDate  = '';
        $this->resetPage();
    }

    public function openDrawer(int $id): void
    {
        $this->selectedLog = AuditLog::with('user')->find($id);
        $this->drawerOpen  = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen  = false;
        $this->selectedLog = null;
    }

    public function exportCsv()
    {
        $logs = AuditLog::with('user')
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('event', 'like', '%'.$this->search.'%')
                  ->orWhere('ip_address', 'like', '%'.$this->search.'%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%'.$this->search.'%')->orWhere('email', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->filterEvent, fn($q) => $q->where('event', $this->filterEvent))
            ->when($this->filterDate === 'today', fn($q) => $q->whereDate('created_at', today()))
            ->when($this->filterDate === 'week',  fn($q) => $q->where('created_at', '>=', now()->subDays(7)))
            ->when($this->filterDate === 'month', fn($q) => $q->where('created_at', '>=', now()->subDays(30)))
            ->latest()
            ->get();

        $csvData = [];
        $csvData[] = ['#ID', 'الحدث / العملية', 'المستخدم', 'البريد الإلكتروني', 'عنوان IP', 'متصفح المستخدم User Agent', 'تاريخ ووقت العملية'];

        foreach ($logs as $l) {
            $csvData[] = [
                $l->id,
                $l->event,
                $l->user?->name ?? 'نظام / زائر',
                $l->user?->email ?? '—',
                $l->ip_address,
                $l->user_agent,
                $l->created_at?->format('Y-m-d H:i:s'),
            ];
        }

        $filename = 'WSAP_Security_Audit_Logs_' . date('Y_m_d_His') . '.csv';

        return response()->streamDownload(function () use ($csvData) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function render()
    {
        $query = AuditLog::with('user')
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('event', 'like', '%'.$this->search.'%')
                  ->orWhere('ip_address', 'like', '%'.$this->search.'%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%'.$this->search.'%')->orWhere('email', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->filterEvent, fn($q) => $q->where('event', $this->filterEvent))
            ->when($this->filterDate === 'today', fn($q) => $q->whereDate('created_at', today()))
            ->when($this->filterDate === 'week',  fn($q) => $q->where('created_at', '>=', now()->subDays(7)))
            ->when($this->filterDate === 'month', fn($q) => $q->where('created_at', '>=', now()->subDays(30)))
            ->latest();

        return view('livewire.admin.audit.index', [
            'logs'         => $query->paginate(20),
            'totalLogs'    => AuditLog::count(),
            'authLogsCount'=> AuditLog::whereIn('event', ['LOGIN', 'LOGOUT', 'AUTH_SUCCESS', 'AUTH_FAILURE'])->count(),
            'systemEvents' => AuditLog::whereNotIn('event', ['LOGIN', 'LOGOUT'])->count(),
            'uniqueIPs'    => AuditLog::distinct('ip_address')->count('ip_address'),
            'events'       => AuditLog::select('event')->distinct()->pluck('event'),
        ]);
    }
}
