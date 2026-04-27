# LoadSpinnerBundle


## Beschreibung

Bei dieser Software handelt es sich um eine Erweiterung für das Open Source CMS Contao. Sie stellt einen LoadSpinner
zur Verfügung. Es gibt ein Modul, dass über das Seitenlayput eingebunden werden kann. Der Spinner kann dann per
JavaScript aktiviert werden.



## Autor

__NetGroup GmbH:__ Patrick Froch <info@netgroup.de>


## Support

NetGroup Gesellschaft für Informationstechnologien in Deutschland mbH<br>
Kaiserstraße 67<br>
44135 Dortmund

Kontakt:<br>
Telefon: +49 231 557509-0<br>
Telefax: +49 231 557509-99<br>
E-Mail: info@netgroup.de

Internet: https://www.netgroup.de/userguide.html


## Voraussetzungen

- php: ^8.2
- contao/core-bundle:^5.3


## Installation

Die Erweiterung kann bequem über den **Contao Manager** installiert werden. Einfach nach `netgroup/loadspinner` suchen.

Alternativ via Composer:

```bash
composer require netgroup/userguide
```


## Usage

### Manuelle Nutzung

Der LoadSpinner bringt die Methoden `activte` und `deactivate` mit.

```javascript
const spinner = new LoadSpinner()

spinner.activte()
// ...
spinner.deactivate()
```

### Aktivierung für Formulare

Der Spinner kann auch beim Absenden eines Formulars aktiviert werden. Es wird dazu die Methode `initializeForms` mit einer
Liste von Formularen aufgerufen.

```javascript
document.addEventListener('DOMContentLoaded', () => {
    const spinner = new LoadSpinner()
    const forms   = document.getElementsByTagName("form")
    spinner.initializeForms(forms)
})
```

Es können natürlich auch nur bestimmte Formulare übergeben werden, z. B. mit einer bestimmten CSS-Klasse.


## Lizenz

Dieses Projekt steht unter der [Apache 2.0 Lizenz](https://choosealicense.com/licenses/apache-2.0/).
