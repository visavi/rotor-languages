<?php

return [
    'banned'      => 'Twoje IP zostało zbanowane!',
    'banned_text' => '
    <b>Możliwe przyczyny:</b><br>
    1. Naruszenie zasad strony<br>
    2. Przekroczenie dozwolonej częstotliwości żądań z jednego IP<br>
    3. Twoje IP jest takie samo jak IP osoby łamiącej zasady<br><br>

    <b>Co teraz zrobić?</b><br>
    Jeśli IP zostało zbanowane automatycznie<br>
    Przejdź weryfikację captcha, a IP zostanie odbanowane<br><br>

    Jeśli IP zostało zbanowane ręcznie<br>
    Wejdź z innego IP lub przez serwer proxy<br>
    Poproś administrację o odbanowanie Twojego IP<br>
    Jeśli nie ma takiej możliwości, pozostaje tylko czekać na odbanowanie IP<br>',
    'banned_wait' => 'Poczekaj niecałą minutę, aby móc odbanować IP',

    'closed'       => 'Strona jest zamknięta z powodu prac technicznych',
    'closed_text1' => 'Przepraszamy za chwilowe niedogodności',
    'closed_text2' => 'Strona wkrótce wznowi działanie',

    'faq'                  => 'FAQ strony',
    'faq_active'           => 'Po zebraniu określonej liczby punktów aktywności użytkownik zyskuje nowe możliwości',
    'faq_active_captcha'   => 'Captcha jest wyłączana przy niektórych czynnościach',
    'faq_active_color'     => 'Możliwość ustawienia koloru nazwy',
    'faq_active_antiflood' => 'Im więcej punktów, tym krótszy czas oczekiwania antyspamu',
    'faq_active_status'    => 'Możliwość ustawienia własnego statusu',

    'faq_money'          => 'Naliczanie aktywności i pieniędzy',
    'faq_money_comment'  => 'Dodanie komentarza',
    'faq_money_register' => 'Premia za rejestrację',
    'faq_money_bonus'    => 'Codzienny bonus',

    'why_register_title' => 'Po co się rejestrować',
    'why_register'       => '
    Rejestracja jest przeznaczona dla osób, które chcą często odwiedzać stronę i mieć pełny dostęp do wszystkich działów<br>
    Po rejestracji zyskasz nowe możliwości:<br>

    <b>1</b>. Podnoszenie statusu (po 6 miesiącach na stronie możesz ustawić własny status)<br>
    <b>2</b>. Dodawanie zdjęć do galerii i na swoją stronę<br>
    <b>3</b>. Zmienianie reputacji innych użytkowników głosem pozytywnym lub negatywnym<br>
    <b>4</b>. Własne listy kontaktów i ignorowanych<br>
    <b>5</b>. Zmienianie motywów według uznania, będą włączać się automatycznie po zalogowaniu (duży wybór)<br>
    <b>6</b>. Prywatne wiadomości z użytkownikami oraz pisanie ze swojego konta w księdze gości, komentarzach i na forum<br>
    <b>7</b>. Udział w głosowaniach na różne tematy<br>
    <b>8</b>. Dodawanie ogłoszeń na określony czas (kupno, sprzedaż, praca, usługi, wymiana itd.)<br>
    <b>9</b>. Dostosowanie ustawień strony do siebie<br>',

    'how_is_registration_title' => 'Jak przebiega rejestracja',
    'how_is_registration'       => '
    <b>1</b>. Wpisz wybrany login i hasło<br>
    <b>2</b>. Podaj swój e-mail i kod weryfikacyjny<br>
    <b>3</b>. Kliknij przycisk rejestracji, a Twój profil zostanie utworzony<br>
    <b>4</b>. Jeśli włączone jest potwierdzanie rejestracji, na e-mail zostanie wysłany kod potrzebny do jej zakończenia<br>
    <b>5</b>. Jeśli potwierdzanie jest wyłączone, po zalogowaniu możesz w pełni korzystać ze strony<br>
    <b>6</b>. Teraz możesz dodać więcej informacji o sobie w profilu i zmienić swoje ustawienia<br>',

    'why_do_you_need_status_and_reputation_title' => 'Do czego służą status i reputacja',
    'why_do_you_need_status_and_reputation'       => '
    Status pokazuje Twoją aktywność na stronie. Za każdą wiadomość w księdze gości, na forum i w komentarzach naliczana jest aktywność. Im więcej aktywności, tym wyższy status.<br>
    Reputacja pokazuje Twoje znaczenie na stronie. Im więcej masz pozytywnych głosów, tym większe budzisz zaufanie<br>',

    'what_will_give_me_status_title' => 'Co mi da wysoki status',
    'what_will_give_me_status'       => '
    Najaktywniejsi i zaangażowani użytkownicy mogą dołączyć do zespołu administracji strony (oczywiście, jeśli chcą). Nie jest to jednak takie łatwe, bo liczba miejsc jest ograniczona. Staraj się nie łamać regulaminu, a będziesz mieć szansę. Najaktywniejsi użytkownicy zawsze zajmują pierwsze miejsca w rankingach.<br>',

    'how_can_i_help_site_title' => 'Jak mogę wpłynąć na dalszy rozwój strony',
    'how_can_i_help_site'       => '
    Bierz aktywny udział, częściej odwiedzaj stronę i polecaj ją kolegom, przyjaciołom, znajomym i wszystkim, którzy korzystają z internetu. Z naszej strony można wygodnie korzystać zarówno na komputerze, jak i na telefonie<br>',

    'did_not_find_answer_title' => 'Brak odpowiedzi na Twoje pytanie?',
    'did_not_find_answer'       => '
    Napisz do <a href="/mails">administratora</a> w prywatnej wiadomości lub utwórz temat na forum, gdzie wspólnie omówimy sprawę oraz podzielimy się doświadczeniem i wiedzą<br>',

    'online'       => 'Kto jest online',
    'total_online' => 'Łącznie na stronie',
    'authorized'   => 'Zalogowani',
    'hide_guests'  => 'Ukryj gości',
    'show_guests'  => 'Pokaż gości',

    'empty_rules' => 'Regulamin strony nie został jeszcze ustalony!',

    'ip_success_unbanned' => 'IP zostało odbanowane!',
    'ip_unbanned_log'     => 'Odbanowano :date',
];
