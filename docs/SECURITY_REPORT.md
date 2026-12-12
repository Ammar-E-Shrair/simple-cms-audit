# Security Review Report

**Skill used:** `laravel-owasp-security`
**Scope:** `app/Models/Article.php`, `app/Models/Page.php`, `app/Models/ArticleView.php`, `config/purify.php`, `resources/views/frontend/articles/show.blade.php`, `resources/views/frontend/pages/show.blade.php`, `bootstrap/app.php`, `routes/web.php`, `app/Http/Middleware/SecurityHeaders.php`, `app/Policies/`, `app/Providers/AppServiceProvider.php`, and related security tests.

**Stack check:** The project uses Laravel 13 and Filament 5. No React or Inertia dependencies or JSX/TSX files were found, so this review focused on Laravel.

## Finding

| Issue | File & Line | Severity | Suggested Solution | Evidence & Status |
|---|---|---|---|---|
| The Filament admin policy is broader than the public-site policy and would provide less defense in depth if an XSS issue were introduced. No XSS path or security-boundary bypass was established. | `app/Http/Middleware/SecurityHeaders.php:39-47` | Low — hardening note only; not a confirmed vulnerability. | Before narrowing the policy, verify that the installed Filament/Alpine version supports a compatible nonce/hash policy and test the admin panel. Do not remove the current exception without compatibility evidence. | Static review of the route condition, code comment, and `tests/Feature/SecurityHardeningTest.php:52-57` confirms the exception is intentional and tested. The suite validates the current policy, not a narrower alternative. |

## Review Coverage

- `Article::scopeSearch()` binds user-supplied values in raw SQL (`app/Models/Article.php:192-208`). Its wildcard escaping is covered by `tests/Feature/CmsFeaturesTest.php`.
- Article and Page content are purified during save (`Article.php:69-73`, `Page.php:66-70`), with allowed elements, attributes, and schemes configured in `config/purify.php`. The public templates render sanitized content as HTML. XSS-related tests in `tests/Feature/SecurityTest.php:34-59` passed.
- Policy registration is in `app/Providers/AppServiceProvider.php:29-33`; the Article resource scopes its query with `visibleTo()` in `app/Filament/Resources/Articles/ArticleResource.php:37-40`.
- Models use explicit `$fillable` lists. The mass-assignment test for `ArticleView.article_id` in `tests/Feature/SecurityHardeningTest.php:186-211` passed.
- `SecurityHeaders` is registered in `bootstrap/app.php:11-15`. No custom disabling of Laravel's default CSRF protection was found.

## Task 5 Recheck

The five changes update a view-count attribute, Unicode word counting, reuse of an already-loaded Eloquent relation, a shared date filter, and an RSS timestamp. They do not change authorization, CSRF configuration, SQL parameter binding, or HTML sanitization. No new security finding was identified in the changed paths. The complete isolated test suite passed.

This was a static defensive review; no attack requests were sent. Passing tests do not prove the absence of all vulnerabilities.
