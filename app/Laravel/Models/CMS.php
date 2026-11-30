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

    public static function home(?int $userId = null): ?CMSHome
    {
        // Global CMS: returns the active CMS configuration regardless of individual user
        return (new CMSHome)->newQuery()->first();
    }

    public static function about(?int $userId = null): ?CMSAbout
    {
        // Global CMS: returns the active CMS configuration regardless of individual user
        return (new CMSAbout)->newQuery()->first();
    }

    public static function contact(?int $userId = null): ?CMSContact
    {
        // Global CMS: returns the active CMS configuration regardless of individual user
        return (new CMSContact)->newQuery()->first();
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
