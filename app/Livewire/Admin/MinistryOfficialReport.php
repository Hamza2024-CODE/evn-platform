<?php

namespace App\Livewire\Admin;

use App\Enums\ParticipantStatus;
use App\Models\Country;
use App\Models\Edition;
use App\Models\Registration;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout("components.layouts.public")]
class MinistryOfficialReport extends Component
{
    public ?string $filterCountry = null;
    public string $filterRole = "ALL";
    public string $filterStatus = "ALL";
    public string $searchTerm = "";
    public string $reportRefNumber = "";
    public string $generationTimestamp = "";

    public function mount()
    {
        $countryParam = request()->get("country");
        $this->filterCountry = !empty($countryParam) ? (string) $countryParam : null;

        $roleParam = request()->get("role");
        $this->filterRole = !empty($roleParam) ? (string) $roleParam : "ALL";

        $statusParam = request()->get("status");
        $this->filterStatus = !empty($statusParam) ? (string) $statusParam : "ALL";

        $this->searchTerm = (string) (request()->get("search") ?? "");

        $this->reportRefNumber = "WSAP-MFEP-" . date("Ymd") . "-" . strtoupper(substr(md5(now()->toDateTimeString()), 0, 5));
        $this->generationTimestamp = now()->locale("ar")->isoFormat("D MMMM YYYY - HH:mm");
    }

    public function resetFilters()
    {
        $this->filterCountry = null;
        $this->filterRole = "ALL";
        $this->filterStatus = "ALL";
        $this->searchTerm = "";
    }

    public function render()
    {
        $query = Registration::with([
            "participant.organization",
            "participant.user.roles",
            "user.roles",
            "country",
            "skill",
            "edition"
        ]);

        if (!empty($this->filterCountry)) {
            $query->where("country_id", $this->filterCountry);
        }

        if ($this->filterStatus !== "ALL") {
            $query->where("status", $this->filterStatus);
        }

        if ($this->filterRole !== "ALL") {
            $roleMap = [
                "VIP"             => ["EXECUTIVE_VIEWER"],
                "DELEGATION_HEAD" => ["COUNTRY_ADMIN"],
                "EXPERT"          => ["JUDGE", "EXPERT"],
                "COMPETITOR"      => ["PARTICIPANT"],
                "SPEAKER"         => ["KEYNOTE_SPEAKER", "PANELIST"],
                "MEDIA"           => ["MEDIA_MANAGER"],
                "ORGANIZER"       => ["ORGANIZATION_ADMIN", "SUPER_ADMIN", "NATIONAL_ADMIN"],
                "GUEST"           => ["VISITOR", "GENERAL_PUBLIC"],
            ];

            if (isset($roleMap[$this->filterRole])) {
                $targetRoles = $roleMap[$this->filterRole];
                $query->where(function($q) use ($targetRoles) {
                    $q->whereHas("user.roles", fn($r) => $r->whereIn("name", $targetRoles))
                      ->orWhereHas("participant.user.roles", fn($r) => $r->whereIn("name", $targetRoles));
                });
            }
        }

        if (!empty($this->searchTerm)) {
            $term = "%" . trim($this->searchTerm) . "%";
            $query->where(function($q) use ($term) {
                $q->where("registration_number", "like", $term)
                  ->orWhere("job_title", "like", $term)
                  ->orWhere("organization_name", "like", $term)
                  ->orWhereHas("participant", fn($p) => 
                      $p->where("first_name_ar", "like", $term)
                        ->orWhere("last_name_ar", "like", $term)
                        ->orWhere("first_name_fr", "like", $term)
                        ->orWhere("last_name_fr", "like", $term)
                        ->orWhere("passport_number", "like", $term)
                        ->orWhere("national_id", "like", $term)
                        ->orWhere("email", "like", $term)
                        ->orWhere("phone", "like", $term)
                  )
                  ->orWhereHas("country", fn($c) =>
                      $c->where("name_ar", "like", $term)
                        ->orWhere("name_fr", "like", $term)
                        ->orWhere("iso2", "like", $term)
                  );
            });
        }

        $registrations = $query->orderBy("country_id")
            ->orderBy("created_at")
            ->get();

        // Statistical summary
        $totalRegistered = Registration::count();
        $approvedCount = Registration::whereIn("status", [ParticipantStatus::APPROVED->value, "APPROVED", "approved"])->count();
        $pendingCount = Registration::whereIn("status", [ParticipantStatus::PENDING->value, ParticipantStatus::SUBMITTED->value, ParticipantStatus::UNDER_REVIEW->value, "PENDING", "pending", "SUBMITTED", "UNDER_REVIEW"])->count();
        $rejectedCount = Registration::whereIn("status", [ParticipantStatus::REJECTED->value, "REJECTED", "rejected"])->count();
        
        $countriesRepresented = Registration::whereNotNull("country_id")->distinct("country_id")->count("country_id");

        // Breakdown by delegation/country
        $delegationsSummary = Country::whereHas("registrations")
            ->withCount(["registrations", "registrations as approved_registrations_count" => function($q) {
                $q->whereIn("status", [ParticipantStatus::APPROVED->value, "APPROVED", "approved"]);
            }])
            ->orderByDesc("registrations_count")
            ->take(15)
            ->get();

        return view("livewire.admin.reports.ministry", [
            "registrations"        => $registrations,
            "totalRegistered"      => $totalRegistered,
            "approvedCount"        => $approvedCount,
            "pendingCount"         => $pendingCount,
            "rejectedCount"        => $rejectedCount,
            "countriesRepresented" => $countriesRepresented,
            "delegationsSummary"   => $delegationsSummary,
            "countries"            => Country::orderBy("name_ar")->get(),
            "statuses"             => ParticipantStatus::cases(),
            "activeEdition"        => Edition::where("is_active", true)->first() ?? Edition::latest()->first(),
            "reportRefNumber"      => $this->reportRefNumber,
            "generationTimestamp"  => $this->generationTimestamp,
        ]);
    }
}
