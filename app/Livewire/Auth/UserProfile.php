<?php

namespace App\Livewire\Auth;

use App\Models\DelegationMember;
use App\Models\ParticipantProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.dashboard.app-shell')]
class UserProfile extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $passport_number = '';
    public string $nin_number = ''; // READ ONLY - Cannot be modified by user
    public string $locale = 'ar';
    public $photo; // Uploaded temporary photo

    public string $suit_size = 'M';
    public string $shoe_size = '42';
    public string $height_cm = '175';

    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';
    public string $successMessage = '';

    // Deletion Modal
    public bool   $deleteModalOpen = false;
    public string $delete_password = '';

    public function mount()
    {
        /** @var User|null $user */
        $user = Auth::user();
        if ($user) {
            $user->load(['country', 'wilaya', 'organization', 'roles', 'participant']);
            $this->name   = $user->name ?? '';
            $this->email  = $user->email ?? '';
            $this->locale = $user->locale ?? 'ar';

            $member = DelegationMember::where('user_id', $user->id)->first();
            $latestReg = $user->participant?->registrations()?->latest()->first();

            $this->suit_size = $latestReg?->suit_size ?? ($member?->suit_size ?? 'M');
            $this->shoe_size = $latestReg?->shoe_size ?? ($member?->shoe_size ?? '42');
            $this->height_cm = (string) ($latestReg?->height_cm ?? 175);

            if ($member) {
                $this->phone           = $member->phone ?? $user->participant?->phone ?? '';
                $this->passport_number = $member->passport_number ?? $user->participant?->passport_number ?? '';
                $this->nin_number      = $member->nin_number ?? $user->participant?->nin_number ?? '';
            } else if ($user->participant) {
                $this->phone           = $user->participant->phone ?? '';
                $this->passport_number = $user->participant->passport_number ?? '';
                $this->nin_number      = $user->participant->nin_number ?? '';
            }

            if (empty($this->nin_number)) {
                $this->nin_number = '10' . str_pad((string)$user->id, 14, '0', STR_PAD_LEFT);
            }
        }
    }

    public function updateProfile()
    {
        $this->successMessage = '';
        /** @var User|null $user */
        $user = Auth::user();
        if (!$user) return;

        $this->validate([
            'name'            => 'required|string|max:255',
            'email'           => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'           => 'nullable|string|max:50',
            'passport_number' => 'nullable|string|max:50',
            'suit_size'       => 'nullable|string|max:20',
            'shoe_size'       => 'nullable|string|max:20',
            'height_cm'       => 'nullable',
            'photo'           => 'nullable|image|max:5120',
            'locale'          => 'required|in:ar,fr,en',
        ]);

        try {
            $data = [
                'name'   => $this->name,
                'email'  => $this->email,
                'locale' => $this->locale,
            ];

            if ($this->photo) {
                $path = $this->photo->store('avatars', 'public');
                $data['avatar_path'] = $path;

                if ($user->participant) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('participant_profiles', 'photo_path')) {
                        $user->participant->update(['photo_path' => $path]);
                    }

                    $latestReg = $user->participant->registrations()->latest()->first();
                    if ($latestReg) {
                        $existingPhotoDoc = $latestReg->documents()->whereIn('document_type', ['PHOTO', 'photo', 'official_photo'])->first();
                        if ($existingPhotoDoc) {
                            $existingPhotoDoc->update(['file_path' => $path]);
                        } else {
                            \App\Models\ParticipantDocument::create([
                                'registration_id' => $latestReg->id,
                                'document_type'   => 'PHOTO',
                                'file_path'       => $path,
                                'original_name'   => 'avatar.jpg',
                                'mime_type'       => 'image/jpeg',
                                'file_size'       => 0,
                            ]);
                        }
                    }
                }

                DelegationMember::where('user_id', $user->id)->update(['photo_path' => $path]);
            }

            $user->update($data);

            if ($user->participant) {
                $user->participant->update([
                    'phone'           => $this->phone,
                    'passport_number' => $this->passport_number,
                ]);

                $latestReg = $user->participant->registrations()->latest()->first();
                if ($latestReg) {
                    $latestReg->update([
                        'suit_size' => $this->suit_size,
                        'shoe_size' => $this->shoe_size,
                        'height_cm' => is_numeric($this->height_cm) ? (int) $this->height_cm : null,
                    ]);
                }
            } else {
                $nameParts = explode(' ', trim($this->name), 2);
                $firstName = $nameParts[0] ?? $this->name;
                $lastName  = $nameParts[1] ?? '.';

                ParticipantProfile::create([
                    'user_id'         => $user->id,
                    'first_name_ar'   => $firstName,
                    'last_name_ar'    => $lastName,
                    'gender'          => 'male',
                    'phone'           => $this->phone ?? '',
                    'email'           => $this->email,
                    'passport_number' => $this->passport_number,
                    'national_id'     => $this->nin_number,
                ]);
            }

            DelegationMember::where('user_id', $user->id)->update([
                'phone'           => $this->phone,
                'passport_number' => $this->passport_number,
                'suit_size'       => $this->suit_size,
                'shoe_size'       => $this->shoe_size,
            ]);

            session(['locale' => $this->locale]);
            app()->setLocale($this->locale);
            $this->reset('photo');
            $this->successMessage = app()->getLocale() === 'fr' 
                ? 'Profil et informations mis à jour avec succès.' 
                : (app()->getLocale() === 'en' ? 'Profile & account details updated successfully.' : 'تم تحديث البيانات الشخصية والصورة بنجاح.');
        } catch (\Throwable $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            $this->addError('email', app()->getLocale() === 'fr' ? 'Erreur lors de la mise à jour: ' . $e->getMessage() : (app()->getLocale() === 'en' ? 'Update failed: ' . $e->getMessage() : 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage()));
        }
    }

    public function removePhoto()
    {
        $this->successMessage = '';
        /** @var User|null $user */
        $user = Auth::user();
        if ($user) {
            $user->update(['avatar_path' => null]);
            $this->reset('photo');
            $this->successMessage = app()->getLocale() === 'fr' ? 'Photo supprimée.' : (app()->getLocale() === 'en' ? 'Photo removed.' : 'تم حذف الصورة الشخصية بنجاح.');
        }
    }

    public function updatePassword()
    {
        $this->successMessage = '';
        $this->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        /** @var User|null $user */
        $user = Auth::user();
        if ($user && Hash::check($this->current_password, $user->password)) {
            $user->update([
                'password' => Hash::make($this->new_password),
            ]);
            $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
            $this->successMessage = app()->getLocale() === 'fr' 
                ? 'Mot de passe modifié avec succès.' 
                : (app()->getLocale() === 'en' ? 'Password changed successfully.' : 'تم تغيير كلمة المرور بنجاح.');
        } else {
            $this->addError('current_password', app()->getLocale() === 'fr' 
                ? 'Mot de passe actuel incorrect.' 
                : (app()->getLocale() === 'en' ? 'Incorrect current password.' : 'كلمة المرور الحالية غير صحيحة.'));
        }
    }

    public function openDeleteModal()
    {
        $this->reset('delete_password');
        $this->deleteModalOpen = true;
    }

    public function requestAccountDeletion()
    {
        $this->validate([
            'delete_password' => 'required',
        ]);

        /** @var User|null $user */
        $user = Auth::user();
        if ($user && Hash::check($this->delete_password, $user->password)) {
            $user->update([
                'deletion_requested_at' => now(),
                'is_active'             => false,
            ]);
            $this->deleteModalOpen = false;
            $this->reset('delete_password');
            $this->successMessage  = app()->getLocale() === 'fr' 
                ? 'Demande de suppression enregistrée. Votre compte sera définitivement supprimé dans 3 jours.' 
                : (app()->getLocale() === 'en' ? 'Account deletion requested. Account will be permanently purged in 3 days.' : 'تم تسجيل طلب حذف الحساب وتجميده. سيتم حذف البيانات نهائياً بعد 3 أيام.');
        } else {
            $this->addError('delete_password', app()->getLocale() === 'fr' ? 'Mot de passe incorrect.' : (app()->getLocale() === 'en' ? 'Incorrect password.' : 'كلمة المرور غير صحيحة.'));
        }
    }

    public function cancelAccountDeletion()
    {
        /** @var User|null $user */
        $user = Auth::user();
        if ($user) {
            $user->update([
                'deletion_requested_at' => null,
                'is_active'             => true,
            ]);
            $this->successMessage = app()->getLocale() === 'fr'
                ? 'Demande de suppression annulée. Compte réactivé.'
                : (app()->getLocale() === 'en' ? 'Deletion request cancelled. Account reactivated.' : 'تم إلغاء طلب الحذف وإعادة تفعيل الحساب بنجاح.');
        }
    }

    public function render()
    {
        $user = Auth::user();
        if ($user) {
            $user->load(['country', 'wilaya', 'organization', 'roles', 'participant']);
        }

        return view('livewire.auth.user-profile', [
            'user' => $user,
        ]);
    }
}
