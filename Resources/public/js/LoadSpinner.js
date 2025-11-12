"use strict";

/**
 * @since       06.11.2024 - 09:00
 * @author      Patrick Froch <info@netgroup.de>
 * @see         http://netgroup.de
 * @copyright   NetGroup GmbH 2024
 * @license     EULA
 */

class LoadSpinner {


    /**
     * Initialisiert die übergebenen Formulare.
     * @param forms
     */
    initializeForms(forms) {
        if (null !== forms) {
            for (const form of forms) {
                form.addEventListener("submit", (e) => {
                    e.preventDefault()
                    this.activate()
                    form.submit()
                })
            }
        }
    }


    /**
     * @deprecated use this.activate() instead.
     * @todo Remove in Version 2.0
     */
    activte() {
        this.activate()
    }


    /**
     * Aktiviert den LoadSpinner.
     */
    activate() {
        let loadingDiv = document.getElementById('loading')

        if (null === loadingDiv) {
            this.insertContainer()
        }

        loadingDiv = document.getElementById('loading')

        if (null !== loadingDiv) {
            loadingDiv.classList.remove('hidden')
        }
    }


    /**
     * Deaktiviert den LoadSpinner.
     */
    deactivate() {
        const loadingDiv = document.getElementById('loading')

        if (null !== loadingDiv) {
            loadingDiv.classList.add('hidden')
        }
    }


    /**
     * Erstellt den Container. Kann genutzt werden, um den Container zu erstellen, wenn nicht das Modul verwendet wird.
     *
     * Der Container muss so aussehen:
     * <div class="container">
     *     <div id="loading" class="loading hidden">
     *         Loading ...
     *     </div>
     * </div>
     */
    insertContainer() {
        const body = document.getElementsByTagName('body')

        if (null !== body[0] && undefined !== body[0]) {
            const loadingDiv = document.createElement("div")
            loadingDiv.classList.add('hidden')
            loadingDiv.classList.add('loading')
            loadingDiv.id = "loading"

            const container = document.createElement("div")
            container.classList.add('container')
            container.appendChild(loadingDiv)

            body[0].appendChild(container)
        }
    }
}
