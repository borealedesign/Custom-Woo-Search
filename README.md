# Custom Woo Search

**Versione:** 1.0.0  
**Autore:** Boreale Design
**Dipendenze:** WordPress 5.8+, Elementor, WooCommerce

---

## Installazione

1. Carica la cartella `custom-woo-search` in `/wp-content/plugins/`
2. Attiva il plugin da *Plugin → Plugin installati*
3. Il widget **"Smart Search WooCommerce"** sarà disponibile nell'editor Elementor nella categoria **WooCommerce Elements** (o Generale)

---

## Funzionalità

### Widget Elementor
Il widget aggiunge una barra di ricerca con anteprima dropdown completamente personalizzabile da pannello Elementor.

### Impostazioni Contenuto
| Opzione | Descrizione |
|---------|-------------|
| Testo Placeholder | Testo visualizzato nell'input vuoto |
| Caratteri minimi | Numero di caratteri prima che parta la ricerca (default: 3) |
| Max risultati dropdown | Quanti risultati mostrare (max 10) |
| Mostra thumbnail | Mostra l'immagine del prodotto nel dropdown |
| Mostra prezzo | Mostra il prezzo formattato (WooCommerce) |
| Apri link in nuova scheda | Target blank sui link del dropdown |

### Filtri di Ricerca
| Filtro | Risultato |
|--------|-----------|
| Nome Prodotto | Cerca nei titoli dei prodotti pubblicati |
| Categoria | Cerca nelle categorie prodotto (product_cat) |
| Tag | Cerca nei tag prodotto (product_tag) |
| Tutti e 3 | Mostra risultati misti, priorità: Prodotti → Categorie → Tag |
| Badge tipo | Mostra il badge colorato "Prodotto / Categoria / Tag" |

### Stile
Tutto è personalizzabile direttamente da Elementor:
- **Barra:** larghezza, altezza, padding, colori sfondo/testo/placeholder, tipografia, bordo, border radius, box shadow
- **Bottone:** colore icona, sfondo, hover, border radius; possibilità di nasconderlo
- **Dropdown:** sfondo, bordo, border radius, box shadow, colore testo, tipografia, hover, divisore, colore prezzo, colori badge

### Navigazione da tastiera
- `↑` / `↓` — naviga i risultati
- `Enter` — apre il risultato selezionato (o esegue la ricerca)
- `Escape` — chiude il dropdown

### Ricerca full-text (Enter / Bottone)
Reindirizza a `/?s=TERMINE&post_type=product` per la pagina dei risultati WooCommerce standard.

---

## Note tecniche
- La ricerca è asincrona via `wp_ajax` con nonce di sicurezza
- Debounce di 280ms sull'input per ridurre le chiamate al server
- Compatible con Elementor editor (anteprima del widget funzionante)
- CSS completamente scopabile/sovrascrivibile con selettori `{{WRAPPER}}`
