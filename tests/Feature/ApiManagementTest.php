<?php

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Models\User;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

uses(RefreshDatabase::class);
beforeEach(function () {
    config(['jwt.secret' => str_repeat('a', 64)]);
});

it('lets an authenticated administrator manage users and restore deleted users', function () {
    $admin = Admin::create([
        'name' => 'API ADMIN',
        'email' => 'api-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    $created = $this->withToken($token)->postJson('/api/admin/users/create', [
        'name' => 'API USER',
        'email' => 'api-user@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertCreated()
        ->assertJsonPath('status_code', 'USER_CREATED')
        ->json('data.id');

    $this->withToken($token)->postJson('/api/admin/users')
        ->assertOk()
        ->assertJsonFragment(['id' => $created]);
    $this->withToken($token)->postJson("/api/admin/users/info/{$created}")
        ->assertOk()
        ->assertJsonPath('data.email', 'api-user@example.test');
    $this->withToken($token)->postJson("/api/admin/users/edit/{$created}", ['name' => 'UPDATED USER'])
        ->assertOk()
        ->assertJsonPath('data.name', 'UPDATED USER');

    $this->withToken($token)->postJson("/api/admin/users/delete/{$created}")
        ->assertOk()
        ->assertJsonPath('status_code', 'USER_DELETED');

    $this->withToken($token)->postJson('/api/admin/users/deleted')
        ->assertOk()
        ->assertJsonPath('data.0.id', $created);

    $this->withToken($token)->postJson("/api/admin/users/restore/{$created}")
        ->assertOk()
        ->assertJsonPath('status_code', 'USER_RESTORED');
});

it('provides administrator account CRUD and deleted-account restoration', function () {
    $admin = Admin::create([
        'name' => 'API ADMIN',
        'email' => 'admin-crud@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    $created = $this->withToken($token)->postJson('/api/admin/admins/create', [
        'name' => 'SECOND ADMIN',
        'email' => 'second-admin@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertCreated()
        ->assertJsonPath('status_code', 'ADMIN_CREATED')
        ->json('data.id');

    $this->withToken($token)->postJson('/api/admin/admins')
        ->assertOk()
        ->assertJsonFragment(['id' => $created]);
    $this->withToken($token)->postJson("/api/admin/admins/info/{$created}")
        ->assertOk()
        ->assertJsonPath('data.email', 'second-admin@example.test');
    $this->withToken($token)->postJson("/api/admin/admins/edit/{$created}", ['name' => 'UPDATED ADMIN'])
        ->assertOk()
        ->assertJsonPath('data.name', 'UPDATED ADMIN');

    $this->withToken($token)->postJson("/api/admin/admins/delete/{$created}")
        ->assertOk()
        ->assertJsonPath('status_code', 'ADMIN_DELETED');
    $this->withToken($token)->postJson('/api/admin/admins/deleted')
        ->assertOk()
        ->assertJsonPath('data.0.id', $created);
    $this->withToken($token)->postJson("/api/admin/admins/restore/{$created}")
        ->assertOk()
        ->assertJsonPath('status_code', 'ADMIN_RESTORED');

    $this->withToken($token)->postJson('/api/admin/auth/check-login')
        ->assertOk()
        ->assertJsonPath('data.id', $admin->id);

    $this->withToken($token)->postJson("/api/admin/admins/delete/{$admin->id}")
        ->assertUnprocessable()
        ->assertJsonPath('status_code', 'ADMIN_DELETE_FORBIDDEN');
});

it('supports login, check-login, refresh, and logout for both auth guards', function () {
    $adminPassword = 'Password123!';
    Admin::create([
        'name' => 'API ADMIN',
        'email' => 'auth-admin@example.test',
        'password' => Hash::make($adminPassword),
    ]);
    $adminLogin = $this->postJson('/api/admin/auth/login', [
        'email' => 'auth-admin@example.test',
        'password' => $adminPassword,
    ])->assertOk()->json('token');

    Auth::forgetGuards();
    $this->withToken($adminLogin)->postJson('/api/admin/auth/check-login')->assertOk();

    Auth::forgetGuards();
    $adminRefreshed = $this->withToken($adminLogin)->postJson('/api/admin/auth/refresh-token')
        ->assertOk()
        ->json('token');

    Auth::forgetGuards();
    $this->withToken($adminRefreshed)->postJson('/api/admin/auth/logout')->assertOk();

    $userPassword = 'Password123!';
    User::create([
        'name' => 'API USER',
        'email' => 'auth-user@example.test',
        'password' => Hash::make($userPassword),
    ]);
    $userLogin = $this->postJson('/api/user/auth/login', [
        'email' => 'auth-user@example.test',
        'password' => $userPassword,
    ])->assertOk()->json('token');

    Auth::forgetGuards();
    $this->withToken($userLogin)->postJson('/api/user/auth/check-login')->assertOk();

    Auth::forgetGuards();
    $userRefreshed = $this->withToken($userLogin)->postJson('/api/user/auth/refresh-token')
        ->assertOk()
        ->json('token');

    Auth::forgetGuards();
    $this->withToken($userRefreshed)->postJson('/api/user/auth/logout')->assertOk();
});

it('provides CRUD, deleted lists, and restore for each CMS page', function () {
    $admin = Admin::create([
        'name' => 'API ADMIN',
        'email' => 'cms-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    foreach (['home', 'about', 'contact'] as $page) {
        $path = "/api/admin/cms/{$page}";
        $created = $this->withToken($token)->postJson("{$path}/create", [
            'title' => "{$page} title",
            'content' => "{$page} content",
        ])->assertCreated()
            ->assertJsonPath('status_code', 'CMS_'.strtoupper($page).'_CREATED')
            ->json('data.id');

        $this->withToken($token)->postJson($path)
            ->assertOk()
            ->assertJsonPath('data.0.id', $created);

        $this->withToken($token)->postJson("{$path}/info/{$created}")
            ->assertOk()
            ->assertJsonPath('data.title', "{$page} title");

        $this->withToken($token)->postJson("{$path}/edit/{$created}", ['title' => "{$page} updated"])
            ->assertOk()
            ->assertJsonPath('data.title', "{$page} updated");

        $this->withToken($token)->postJson("{$path}/delete/{$created}")
            ->assertOk()
            ->assertJsonPath('status_code', 'CMS_'.strtoupper($page).'_DELETED');

        $this->withToken($token)->postJson("{$path}/deleted")
            ->assertOk()
            ->assertJsonPath('data.0.id', $created);

        $this->withToken($token)->postJson("{$path}/restore/{$created}")
            ->assertOk()
            ->assertJsonPath('status_code', 'CMS_'.strtoupper($page).'_RESTORED');
    }
});

it('creates separate API CMS rows and lets backoffice update the latest row', function () {
    $admin = Admin::create([
        'name' => 'CMS ADMIN',
        'email' => 'cms-latest-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    $tables = [
        'home' => 'cms_home',
        'about' => 'cms_about',
        'contact' => 'cms_contact',
    ];

    foreach ($tables as $page => $table) {
        $path = "/api/admin/cms/{$page}";
        $firstId = $this->withToken($token)->postJson("{$path}/create", [
            'title' => "{$page} first API row",
            'content' => 'First API content.',
        ])->assertCreated()->json('data.id');

        $latestId = $this->withToken($token)->postJson("{$path}/create", [
            'title' => "{$page} latest API row",
            'content' => 'Latest API content.',
        ])->assertCreated()->json('data.id');

        expect($latestId)->not->toBe($firstId);

        $this->getJson("/api/cms/{$page}")
            ->assertOk()
            ->assertJsonPath('data.id', $latestId);
        $this->get(route("web.{$page}"))
            ->assertOk()
            ->assertSee("{$page} latest API row");

        $this->actingAs($admin, 'admin')
            ->post(route("backoffice.cms.update_{$page}"), [
                'title' => "{$page} updated on web",
                'content' => 'Updated from the backoffice.',
            ])
            ->assertRedirect(route("backoffice.cms.{$page}"));

        $this->assertDatabaseHas($table, [
            'id' => $latestId,
            'title' => "{$page} updated on web",
        ]);
        $this->assertDatabaseHas($table, [
            'id' => $firstId,
            'title' => "{$page} first API row",
        ]);
    }
});

it('supports admin article status, contact-message, and password endpoints', function () {
    $admin = Admin::create([
        'name' => 'API ADMIN',
        'email' => 'admin-features@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    $user = User::create([
        'name' => 'ARTICLE AUTHOR',
        'email' => 'article-author@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $article = new Article;
    $article->user_id = $user->id;
    $article->name = 'Admin managed article';
    $article->description = 'Article status test.';
    $article->status = 'active';
    $article->save();

    $this->withToken($token)->postJson("/api/admin/articles/{$article->id}/toggle-status")
        ->assertOk()
        ->assertJsonPath('status_code', 'ARTICLE_STATUS_UPDATED');
    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'status' => 'inactive',
    ]);

    $message = ContactMessage::create([
        'name' => 'API Visitor',
        'email' => 'visitor@example.test',
        'subject' => 'Admin API test',
        'content' => 'Check the contact-message listing.',
    ]);
    Auth::forgetGuards();
    $this->withToken($token)->getJson('/api/admin/contact-messages')
        ->assertOk()
        ->assertJsonFragment(['id' => $message->id, 'email' => 'visitor@example.test']);

    Auth::forgetGuards();
    $this->withToken($token)->postJson('/api/admin/profile/password', [
        'current_password' => 'Password123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertOk()
        ->assertJsonPath('status_code', 'PASSWORD_UPDATED');

    expect(Hash::check('NewPassword123!', $admin->fresh()->password))->toBeTrue();
});

it('renders Bootstrap pagination for the backoffice article status list', function () {
    $admin = Admin::create([
        'name' => 'STATUS ADMIN',
        'email' => 'status-pagination-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $author = User::create([
        'name' => 'STATUS AUTHOR',
        'email' => 'status-pagination-author@example.test',
        'password' => Hash::make('Password123!'),
    ]);

    for ($i = 1; $i <= 11; $i++) {
        $article = new Article;
        $article->user_id = $author->id;
        $article->name = "Status pagination article {$i}";
        $article->description = 'Article for backoffice pagination test.';
        $article->status = 'active';
        $article->save();
    }

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.article_status_management.index'))
        ->assertOk()
        ->assertSee('<ul class="pagination">', false)
        ->assertSee('class="d-xl-none p-3"', false)
        ->assertSee('Mark featured')
        ->assertSee('page=2', false);
});

it('renders responsive cards for backoffice lists and the portal page directory', function () {
    $admin = Admin::create([
        'name' => 'RESPONSIVE ADMIN',
        'email' => 'responsive-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $user = User::create([
        'name' => 'RESPONSIVE USER',
        'email' => 'responsive-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    ContactMessage::create([
        'name' => 'Responsive Sender',
        'email' => 'sender@example.test',
        'subject' => 'Responsive subject',
        'content' => 'Responsive message content.',
    ]);

    $this->actingAs($admin, 'admin');

    $this->get(route('backoffice.admin_account_management.index'))
        ->assertOk()
        ->assertSee('d-xl-none', false)
        ->assertSee('RESPONSIVE ADMIN');

    $this->get(route('backoffice.user_account_management.index'))
        ->assertOk()
        ->assertSee('d-xl-none', false)
        ->assertSee('RESPONSIVE USER');

    $this->get(route('backoffice.contact_messages.index'))
        ->assertOk()
        ->assertSee('class="d-xl-none p-3"', false)
        ->assertSee('Responsive message content.')
        ->assertSee('Delete message');

    $this->actingAs($user, 'user');

    $this->get(route('portal.dashboard'))
        ->assertOk()
        ->assertSee('class="d-xl-none p-3"', false)
        ->assertSee('Editable sections:')
        ->assertSee('Articles');
});

it('lists and restores soft-deleted administrator and user accounts in the backoffice', function () {
    $admin = Admin::create([
        'name' => 'RESTORE ADMIN',
        'email' => 'restore-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $deletedAdmin = Admin::create([
        'name' => 'DELETED ADMIN',
        'email' => 'deleted-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $deletedAdmin->delete();

    $deletedUser = User::create([
        'name' => 'DELETED USER',
        'email' => 'deleted-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $deletedUser->delete();

    $this->actingAs($admin, 'admin');

    $this->get(route('backoffice.admin_account_management.index'))
        ->assertOk()
        ->assertSee('Deleted Administrator Accounts')
        ->assertSee('DELETED ADMIN')
        ->assertSee(route('backoffice.admin_account_management.restore', $deletedAdmin->id));

    $this->post(route('backoffice.admin_account_management.restore', $deletedAdmin->id))
        ->assertRedirect(route('backoffice.admin_account_management.index'));

    $this->assertDatabaseHas('admin', [
        'id' => $deletedAdmin->id,
        'deleted_at' => null,
    ]);

    $this->get(route('backoffice.user_account_management.index'))
        ->assertOk()
        ->assertSee('Deleted User Accounts')
        ->assertSee('DELETED USER')
        ->assertSee(route('backoffice.user_account_management.restore', $deletedUser->id));

    $this->post(route('backoffice.user_account_management.restore', $deletedUser->id))
        ->assertRedirect(route('backoffice.user_account_management.index'));

    $this->assertDatabaseHas('user', [
        'id' => $deletedUser->id,
        'deleted_at' => null,
    ]);
});

it('returns the standard API validation response for invalid request data', function () {
    $this->postJson('/api/admin/auth/login', [
        'email' => 'not-an-email',
        'password' => 'Password123!',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('email');

    $admin = Admin::create([
        'name' => 'API ADMIN',
        'email' => 'validation-admin@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('admin_api')->login($admin);
    Auth::forgetGuards();

    $this->withToken($token)->postJson('/api/admin/admins/create', [
        'name' => 'NEW ADMIN',
        'email' => 'new-admin@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'wrong-confirmation',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('password');

    $this->withToken($token)->postJson("/api/admin/admins/edit/{$admin->id}")
        ->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('data');

    $this->withToken($token)->postJson('/api/admin/users/create', [
        'name' => 'NEW USER',
        'email' => 'not-an-email',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('email');

    $this->withToken($token)->postJson('/api/admin/cms/home/create', [
        'title' => 'A title',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('content');

    $this->withToken($token)->postJson('/api/admin/users?per_page=0')
        ->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('per_page');

    $this->getJson('/api/public/articles?filter=unknown')
        ->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('filter');

    $user = User::create([
        'name' => 'API USER',
        'email' => 'validation-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $userToken = Auth::guard('api')->login($user);
    Auth::forgetGuards();

    $this->withToken($userToken)->postJson('/api/user/articles/create', [
        'name' => 'x',
        'description' => '',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors(['name', 'description', 'image']);

    $this->postJson('/api/contact', [
        'name' => 'Visitor',
        'email' => 'not-an-email',
        'content' => 'A valid length message.',
    ])->assertUnprocessable()
        ->assertJsonPath('status_code', 'INVALID_DATA')
        ->assertJsonValidationErrors('email');
});

it('filters home page articles between latest and featured', function () {
    $user = User::create([
        'name' => 'HOME ARTICLE AUTHOR',
        'email' => 'home-articles@example.test',
        'password' => Hash::make('Password123!'),
    ]);

    $regularArticle = new Article;
    $regularArticle->user_id = $user->id;
    $regularArticle->name = 'Home regular article';
    $regularArticle->description = 'A regular home article.';
    $regularArticle->status = 'active';
    $regularArticle->is_featured = false;
    $regularArticle->created_at = now()->subDay();
    $regularArticle->save();

    $featuredResponse = $this->get(route('web.home', ['filter' => 'featured']))
        ->assertOk()
        ->assertSee('No featured articles yet')
        ->assertSee('data-home-article-empty', false);
    expect(preg_match('/data-featured="false"[^>]*hidden/', $featuredResponse->getContent()))->toBe(1);

    $featuredArticle = new Article;
    $featuredArticle->user_id = $user->id;
    $featuredArticle->name = 'Home featured article';
    $featuredArticle->description = 'A featured home article.';
    $featuredArticle->status = 'active';
    $featuredArticle->is_featured = true;
    $featuredArticle->created_at = now();
    $featuredArticle->save();

    $this->get(route('web.home'))
        ->assertOk()
        ->assertSeeInOrder(['Home featured article', 'Home regular article'])
        ->assertSee(route('web.home', ['filter' => 'featured']), false);

    $featuredResponse = $this->get(route('web.home', ['filter' => 'featured']))
        ->assertOk()
        ->assertSee('Home featured article')
        ->assertSee('Home regular article')
        ->assertSee('data-featured="false"', false)
        ->assertSee('data-featured="true"', false);
    expect(preg_match('/data-featured="false"[^>]*hidden/', $featuredResponse->getContent()))->toBe(1)
        ->and(preg_match('/data-featured="true"[^>]*hidden/', $featuredResponse->getContent()))->toBe(0);
});

it('paginates the main article list and preserves search and filter parameters', function () {
    $user = User::create([
        'name' => 'PAGINATION AUTHOR',
        'email' => 'pagination-author@example.test',
        'password' => Hash::make('Password123!'),
    ]);

    for ($i = 1; $i <= 13; $i++) {
        $article = new Article;
        $article->user_id = $user->id;
        $article->name = sprintf('Pagination article %02d', $i);
        $article->description = 'Pagination search keyword.';
        $article->status = 'active';
        $article->created_at = now()->subMinutes($i);
        $article->save();
    }

    $pageOne = $this->get(route('web.articles', [
        'filter' => 'recent',
        'search' => 'pagination',
    ]))->assertOk()
        ->assertSee('Pagination article 01')
        ->assertDontSee('Pagination article 13');

    $pageTwoUrl = e(route('web.articles', [
        'filter' => 'recent',
        'search' => 'pagination',
        'page' => 2,
    ]));
    $pageOne->assertSee($pageTwoUrl, false);

    $this->get(route('web.articles', [
        'filter' => 'recent',
        'search' => 'pagination',
        'page' => 2,
    ]))->assertOk()
        ->assertSee('Pagination article 13')
        ->assertDontSee('Pagination article 12');
});

it('allows users to list, delete, and restore only their own articles', function () {
    $user = User::create([
        'name' => 'API USER',
        'email' => 'article-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('api')->login($user);

    $article = new Article;
    $article->user_id = $user->id;
    $article->name = 'Owned article';
    $article->description = 'Article content';
    $article->directory = 'uploads/articles/images';
    $article->path = 'uploads/articles/images/original.png';
    $article->filename = 'original.png';
    $article->source = 'file';
    $article->is_featured = true;
    $article->save();

    $this->withToken($token)->postJson('/api/user/articles')
        ->assertOk()
        ->assertJsonPath('data.0.id', $article->id);
    $this->withToken($token)->postJson("/api/user/articles/edit/{$article->id}", [
        'name' => 'Updated owned article',
        'description' => 'Updated article content',
        'is_featured' => false,
    ])->assertOk()
        ->assertJsonPath('data.name', 'Updated owned article')
        ->assertJsonPath('data.is_featured', true);

    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'directory' => 'uploads/articles/images',
        'path' => 'uploads/articles/images/original.png',
        'filename' => 'original.png',
        'source' => 'file',
    ]);

    $otherUser = User::create([
        'name' => 'OTHER USER',
        'email' => 'other-article-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $otherArticle = new Article;
    $otherArticle->user_id = $otherUser->id;
    $otherArticle->name = 'Other article';
    $otherArticle->description = 'Other article content';
    $otherArticle->save();

    $this->withToken($token)->postJson("/api/user/articles/info/{$otherArticle->id}")->assertNotFound();
    $this->withToken($token)->postJson("/api/user/articles/delete/{$otherArticle->id}")->assertNotFound();

    $this->withToken($token)->postJson("/api/user/articles/delete/{$article->id}")
        ->assertOk()
        ->assertJsonPath('status_code', 'ARTICLE_DELETED');

    $this->withToken($token)->postJson('/api/user/articles/deleted')
        ->assertOk()
        ->assertJsonPath('data.0.id', $article->id);

    $this->withToken($token)->postJson("/api/user/articles/restore/{$article->id}")
        ->assertOk()
        ->assertJsonPath('status_code', 'ARTICLE_RESTORED');

    $this->withToken($token)->postJson("/api/user/articles/info/{$article->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $article->id);
});

it('returns JSON 404 responses for article IDs that do not exist', function () {
    $user = User::create([
        'name' => 'API USER',
        'email' => 'missing-article-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('api')->login($user);

    $this->getJson('/api/public/articles/999999')
        ->assertNotFound()
        ->assertJsonPath('status_code', 'NOT_FOUND')
        ->assertJsonStructure(['status', 'msg']);

    $this->withToken($token)->postJson('/api/user/articles/info/999999')
        ->assertNotFound()
        ->assertJsonPath('status_code', 'ARTICLE_NOT_FOUND');

    $this->withToken($token)->postJson('/api/user/articles/edit/999999', [
        'name' => 'Missing article',
        'description' => 'Article content',
    ])->assertNotFound()
        ->assertJsonPath('status_code', 'NOT_FOUND')
        ->assertJsonStructure(['status', 'msg']);

    $this->withToken($token)->postJson('/api/user/articles/delete/999999')
        ->assertNotFound()
        ->assertJsonPath('status_code', 'NOT_FOUND')
        ->assertJsonStructure(['status', 'msg']);

    $this->withToken($token)->postJson('/api/user/articles/restore/999999')
        ->assertNotFound()
        ->assertJsonPath('status_code', 'NOT_FOUND')
        ->assertJsonStructure(['status', 'msg']);
});

it('replaces an article image when a new image file is uploaded through the API', function () {
    $user = User::create([
        'name' => 'IMAGE ARTICLE USER',
        'email' => 'image-article-user@example.test',
        'password' => Hash::make('Password123!'),
    ]);
    $token = Auth::guard('api')->login($user);
    Auth::forgetGuards();

    $article = new Article;
    $article->user_id = $user->id;
    $article->name = 'Original article';
    $article->description = 'Original article content';
    $article->directory = 'original/directory';
    $article->path = 'original/path';
    $article->filename = 'original.png';
    $article->source = 'file';
    $article->save();

    $originalWorkingDirectory = getcwd();
    if ($originalWorkingDirectory === false) {
        throw new RuntimeException('Unable to determine the current working directory for the image upload test.');
    }

    $temporaryRoot = sys_get_temp_dir().'/article-api-image-'.bin2hex(random_bytes(8));
    File::ensureDirectoryExists($temporaryRoot);

    try {
        if (! chdir($temporaryRoot)) {
            throw new RuntimeException('Unable to prepare the temporary image upload directory.');
        }

        $response = $this->withToken($token)->post("/api/user/articles/edit/{$article->id}", [
            'name' => 'Updated article',
            'description' => 'Updated article content',
            'image' => UploadedFile::fake()->image('replacement.png', 32, 32),
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated article');

        $updatedFilename = $article->fresh()->filename;
        expect($updatedFilename)->not->toBe('original.png');
        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
            'filename' => 'original.png',
        ]);
        expect(File::exists("{$temporaryRoot}/uploads/articles/images/resized/{$updatedFilename}"))->toBeTrue();
        expect($response->json('data.image.original'))->toContain("{$updatedFilename}");
    } finally {
        chdir($originalWorkingDirectory);
        File::deleteDirectory($temporaryRoot);
    }
});

it('serializes an article after its uploaded temporary file has been moved', function () {
    $temporaryFile = tempnam(sys_get_temp_dir(), 'article-upload-');
    if ($temporaryFile === false) {
        throw new RuntimeException('Unable to create the temporary upload fixture.');
    }

    $uploadedFile = new SymfonyUploadedFile(
        $temporaryFile,
        'replacement.jpg',
        'image/jpeg',
        UPLOAD_ERR_OK,
        false
    );
    $request = HttpRequest::create('/api/user/articles/edit/1', 'POST', [], [], ['image' => $uploadedFile]);
    $originalRequest = app('request');
    app()->instance('request', $request);

    try {
        if (! unlink($temporaryFile)) {
            throw new RuntimeException('Unable to move the temporary upload fixture.');
        }

        $article = new Article;
        $article->id = 1;
        $article->user_id = 1;
        $article->name = 'Updated article';
        $article->description = 'Updated article content';
        $article->directory = 'uploads/articles/images';
        $article->filename = 'replacement.jpg';
        $article->created_at = now();
        $article->updated_at = now();

        $transformed = (new TransformerManager)->transform($article, new ArticleTransformer);
        expect($transformed)->toHaveKey('image');
    } finally {
        app()->instance('request', $originalRequest);
        if (File::exists($temporaryFile)) {
            File::delete($temporaryFile);
        }
    }
});

it('allows visitors to create a contact message through the user contact controller', function () {
    $this->postJson('/api/contact', [
        'name' => 'Postman Visitor',
        'email' => 'visitor@example.test',
        'subject' => 'API test',
        'content' => 'Testing the contact endpoint.',
    ])->assertCreated()
        ->assertJsonPath('status_code', 'CONTACT_MESSAGE_SENT')
        ->assertJsonPath('data.email', 'visitor@example.test');
});

it('returns JSON for unauthenticated API exceptions without requiring an Accept header', function () {
    Route::get('/api/test-authentication-exception', function () {
        throw new \Illuminate\Auth\AuthenticationException;
    });

    $this->get('/api/test-authentication-exception')
        ->assertUnauthorized()
        ->assertJsonPath('status_code', 'ACCOUNT_LOGOUT');
});

it('returns a clear invalid-token response for rejected admin bearer tokens', function () {
    $this->withToken('not-a-valid-jwt')
        ->postJson('/api/admin/auth/check-login')
        ->assertUnauthorized()
        ->assertJsonPath('status_code', 'TOKEN_INVALID');
});
