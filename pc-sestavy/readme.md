# PC sestavy – semestrální práce

Tento projekt vznikl jako semestrální práce do předmětů:

- Algoritmizace a programování (APR)
- Databázové systémy (DBS)
- Webové aplikace (WAP)

Jedná se o jednoduchou webovou aplikaci pro zobrazení a filtrování nabídky PC sestav.

---

## Použité technologie

- PHP 8+
- HTML, CSS, JavaScript
- CSV soubory (zdroj dat)
- SQL (návrh databáze)

---

## Webová aplikace (WAP)

Aplikace generuje obsah na straně serveru pomocí PHP.  
Data o počítačích se načítají ze souborů CSV a jsou zobrazena ve formě dlaždic.

Funkce aplikace:
- zobrazení PC sestav
- filtrování podle ceny, kategorie a textu
- řazení podle ceny a názvu
- jednoduchý lightbox pro náhled obrázků

---

## Algoritmizace a programování (APR)

Projekt využívá objektově orientovaný přístup a návrhový vzor **Factory**.

### Použité třídy:
- `Pc` – reprezentuje jeden počítač
- `PcFactory` – vytváří objekt `Pc` z jednoho řádku CSV (Factory pattern)
- `PcRepository` – zajišťuje načítání dat ze souboru CSV

Tím je oddělena práce s daty od prezentační vrstvy (`index.php`).

---

## Databázové systémy (DBS)

Součástí projektu je návrh relační databáze pro stejná data, která jsou použita ve webové aplikaci.

Databáze obsahuje tyto tabulky:
- `pcs`
- `brands`
- `storage_types`

V adresáři `db/` se nachází:
- `schema.sql` – vytvoření databáze (DDL)
- `seed.sql` – naplnění databáze daty (DML)
- `queries.sql` – ukázkové SQL dotazy (SELECT, JOIN, GROUP BY, subquery, UPDATE, DELETE)

---

## Struktura projektu

