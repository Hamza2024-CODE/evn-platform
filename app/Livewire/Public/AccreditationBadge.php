<?php

namespace App\Livewire\Public;

use App\Models\Badge;
use App\Models\DelegationMember;
use App\Models\ParticipantProfile;
use App\Models\Registration;
use App\Models\User;
use App\Services\CertificateService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.public')]
class AccreditationBadge extends Component
{
    public ?Badge $badge = null;
    public ?Registration $registration = null;
    public ?User $user = null;
    public string $roleTitle = 'COMPETITOR';
    public string $token = '';

    public function mount(string $identifier)
    {
        $identifier = trim($identifier);

        // 1. Try finding Badge by access_token or badge_uuid FIRST
        $this->badge = Badge::with(['user.roles', 'user.country', 'user.participant'])
            ->where('access_token', $identifier)
            ->orWhere('badge_uuid', $identifier)
            ->first();

        if ($this->badge) {
            $this->token = $this->badge->access_token;
            $this->user  = $this->badge->user;

            if (!empty($this->badge->role_title) && $this->badge->role_title !== 'COMPETITOR') {
                $this->roleTitle = strtoupper($this->badge->role_title);
            } else {
                $userRole = $this->badge->user?->roles->first()?->name;
                $this->roleTitle = match ($userRole) {
                    'EXECUTIVE_VIEWER'                  => 'MINISTERIAL EXECUTIVE OBSERVER',
                    'COUNTRY_ADMIN'                     => 'HEAD OF OFFICIAL DELEGATION',
                    'MEDIA_MANAGER'                     => 'MEDIA',
                    'JUDGE', 'EXPERT'                   => 'EXPERT JUDGE',
                    'ORGANIZATION_ADMIN', 'SUPER_ADMIN' => 'ORGANIZER',
                    default                             => strtoupper($this->badge->role_title ?? 'COMPETITOR'),
                };
            }

            $this->registration = Registration::with(['participant', 'country', 'skill', 'organization', 'wilaya'])
                ->whereHas('participant', fn($p) => $p->where('user_id', $this->badge->user_id))
                ->latest()
                ->first();
            return;
        }

        // 2. Try finding DelegationMember by uuid, id, passport_number, nin_number, or email
        $delegationMember = DelegationMember::with(['delegation.country', 'skill', 'user'])
            ->where('uuid', $identifier)
            ->orWhere('passport_number', $identifier)
            ->orWhere('nin_number', $identifier)
            ->orWhere('email', $identifier)
            ->when(is_numeric($identifier), fn($q) => $q->orWhere('id', (int)$identifier))
            ->first();

        if ($delegationMember) {
            $roleKey = strtoupper($delegationMember->member_type ?? 'PARTICIPANT');
            $this->roleTitle = match (true) {
                str_contains($roleKey, 'HEAD') || str_contains($roleKey, 'LEADER') || str_contains($roleKey, 'CHEF') || str_contains($roleKey, 'DELEGATE') || str_contains($roleKey, 'COUNTRY_ADMIN') => 'HEAD OF OFFICIAL DELEGATION',
                str_contains($roleKey, 'MINISTERIAL') || str_contains($roleKey, 'MINISTER') || str_contains($roleKey, 'EXECUTIVE') => 'MINISTERIAL EXECUTIVE OBSERVER',
                str_contains($roleKey, 'EXPERT') || str_contains($roleKey, 'JUDGE') => 'EXPERT JUDGE',
                str_contains($roleKey, 'VVIP') => 'VVIP HIGH EXECUTIVE',
                str_contains($roleKey, 'VIP') => 'VIP DIPLOMATIC',
                str_contains($roleKey, 'PRESS') || str_contains($roleKey, 'MEDIA') => 'MEDIA',
                str_contains($roleKey, 'SUPERVISOR') => 'SUPERVISOR',
                default => 'COMPETITOR',
            };

            $fullName = trim($delegationMember->first_name . ' ' . $delegationMember->last_name);
            $country = $delegationMember->delegation?->country;

            if ($delegationMember->user) {
                $this->user = $delegationMember->user;
            } else {
                $this->user = new User([
                    'name'       => $fullName,
                    'email'      => $delegationMember->email ?? ($delegationMember->passport_number ?: 'delegate-' . $delegationMember->id),
                    'country_id' => $country?->id,
                ]);
                $this->user->setRelation('country', $country);
            }

            $this->token = $delegationMember->uuid ?? ('WSAP-DEL-' . $delegationMember->id);

            $this->registration = new Registration();
            $p = new ParticipantProfile([
                'first_name_ar'    => $delegationMember->first_name,
                'last_name_ar'     => $delegationMember->last_name,
                'first_name_latin' => $delegationMember->first_name,
                'last_name_latin'  => $delegationMember->last_name,
            ]);
            $this->registration->setRelation('participant', $p);
            $this->registration->setRelation('country', $country);
            $this->registration->setRelation('skill', $delegationMember->skill);
            return;
        }

        // 3. Try finding Registration by registration_number, verification_token, or uuid
        $registration = Registration::with(['participant', 'country', 'skill', 'organization', 'user.roles', 'user.badges'])
            ->where('registration_number', $identifier)
            ->orWhere('verification_token', $identifier)
            ->orWhere('uuid', $identifier)
            ->first();

        if (!$registration) {
            $service = new CertificateService();
            $registration = $service->verifyByNumber($identifier) ?? $service->verifyByToken($identifier);
        }

        if ($registration) {
            $this->registration = $registration;
            $this->token = $registration->verification_token ?? $registration->uuid;
            $this->user  = $registration->user;

            $badge = $registration->user?->badges->first();
            if ($badge && !empty($badge->role_title)) {
                $this->roleTitle = strtoupper($badge->role_title);
            } else {
                $userRole = $registration->user?->roles->first()?->name;
                $this->roleTitle = match ($userRole) {
                    'EXECUTIVE_VIEWER'                  => 'MINISTERIAL EXECUTIVE OBSERVER',
                    'COUNTRY_ADMIN'                     => 'HEAD OF OFFICIAL DELEGATION',
                    'MEDIA_MANAGER'                     => 'MEDIA',
                    'JUDGE', 'EXPERT'                   => 'EXPERT JUDGE',
                    'ORGANIZATION_ADMIN', 'SUPER_ADMIN' => 'ORGANIZER',
                    default                             => strtoupper($registration->job_title ?? 'COMPETITOR'),
                };
            }
            return;
        }

        // 4. Fallback: User by uuid, email, or id
        $user = User::with(['roles', 'country', 'organization', 'wilaya', 'participant', 'badges'])
            ->where('uuid', $identifier)
            ->orWhere('email', $identifier)
            ->when(is_numeric($identifier), fn($q) => $q->orWhere('id', (int)$identifier))
            ->first();

        if ($user) {
            $this->user = $user;
            
            $existingBadge = $user->badges->first();
            if ($existingBadge && !empty($existingBadge->role_title)) {
                $roleTitle = strtoupper($existingBadge->role_title);
                $this->badge = $existingBadge;
            } else {
                $userRole  = $user->roles->first()?->name;
                $roleTitle = match ($userRole) {
                    'EXECUTIVE_VIEWER'                  => 'MINISTERIAL EXECUTIVE OBSERVER',
                    'COUNTRY_ADMIN'                     => 'HEAD OF OFFICIAL DELEGATION',
                    'MEDIA_MANAGER'                     => 'MEDIA',
                    'JUDGE', 'EXPERT'                   => 'EXPERT JUDGE',
                    'ORGANIZATION_ADMIN', 'SUPER_ADMIN' => 'ORGANIZER',
                    default                             => 'COMPETITOR',
                };

                $this->badge = Badge::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'badge_uuid'   => (string) Str::uuid(),
                        'access_token' => Str::random(32),
                        'role_title'   => $roleTitle,
                        'status'       => 'ACTIVE',
                    ]
                );
            }

            $this->roleTitle    = strtoupper($this->badge->role_title);
            $this->token        = $this->badge->access_token;
            $this->registration = Registration::with(['participant', 'country', 'skill', 'organization', 'wilaya'])
                ->whereHas('participant', fn($p) => $p->where('user_id', $user->id))
                ->latest()
                ->first();
            return;
        }

        abort(404, 'بطاقة الاعتماد المطلوب الاستعلام عنها غير موجودة.');
    }

    public function render()
    {
        return view('livewire.public.accreditation-badge');
    }
}
