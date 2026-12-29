<?php

namespace Modules\LangOlbanian\Tests\Unit;

use Modules\LangOlbanian\Classes\Padonki;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PadonkiTest extends TestCase
{
    #[DataProvider('words')]
    public function testDistortsWords(string $source, string $expected): void
    {
        $this->assertSame($expected, Padonki::distort($source));
    }

    public static function words(): array
    {
        return [
            'словарь'                 => ['Привет', 'Превед'],
            'основа с падежом'        => ['авторов', 'аффтароф'],
            'слово внутри основы'     => ['красавчик', 'кросавчег'],
            '-ов'                     => ['файлов', 'файлоф'],
            '-ение'                   => ['изменение', 'измененее'],
            '-ация'                   => ['регистрация', 'регистрацея'],
            '-ии'                     => ['регистрации', 'регистрацее'],
            'не-'                     => ['Недопустимый', 'Нидопустимый'],
            '-ки'                     => ['настройки', 'настройке'],
            '-ить'                    => ['Удалить', 'Удалеть'],
            '-ться'                   => ['бояться', 'бояцца'],
            '-ость'                   => ['скорость', 'скорась'],
            '-ый с нн'                => ['закрепленные', 'закрепленыйе'],
            '-ник'                    => ['участник', 'учаснег'],
            '-ка'                     => ['ссылка', 'ссылко'],
            '-о'                      => ['успешно', 'успешна'],
            'приставка от-'           => ['отправить', 'атправеть'],
            'приставка под-'          => ['подписка', 'патписко'],
            'приставка по-'           => ['показать', 'паказать'],
            'начальная о'             => ['описание', 'аписанее'],
            'оглушение в середине'    => ['вчера', 'фчера'],
            'сч'                      => ['счёт', 'щот'],
            '-тск-'                   => ['детский', 'децкей'],
            'ударная о на месте'      => ['пользователь', 'пользаватель'],
            'короткое слово на месте' => ['мой дом', 'мой дом'],
            'аббревиатура на месте'   => ['СНГ', 'СНГ'],
            'заглавные'               => ['НОВОСТИ', 'НОВАСТИ'],
            'смешанный регистр'       => ['МойСайт', 'МойСайт'],
            'название олбанского'     => ['Олбанскей', 'Олбанскей'],
            'название русского'       => ['Русский', 'Русский'],
            'латиница'                => ['Rotor CMS', 'Rotor CMS'],
        ];
    }

    public function testKeepsMarkupAndCode(): void
    {
        $html = '<a href="/автор" data-name="автор">Rotor</a>'
            . '<script>var a = "автор";</script><style>.автор{}</style>'
            . '<pre>автор</pre><code>автор</code><textarea>автор</textarea>'
            . '<input value="автор"><!-- <b>автор</b> --><option>автор</option>';

        $this->assertSame($html, Padonki::distort($html));
    }

    public function testDistortsVisibleAttributes(): void
    {
        $this->assertSame(
            '<input name="автор" placeholder="Аффтар" title=\'Удалеть\'>',
            Padonki::distort('<input name="автор" placeholder="Автор" title=\'Удалить\'>')
        );
        $this->assertSame(
            '<form data-confirm="Удалеть?" data-ajax-confirm="Удалеть?" aria-label="Аффтар">',
            Padonki::distort('<form data-confirm="Удалить?" data-ajax-confirm="Удалить?" aria-label="Автор">')
        );
    }

    public function testDistortsFlashMessages(): void
    {
        $this->assertSame(
            '<script type="application/json" class="js-flash">{"success":["Аффтар"]}</script>',
            Padonki::distort('<script type="application/json" class="js-flash">{"success":["Автор"]}</script>')
        );
    }

    public function testDistortsOnlyVisibleJsonFields(): void
    {
        $source = '{"success":false,"message":"Автор","errors":{"msg":["Автор"]},"html":"<b title=\'Автор\'>Автор</b>","text":"Автор","meta":{}}';
        $expected = '{"success":false,"message":"Аффтар","errors":{"msg":["Аффтар"]},"html":"<b title=\'Аффтар\'>Аффтар</b>","text":"Автор","meta":{}}';

        $this->assertSame($expected, json_encode(Padonki::distortJson(json_decode($source)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
