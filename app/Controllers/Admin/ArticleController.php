<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Content\Clinic;
use App\Core\Response;
use App\Core\Session;
use App\Models\Article;
use App\Models\User;
use App\Services\ArticleImageStorage;
use Throwable;
use RuntimeException;

final class ArticleController extends AdminController
{
    public function index(): Response
    {
        $this->guard();
        $dbReady = true;
        try {
            $rows = Article::allForAdmin();
        } catch (Throwable) {
            $rows = [];
            $dbReady = false;
        }
        $host = strtolower((string) preg_replace('/:\d+$/', '', (string) $this->request->server('HTTP_HOST', '')));
        $isLocalRequest = in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true);
        return $this->view('admin/articles', ['page' => 'articles', 'clinic' => Clinic::info(), 'rows' => $rows,
            'draftCount' => count(array_filter($rows, static fn(array $row): bool => $row['status'] === 'draft')),
            'dbReady' => $dbReady, 'isLocalRequest' => $isLocalRequest]);
    }

    public function create(): Response
    {
        $this->guard();
        return $this->form(null);
    }

    public function edit(string $id = ''): Response
    {
        $this->guard();
        $article = Article::find((int) $id);
        if ($article === null) { Session::flashError('Article not found.'); return $this->redirect('/admin/articles'); }
        return $this->form($article);
    }

    public function store(): Response
    {
        $this->assertCsrf(); $this->guard();
        return $this->save(0);
    }

    public function update(string $id = ''): Response
    {
        $this->assertCsrf(); $this->guard();
        return $this->save((int) $id);
    }

    public function delete(string $id = ''): Response
    {
        $this->assertCsrf(); $this->guard();
        $article = Article::find((int) $id);
        if ($article === null) { Session::flashError('Article not found.'); return $this->redirect('/admin/articles'); }
        try {
            Article::delete((int) $id);
            if (!empty($article['image_key'])) { try { ArticleImageStorage::delete((string) $article['image_key']); } catch (Throwable) {} }
            foreach (json_decode((string) ($article['gallery_json'] ?? '[]'), true) ?: [] as $image) {
                if (!empty($image['key'])) { try { ArticleImageStorage::delete((string) $image['key']); } catch (Throwable) {} }
            }
            Session::flashSuccess('Article deleted.');
        } catch (Throwable $e) { Session::flashError('Could not delete article: ' . $e->getMessage()); }
        return $this->redirect('/admin/articles');
    }

    private function form(?array $article): Response
    {
        return $this->view('admin/article-form', ['page' => 'articles', 'clinic' => Clinic::info(), 'article' => $article]);
    }

    private function save(int $id): Response
    {
        $current = $id > 0 ? Article::find($id) : null;
        if ($id > 0 && $current === null) { Session::flashError('Article not found.'); return $this->redirect('/admin/articles'); }
        $validator = $this->validate([
            'title' => 'required|string|min:4|max:180', 'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string|min:20|max:60000', 'status' => 'required|in:draft,published',
        ]);
        $title = $validator->string('title');
        $slug = trim($this->request->string('slug'));
        if ($slug === '') $slug = $title;
        $asciiSlug = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $slug) : false;
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $asciiSlug !== false ? $asciiSlug : $slug) ?? '', '-'));
        if ($slug === '') $slug = 'article-' . date('YmdHis');
        $slug = rtrim(substr($slug, 0, 190), '-');
        if (Article::slugExists($slug, $id)) $validator->reject('slug', 'This URL slug is already in use.');
        if ($validator->fails()) { Session::flashValidation($validator->errors(), $this->safeOld($this->request->all())); return $this->redirect($id ? '/admin/articles/' . $id . '/edit' : '/admin/articles/new'); }

        $upload = $this->request->file('cover_image');
        $newImage = null;
        $newGallery = [];
        $saved = false;
        try {
            if ($upload !== null && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $newImage = $this->uploadImage($upload);
            }
            $galleryFiles = $_FILES['gallery_images'] ?? null;
            if (is_array($galleryFiles) && isset($galleryFiles['name']) && is_array($galleryFiles['name'])) {
                foreach ($galleryFiles['name'] as $index => $name) {
                    if ((int) ($galleryFiles['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
                    $file = ['name' => $name, 'type' => $galleryFiles['type'][$index] ?? '',
                        'tmp_name' => $galleryFiles['tmp_name'][$index] ?? '', 'error' => $galleryFiles['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                        'size' => $galleryFiles['size'][$index] ?? 0];
                    $newGallery[] = $this->uploadImage($file);
                }
            }
            $data = ['title' => $title, 'slug' => $slug, 'excerpt' => $validator->string('excerpt'),
                'content' => $validator->string('content'), 'status' => $validator->string('status')];
            if ($newImage !== null) { $data['image_key'] = $newImage['key']; $data['image_url'] = $newImage['url']; }
            elseif ($current !== null) { $data['image_key'] = $current['image_key']; $data['image_url'] = $current['image_url']; }
            $gallery = $current !== null ? (json_decode((string) ($current['gallery_json'] ?? '[]'), true) ?: []) : [];
            $data['gallery_json'] = json_encode(array_merge($gallery, $newGallery), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if ($id > 0) Article::update($id, $data); else $id = Article::create($data);
            $saved = true;
            if ($newImage !== null && !empty($current['image_key'])) { try { ArticleImageStorage::delete((string) $current['image_key']); } catch (Throwable) {} }
            Session::flashSuccess($data['status'] === 'published' ? 'Article published.' : 'Draft saved.');
            return $this->redirect('/admin/articles');
        } catch (Throwable $e) {
            if (!$saved) {
                if ($newImage !== null) { try { ArticleImageStorage::delete($newImage['key']); } catch (Throwable) {} }
                foreach ($newGallery as $image) { try { ArticleImageStorage::delete($image['key']); } catch (Throwable) {} }
            }
            Session::flashError('Could not save article: ' . $e->getMessage());
            return $this->redirect($id ? '/admin/articles/' . $id . '/edit' : '/admin/articles/new');
        }
    }

    private function guard(): void
    {
        if (User::check()) return;
        throw new \App\Core\Exceptions\HttpException(302, 'Redirecting to sign in', ['Location' => $this->request->url('/admin/login')]);
    }

    /** @param array<string,mixed> $upload @return array{key:string,url:string} */
    private function uploadImage(array $upload): array
    {
        if ((int) ($upload['error'] ?? 0) !== UPLOAD_ERR_OK || (int) ($upload['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Choose an image smaller than 5 MB.');
        }
        $path = (string) ($upload['tmp_name'] ?? '');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        if (!isset($types[$mime]) || @getimagesize($path) === false) {
            throw new RuntimeException('Use a valid JPG, PNG, WebP, or GIF image.');
        }
        return ArticleImageStorage::upload($path, $mime, $types[$mime]);
    }
}
