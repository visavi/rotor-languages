<?php

namespace Modules\LangOlbanian\Tests\Feature;

use Illuminate\Http\Request;
use Modules\LangOlbanian\Http\Middleware\PadonkiMiddleware;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class PadonkiMiddlewareTest extends TestCase
{
    public function testDistortsPageOnlyInOlbanian(): void
    {
        $this->assertSame('<b>Аффтар</b>', $this->process('ol', response('<b>Автор</b>'))->getContent());
        $this->assertSame('<b>Автор</b>', $this->process('ru', response('<b>Автор</b>'))->getContent());
    }

    public function testDistortsAjaxMessage(): void
    {
        $response = $this->process('ol', response()->json(['message' => 'Автор', 'text' => 'Автор']), true);

        $this->assertSame(['message' => 'Аффтар', 'text' => 'Автор'], json_decode((string) $response->getContent(), true));
    }

    public function testKeepsJsonWithoutAjax(): void
    {
        $response = $this->process('ol', response()->json(['message' => 'Автор']));

        $this->assertSame(['message' => 'Автор'], json_decode((string) $response->getContent(), true));
    }

    private function process(string $locale, Response $response, bool $ajax = false): Response
    {
        app()->setLocale($locale);

        $request = Request::create('/');
        if ($ajax) {
            $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        }

        // Тип ответа выставляет prepare(), до него заголовка нет
        $response->prepare($request);

        return (new PadonkiMiddleware())->handle($request, static fn () => $response);
    }
}
