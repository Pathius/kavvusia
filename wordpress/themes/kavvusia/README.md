# Motyw Kavvusia

Motyw blokowy (Full Site Editing) do sklepu Kavvusia. Odpowiada tylko za wygląd.
Sklep to zwykły WooCommerce, a program punktowy jest w osobnej wtyczce `kavvusia-punkty`.

## Co gdzie jest

```
kavvusia/
├── style.css          nagłówek motywu (nazwa, wersja), bez stylów
├── theme.json         kolory, fonty, rozmiary tekstu, odstępy
├── functions.php      tylko dołącza pliki z inc/
├── inc/
│   ├── setup.php        wsparcie WooCommerce, style w edytorze, kategorie wzorców
│   ├── assets.php       lista plików CSS i ich ładowanie
│   ├── block-styles.php dodatkowe style bloków (np. „Plamy”, „Panel”, „Chip”)
│   ├── woocommerce.php  napisy na przyciskach i okruszki WooCommerce
│   ├── branding.php     logo i ikona ustawiane przy włączeniu motywu
│   ├── helpers.php      funkcje używane we wzorcach
│   └── urls.php         poprawia linki i obrazki, gdy WordPress stoi w podkatalogu
├── templates/         szablony stron (sklep, produkt, wpis, koszyk…)
├── parts/             nagłówek i stopka
├── patterns/          gotowe sekcje i całe strony do wstawienia w edytorze
└── assets/
    ├── css/           style podzielone na pliki (lista niżej)
    ├── fonts/         Gabarito i Figtree, trzymane lokalnie
    └── images/        logo, ikona, ilustracje
```

## Jak WordPress to składa

1. Ktoś wchodzi np. na `/sklep/`.
2. WordPress bierze szablon z `templates/` (tu: `archive-product.html`).
3. Szablon wstawia nagłówek i stopkę z `parts/` oraz wzorce z `patterns/`
   (tu: `sklep-katalog.php` z filtrami i listą produktów).
4. Kolory i fonty idą z `theme.json`, reszta wyglądu z `assets/css/`.

Szablony i wzorce to zwykły kod bloków, taki sam, jaki zapisuje edytor.
Dlatego redaktor może je zmieniać w panelu (Wygląd → Edytor) bez dotykania plików.

## Pliki CSS

Ładowane w tej kolejności (lista jest w `inc/assets.php`). Późniejszy plik może nadpisać wcześniejszy.

| Plik | Co w nim jest |
|---|---|
| `01-base.css` | zmienne (kolory, ramka, odstęp sekcji), ustawienia całej strony |
| `02-header.css` | logo, menu, wyszukiwarka, koszyk, pasek „sklep demonstracyjny” |
| `03-footer.css` | stopka |
| `04-typography.css` | nagłówki, tekst, przyciski |
| `05-sections.css` | hero, kafelki metod, poradnik, panele |
| `06-blog.css` | lista wpisów, wpis, komentarze, okruszki, strony tekstowe |
| `07-cart-account.css` | koszyk, kasa, komunikaty, Moje konto |
| `08-contact.css` | formularz Contact Form 7 |
| `09-blobs.css` | kolorowe plamy za ilustracjami (SVG w CSS) |
| `10-shop.css` | katalog, filtry, karty produktów, strona produktu |
| `11-pages.css` | Dobierz kawę, śledzenie zamówienia, do pobrania |
| `12-mobile.css` | wersja na tablet i telefon |

Kod (nazwy plików, funkcji, komentarze) jest po angielsku, napisy widoczne w sklepie po polsku.
Nazwy klas zaczynają się od `kv-`, żeby nie gryzły się z WordPressem i wtyczkami.
Klasy `is-style-kv-…` to style bloków z `inc/block-styles.php`.

## Skąd co się bierze w sklepie

| Funkcja | Czym jest zrobiona |
|---|---|
| lista produktów, filtry, sortowanie, stronicowanie | bloki WooCommerce: Kolekcja produktów, Filtry produktów |
| filtry „Czym parzysz”, „Smak”, „Palenie”, „Pochodzenie” | atrybuty produktów WooCommerce |
| wybór wagi i mielenia | warianty produktu WooCommerce |
| wyszukiwarka w nagłówku | wtyczka FiboSearch |
| Dobierz kawę | trzy kroki z linkami do sklepu z włączonymi filtrami |
| śledzenie zamówienia | formularz WooCommerce `[woocommerce_order_tracking]` |
| pliki do pobrania | wtyczka Download Monitor |
| punkty lojalnościowe | nasza wtyczka `kavvusia-punkty` |

## Najczęstsze zmiany

- **kolor lub font**: `theme.json`, sekcja `settings.color.palette` albo `settings.typography`
- **menu, stopka, strona główna**: w panelu, Wygląd → Edytor
- **nowy styl bloku**: dopisz go w `inc/block-styles.php`, wygląd w CSS pod `.is-style-<nazwa>`
- **coś źle wygląda na telefonie**: `12-mobile.css`
