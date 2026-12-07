<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CMS extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'badge_text',
        'primary_button_label',
        'secondary_button_label',
        'featured_label',
        'featured_title',
        'featured_link_label',
        'section_label',
        'mission_title',
        'mission_content',
        'vision_title',
        'vision_content',
        'contact_button_label',
        'email',
        'phone',
        'office',
        'support_badge',
        'support_title',
        'support_content',
    ];

    public static function model(string $page): CMS
    {
        return match (strtolower($page)) {
            'home' => new CMSHome,
            'about' => new CMSAbout,
            'contact' => new CMSContact,
            default => abort(404, 'CMS page not found.'),
        };
    }

    public static function home(): ?CMSHome
    {
        return (new CMSHome)->newQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }

    public static function about(): ?CMSAbout
    {
        return (new CMSAbout)->newQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }

    public static function contact(): ?CMSContact
    {
        return (new CMSContact)->newQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();
    }
}

class CMSHome extends CMS
{
    protected $table = 'cms_home';
}

class CMSAbout extends CMS
{
    protected $table = 'cms_about';
}

class CMSContact extends CMS
{
    protected $table = 'cms_contact';
}
