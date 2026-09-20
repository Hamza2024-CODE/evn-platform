<?php

namespace App\Livewire\Admin;

use App\Models\GlobalSetting;
use App\Models\NewsArticle;
use App\Models\Media;
use App\Models\Video;
use App\Models\Partner;
use App\Models\LegalContent;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.dashboard.app-shell')]
class PlatformCmsControlCenter extends Component
{
    use WithPagination, WithFileUploads;

    public string $activeTab = 'homepage'; // 'homepage', 'livetv', 'news', 'photos', 'videos', 'appearance', 'legal', 'partners'
    public string $search    = '';

    // In-App Media Lightbox & Video Player Modals
    public bool   $mediaModalOpen = false;
    public string $mediaModalUrl  = '';
    public string $mediaModalTitle= '';
    public string $mediaModalType = 'image'; // 'image', 'video_embed', 'video_file'

    // ─── HOMEPAGE SETTINGS ───
    public string $hero_title_ar    = '';
    public string $hero_title_fr    = '';
    public string $hero_subtitle_ar = '';
    public string $hero_subtitle_fr = '';
    public string $stat_delegates   = '54';
    public string $stat_countries   = '55';
    public string $stat_skills      = '30';
    public string $stat_days        = '4';

    // ─── LIVE TV SETTINGS ───
    public string $livetv_stream_url = '';
    public string $livetv_title_ar   = '';
    public string $livetv_title_fr   = '';
    public bool   $livetv_is_live    = false;
    public string $livetv_notice     = '';

    // ─── NEWS MODAL ───
    public bool   $newsModalOpen  = false;
    public bool   $newsEditing    = false;
    public ?int   $newsEditingId  = null;
    public string $news_title_ar  = '';
    public string $news_title_fr  = '';
    public string $news_content_ar= '';
    public string $news_content_fr= '';
    public string $news_category  = 'news';
    public string $news_image_url = '';

    // ─── PHOTO GALLERY MODAL ───
    public bool   $photoModalOpen = false;
    public string $photo_title_ar = '';
    public string $photo_title_fr = '';
    public string $photo_category = 'forum';
    public string $photo_image_url= '';

    // ─── VIDEO GALLERY MODAL ───
    public bool   $videoModalOpen = false;
    public string $video_title_ar = '';
    public string $video_title_fr = '';
    public string $video_url      = '';
    public string $video_category = 'highlights';

    // ─── APPEARANCE SETTINGS ───
    public string $site_name_ar     = 'منتدى ومسابقة المهارات إفريقيا';
    public string $site_name_fr     = 'Forum & Concours Africa Skills';
    public string $primary_color    = '#052D48';
    public string $accent_color     = '#24BDC3';
    public bool   $show_partners    = true;
    public bool   $show_live_banner = true;

    // ─── LEGAL SETTINGS ───
    public string $legal_terms_ar   = '';
    public string $legal_privacy_ar = '';
    public string $legal_cookie_ar  = '';

    // ─── PARTNERS MODAL ───
    public bool   $partnerModalOpen = false;
    public bool   $partnerEditing   = false;
    public ?int   $partnerEditingId = null;
    public string $partner_name_ar  = '';
    public string $partner_name_fr  = '';
    public string $partner_website  = '';
    public string $partner_logo_url = '';
    public string $partner_tier     = 'OFFICIAL'; // OFFICIAL, GOLD, SILVER

    // Single Delete Modal
    public bool   $deleteModalOpen = false;
    public string $deleteTargetType= '';
    public ?int   $deleteTargetId  = null;

    protected $queryString = ['activeTab', 'search'];

    public function mount(): void
    {
        // Detect tab from request query or route
        $requestedTab = request()->query('tab') ?? request()->route()->getName();
        if ($requestedTab) {
            if (str_contains($requestedTab, 'homepage'))  $this->activeTab = 'homepage';
            elseif (str_contains($requestedTab, 'live-tv') || str_contains($requestedTab, 'livetv')) $this->activeTab = 'livetv';
            elseif (str_contains($requestedTab, 'news'))     $this->activeTab = 'news';
            elseif (str_contains($requestedTab, 'gallery'))  $this->activeTab = 'photos';
            elseif (str_contains($requestedTab, 'videos'))   $this->activeTab = 'videos';
            elseif (str_contains($requestedTab, 'appearance')) $this->activeTab = 'appearance';
            elseif (str_contains($requestedTab, 'legal'))    $this->activeTab = 'legal';
            elseif (str_contains($requestedTab, 'partners')) $this->activeTab = 'partners';
        }

        $this->loadSettings();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    private function loadSettings(): void
    {
        // Homepage
        $this->hero_title_ar    = GlobalSetting::getByKey('hero_title_ar', 'منتدى سياسات المهارات ومسابقة المهارات إفريقيا');
        $this->hero_title_fr    = GlobalSetting::getByKey('hero_title_fr', 'Africa Skills Policy Forum & Competition');
        $this->hero_subtitle_ar = GlobalSetting::getByKey('hero_subtitle_ar', 'المنصة الإفريقية الرسمية للتميز المهني وتطوير السياسات والمهارات المستقبلية.');
        $this->hero_subtitle_fr = GlobalSetting::getByKey('hero_subtitle_fr', 'La plateforme africaine officielle pour l\'excellence professionnelle.');
        $this->stat_delegates   = GlobalSetting::getByKey('stat_delegates', '500');
        $this->stat_countries   = GlobalSetting::getByKey('stat_countries', '54');
        $this->stat_skills      = GlobalSetting::getByKey('stat_skills', '30');

        // Live TV
        $this->livetv_stream_url = GlobalSetting::getByKey('livetv_stream_url', 'https://www.youtube.com/embed/live_stream?channel=worldskills');
        $this->livetv_title_ar   = GlobalSetting::getByKey('livetv_title_ar', 'البث المباشر لفعاليات المنتدى والمسابقة الإفريقية');
        $this->livetv_title_fr   = GlobalSetting::getByKey('livetv_title_fr', 'Diffusion en direct du Forum Africa Skills');
        $this->livetv_is_live    = GlobalSetting::getByKey('livetv_is_live', '1') === '1';

        // Appearance
        $this->primary_color    = GlobalSetting::getByKey('primary_color', '#052D48');
        $this->accent_color     = GlobalSetting::getByKey('accent_color', '#24BDC3');
        $this->show_partners    = GlobalSetting::getByKey('show_partners', '1') === '1';
        $this->show_live_banner = GlobalSetting::getByKey('show_live_banner', '1') === '1';

        // Legal
        $this->legal_terms_ar   = GlobalSetting::getByKey('legal_terms_ar', 'الشروط والأحكام الرسمية للاستخدام والاعتماد في منصة المنتدى الإفريقي للمهارات.');
        $this->legal_privacy_ar = GlobalSetting::getByKey('legal_privacy_ar', 'سياسة الخصوصية وحماية البيانات الشخصية وفق التشريعات الوطنية والدولية.');
    }

    public function saveHomepageSettings(): void
    {
        GlobalSetting::setByKey('hero_title_ar', $this->hero_title_ar);
        GlobalSetting::setByKey('hero_title_fr', $this->hero_title_fr);
        GlobalSetting::setByKey('hero_subtitle_ar', $this->hero_subtitle_ar);
        GlobalSetting::setByKey('hero_subtitle_fr', $this->hero_subtitle_fr);
        GlobalSetting::setByKey('stat_delegates', $this->stat_delegates);
        GlobalSetting::setByKey('stat_countries', $this->stat_countries);
        GlobalSetting::setByKey('stat_skills', $this->stat_skills);

        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حفظ وتحديث إعدادات الصفحة الرئيسية بنجاح']);
    }

    public function saveLiveTvSettings(): void
    {
        GlobalSetting::setByKey('livetv_stream_url', $this->livetv_stream_url);
        GlobalSetting::setByKey('livetv_title_ar', $this->livetv_title_ar);
        GlobalSetting::setByKey('livetv_title_fr', $this->livetv_title_fr);
        GlobalSetting::setByKey('livetv_is_live', $this->livetv_is_live ? '1' : '0');

        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم تحديث رابط وحالة البث المباشر بنجاح']);
    }

    public function saveAppearanceSettings(): void
    {
        GlobalSetting::setByKey('primary_color', $this->primary_color);
        GlobalSetting::setByKey('accent_color', $this->accent_color);
        GlobalSetting::setByKey('show_partners', $this->show_partners ? '1' : '0');
        GlobalSetting::setByKey('show_live_banner', $this->show_live_banner ? '1' : '0');

        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم تحديث المظهر والهوية البصرية بنجاح']);
    }

    public function saveLegalSettings(): void
    {
        GlobalSetting::setByKey('legal_terms_ar', $this->legal_terms_ar);
        GlobalSetting::setByKey('legal_privacy_ar', $this->legal_privacy_ar);

        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حفظ وتحديث الصفحات والسياسات القانونية']);
    }

    /* ─── Media Lightbox & Player ─── */
    public function openMediaModal(string $url, string $title, string $type = 'image'): void
    {
        $this->mediaModalUrl   = $url;
        $this->mediaModalTitle = $title;
        $this->mediaModalType  = $type;
        $this->mediaModalOpen  = true;
    }

    public function closeMediaModal(): void
    {
        $this->mediaModalOpen = false;
        $this->mediaModalUrl  = '';
    }

    /* ─── News Actions ─── */
    public function openCreateNews(): void
    {
        $this->reset(['news_title_ar', 'news_title_fr', 'news_content_ar', 'news_content_fr', 'news_image_url']);
        $this->newsEditing   = false;
        $this->newsModalOpen = true;
    }

    public function saveNews(): void
    {
        $this->validate(['news_title_ar' => 'required']);

        $data = [
            'title_ar'   => $this->news_title_ar,
            'title_fr'   => $this->news_title_fr ?: $this->news_title_ar,
            'content_ar' => $this->news_content_ar,
            'content_fr' => $this->news_content_fr ?: $this->news_content_ar,
            'category'   => $this->news_category,
            'image_url'  => $this->news_image_url ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80',
            'is_published'=> true,
        ];

        if ($this->newsEditing) {
            NewsArticle::findOrFail($this->newsEditingId)->update($data);
        } else {
            NewsArticle::create($data);
        }

        $this->newsModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حفظ الخبر الصحفي بنجاح']);
    }

    /* ─── Photo Actions ─── */
    public function openCreatePhoto(): void
    {
        $this->reset(['photo_title_ar', 'photo_title_fr', 'photo_image_url']);
        $this->photoModalOpen = true;
    }

    public function savePhoto(): void
    {
        $this->validate(['photo_title_ar' => 'required', 'photo_image_url' => 'required']);

        Media::create([
            'title'             => $this->photo_title_ar,
            'description'       => $this->photo_title_fr ?: $this->photo_title_ar,
            'storage_path'      => $this->photo_image_url,
            'filename'          => basename($this->photo_image_url),
            'original_filename' => basename($this->photo_image_url),
            'mime_type'         => 'image/jpeg',
            'status'            => 'APPROVED',
        ]);

        $this->photoModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم إضافة الصورة إلى المعرض بنجاح']);
    }

    /* ─── Video Actions ─── */
    public function openCreateVideo(): void
    {
        $this->reset(['video_title_ar', 'video_title_fr', 'video_url']);
        $this->videoModalOpen = true;
    }

    public function saveVideo(): void
    {
        $this->validate(['video_title_ar' => 'required', 'video_url' => 'required']);

        Video::create([
            'title_ar'  => $this->video_title_ar,
            'title_fr'  => $this->video_title_fr ?: $this->video_title_ar,
            'video_url' => $this->video_url,
            'category'  => $this->video_category,
        ]);

        $this->videoModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم إضافة الفيديو بنجاح']);
    }

    /* ─── Partner Actions ─── */
    public function openCreatePartner(): void
    {
        $this->reset(['partner_name_ar', 'partner_name_fr', 'partner_website', 'partner_logo_url']);
        $this->partnerEditing   = false;
        $this->partnerModalOpen = true;
    }

    public function savePartner(): void
    {
        $this->validate(['partner_name_ar' => 'required']);

        $data = [
            'name_ar'     => $this->partner_name_ar,
            'name_fr'     => $this->partner_name_fr ?: $this->partner_name_ar,
            'name_en'     => $this->partner_name_fr ?: $this->partner_name_ar,
            'website_url' => $this->partner_website,
            'logo_path'   => $this->partner_logo_url ?: 'https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?w=300&q=80',
            'level'       => $this->partner_tier,
            'partner_type'=> 'OFFICIAL',
            'status'      => 'ACTIVE',
        ];

        if ($this->partnerEditing) {
            Partner::findOrFail($this->partnerEditingId)->update($data);
        } else {
            Partner::create($data);
        }

        $this->partnerModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حفظ الشريك بنجاح']);
    }

    /* ─── Single Delete Action ─── */
    public function confirmDelete(string $type, int $id): void
    {
        $this->deleteTargetType = $type;
        $this->deleteTargetId   = $id;
        $this->deleteModalOpen  = true;
    }

    public function deleteItem(): void
    {
        if ($this->deleteTargetType === 'news') {
            NewsArticle::find($this->deleteTargetId)?->delete();
        } elseif ($this->deleteTargetType === 'photo') {
            Media::find($this->deleteTargetId)?->delete();
        } elseif ($this->deleteTargetType === 'video') {
            Video::find($this->deleteTargetId)?->delete();
        } elseif ($this->deleteTargetType === 'partner') {
            Partner::find($this->deleteTargetId)?->delete();
        }

        $this->deleteModalOpen = false;
        $this->dispatch('notify', ['type' => 'success', 'msg' => 'تم حذف العنصر بنجاح']);
    }

    public function render()
    {
        return view('livewire.admin.platform-cms-control-center', [
            'newsArticles' => NewsArticle::latest()->paginate(8),
            'photos'       => Media::latest()->paginate(12),
            'videos'       => Video::latest()->paginate(9),
            'partners'     => Partner::latest()->get(),
        ]);
    }
}
