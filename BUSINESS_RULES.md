# RTCL Article Web — QA Business Rules

## Accounts and access

- Admins and users are separate roles with separate browser sessions and API
  tokens. Neither role can access the other's protected features.
- Users are created by admins; public user signup is unavailable.
- Seed the initial admin. Signed-in admins can create other admins; visitors
  must not be able to register as admins.
- Admins cannot delete their own account. Account deletions are soft-deletes;
  admins can restore deleted admin and user accounts.
- **Current gap:** `AdminSeeder` already runs through `DatabaseSeeder`, but
  `/admin/register` is still public and Admin Account Management has no create
  flow. An article seeder is planned but does not exist yet.

## Articles

- Users can manage only their own articles. The portal uses browser forms;
  `/api/user/articles` is a separate JWT API and must be tested separately.
- New articles require a 2–30 character title, description (minimum 2
  characters), and JPEG/PNG image up to 5 MB. New articles start active and
  not featured.
- Updates still require title and description. Image is optional: omission
  keeps the existing image; a valid upload replaces it.
- Deletion is a soft-delete. Users can restore deleted articles through the
  API, not the portal UI.
- Admin moderation toggles Active/Inactive and Featured independently.
  Inactive articles remain hidden publicly, even if featured.
- Public website shows active, non-deleted database articles to everyone.
  Built-in sample articles appear on the website but not in the API.
- Home offers Latest/Featured. Articles offers All/Featured/Recent and
  case-insensitive search by title, content, or author. Website lists show
  12 per page; public API defaults to 10 and allows 1–100.

## CMS, contact, and profiles

- Home/About/Contact content is global. Public pages use the latest
  non-deleted CMS record, or defaults when content is missing.
- Contact messages are public to submit: name/email required, subject optional,
  message 5–5000 characters; submissions are rate-limited to 10 per minute.
  Admins can view and soft-delete messages.
- Profile name/email are required; email must be valid and unique. Names are
  stored uppercase, emails lowercase. Profile photos: JPG/JPEG/PNG/WebP up to
  2 MB. Password changes require confirmation and at least 8 characters;
  admin password changes also verify the current password.

## API behavior

- Public API provides CMS reads, active article list/detail, and contact
  submission. Admin and user APIs require their matching JWT.
- Users can access only their own API articles. Admin APIs manage accounts,
  CMS, article status, contact messages, and admin password.
- Validation errors return JSON 422; missing records return JSON 404;
  authentication errors return JSON, not a browser redirect.
- API account updates allow one or more fields but require at least one.
  Backoffice account edits require the full name/email pair.
- API CMS create makes a new record; backoffice edits the latest record;
  public reads the latest non-deleted record.

## Quick QA checklist

- [ ] Fresh database seed provides an initial admin; no public admin signup;
      signed-in admin can create another admin.
- [ ] User/admin sessions and tokens cannot cross-access protected features.
- [ ] Article create/update validates fields and images; omitted update image
      preserves the existing image.
- [ ] Users cannot access another user's articles; soft-delete and restore
      work.
- [ ] Admin status and featured toggles work independently.
- [ ] Public site/API hide inactive and deleted articles; search, filters, and
      pagination work.
- [ ] CMS changes appear publicly; contact validation, storage, and throttling
      work.
- [ ] Admin/user account restore, admin self-delete protection, and responsive
      layouts work.
