# LoadSpinnerBundle


## Beschreibung

Bei dieser Software handelt es sich um eine Erweiterung für das Open Source CMS Contao. Sie stellt einen LoadSpinner
zur Verfügung. Es gibt ein Modul, dass über das Seitenlayput eingebunden werden kann. Der Spinner kann dann per
JavaScript aktiviert werden.



## Autor

__NetGroup GmbH:__ Patrick Froch <info@netgroup.de>


## Voraussetzungen

- php: ^8.2
- contao/core-bundle:^5.3
- esit/scopehelper: ^1.0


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