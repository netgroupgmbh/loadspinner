"use strict";

/**
 * @since       06.11.2024 - 09:00
 * @author      Patrick Froch <info@netgroup.de>
 * @see         http://metgroup.de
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
                    this.activte()
                    form.submit()
                })
            }
        }
    }


    /**
     * Aktiviert den LoadSpinner.
     */
    activte() {
        const loadingDiv = document.getElementById('loading')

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
}
