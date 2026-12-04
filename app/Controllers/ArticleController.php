<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Content\Clinic;
use App\Core\Controller;
use App\Core\Logger;
use App\Core\Exceptions\HttpException;
use App\Core\Response;
use App\Models\Article;
use Throwable;

final class ArticleController extends Controller
{
    public function index(): Response
    {
        $databaseReady = true;
        try {
            $articles = Article::published();
        } catch (Throwable $e) {
            $articles = [];
            $databaseReady = false;
            Logger::error('articles.public', 'Could not load published articles.', [
                'exception' => $e::class,
                'reason' => $e->getMessage(),
            ]);
        }
        $this->setSeo(['title' => 'Articles and health information',
            'description' => 'Articles and updates from Swasti Homoeo Clinic.', 'canonical' => url('/articles')]);
        return $this->view('pages/articles', [
            'page' => 'articles',
            'clinic' => Clinic::info(),
            'articles' => $articles,
            'databaseReady' => $databaseReady,
        ]);
    }

    public function show(string $slug = ''): Response
    {
        try {
            $article = Article::findPublishedBySlug($slug);
        } catch (Throwable $e) {
            Logger::error('articles.public', 'Could not load an article.', [
                'exception' => $e::class,
                'reason' => $e->getMessage(),
            ]);
            throw new HttpException(503, 'Articles are temporarily unavailable. Please try again later.');
        }
        if ($article === null) throw new HttpException(404, 'Article not found.');
        $this->setSeo(['title' => (string) $article['title'], 'description' => (string) ($article['excerpt'] ?: $article['title']),
            'canonical' => url('/articles/' . $article['slug']), 'type' => 'article',
            'published_time' => (string) ($article['published_at'] ?? '')]);
        return $this->view('pages/article', ['page' => 'article', 'clinic' => Clinic::info(), 'article' => $article]);
    }
}
