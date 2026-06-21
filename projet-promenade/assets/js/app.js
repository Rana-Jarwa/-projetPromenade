/**
 * assets/js/app.js
 * Comportements front-end :
 *   1) Recherche live + filtre par difficulté (index.php)
 *   2) Pré-remplissage et confirmation de la modale de suppression
 *   3) Validation du formulaire côté client (ajouter.php / modifier.php)
 *   4) Aperçu en direct de la photo à partir de l'URL saisie
 *   5) Disparition automatique des messages flash
 */

document.addEventListener('DOMContentLoaded', function () {
    initLiveSearch();
    initDeleteModal();
    initFormValidation();
    initPhotoPreview();
    initFlashAutoDismiss();
});

/* ----------------------------------------------------------------------- */
/* 1) Recherche live + filtre difficulté                                   */
/* ----------------------------------------------------------------------- */

function normalize(str) {
    return (str || '')
        .toString()
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, ''); // retire les accents
}

function initLiveSearch() {
    var searchInput = document.getElementById('liveSearch');
    var difficulteSelect = document.getElementById('filterDifficulte');
    var cards = document.querySelectorAll('.trail-card-col');
    var emptyState = document.getElementById('emptyState');

    if (!searchInput || cards.length === 0) {
        return;
    }

    function applyFilters() {
        var query = normalize(searchInput.value.trim());
        var difficulte = difficulteSelect ? difficulteSelect.value : '';
        var visibleCount = 0;

        cards.forEach(function (card) {
            var nom = normalize(card.getAttribute('data-nom'));
            var lieu = normalize(card.getAttribute('data-lieu'));
            var cardDifficulte = card.getAttribute('data-difficulte') || '';

            var matchesQuery = query === '' || nom.indexOf(query) !== -1 || lieu.indexOf(query) !== -1;
            var matchesDifficulte = difficulte === '' || cardDifficulte === difficulte;

            var visible = matchesQuery && matchesDifficulte;
            card.classList.toggle('d-none', !visible);

            if (visible) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount !== 0);
        }
    }

    searchInput.addEventListener('input', applyFilters);
    if (difficulteSelect) {
        difficulteSelect.addEventListener('change', applyFilters);
    }
}

/* ----------------------------------------------------------------------- */
/* 2) Modale de confirmation de suppression                                */
/* ----------------------------------------------------------------------- */

function initDeleteModal() {
    var modalEl = document.getElementById('deleteModal');
    if (!modalEl) {
        return;
    }

    modalEl.addEventListener('show.bs.modal', function (event) {
        var trigger = event.relatedTarget;
        if (!trigger) {
            return;
        }

        var id = trigger.getAttribute('data-id');
        var nom = trigger.getAttribute('data-nom') || 'cette promenade';

        var idField = modalEl.querySelector('#deleteId');
        var textField = modalEl.querySelector('#deleteModalText');

        if (idField) {
            idField.value = id;
        }
        if (textField) {
            textField.textContent = 'Voulez-vous vraiment supprimer « ' + nom + ' » ?';
        }
    });
}

/* ----------------------------------------------------------------------- */
/* 3) Validation du formulaire (ajout / modification)                      */
/* ----------------------------------------------------------------------- */

function initFormValidation() {
    var form = document.getElementById('promenadeForm');
    if (!form) {
        return;
    }

    var rules = {
        nom: function (field) {
            return field.value.trim().length >= 3 || 'Le nom doit contenir au moins 3 caractères.';
        },
        lieu: function (field) {
            return field.value.trim().length >= 2 || 'Le lieu doit contenir au moins 2 caractères.';
        },
        description: function (field) {
            return field.value.trim().length >= 10 || 'La description doit contenir au moins 10 caractères.';
        },
        distance_km: function (field) {
            var v = parseFloat(field.value);
            return (!isNaN(v) && v > 0 && v <= 999.9) || 'Indiquez une distance valide (entre 0,1 et 999,9 km).';
        },
        duree_minutes: function (field) {
            var v = parseInt(field.value, 10);
            return (!isNaN(v) && v >= 1 && v <= 2000) || 'Indiquez une durée valide (entre 1 et 2000 minutes).';
        },
        date_promenade: function (field) {
            return field.value.trim() !== '' || 'Veuillez choisir une date.';
        },
        difficulte: function (field) {
            return field.value.trim() !== '' || 'Veuillez choisir un niveau de difficulté.';
        },
        photo_url: function (field) {
            if (field.value.trim() === '') {
                return true; // champ optionnel
            }
            try {
                new URL(field.value.trim());
                return true;
            } catch (err) {
                return "L'URL de la photo n'est pas valide.";
            }
        }
    };

    form.addEventListener('submit', function (event) {
        var firstInvalid = null;

        Object.keys(rules).forEach(function (name) {
            var field = form.elements[name];
            if (!field) {
                return;
            }

            var result = rules[name](field);
            var feedback = field.parentElement.querySelector('.invalid-feedback');

            if (result === true) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
                if (feedback && typeof result === 'string') {
                    feedback.textContent = result;
                }
                if (!firstInvalid) {
                    firstInvalid = field;
                }
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });

    // Retire le style d'erreur dès que l'utilisateur corrige un champ
    form.addEventListener('input', function (event) {
        if (event.target.classList.contains('is-invalid')) {
            event.target.classList.remove('is-invalid');
        }
    });
}

/* ----------------------------------------------------------------------- */
/* 4) Aperçu en direct de la photo                                         */
/* ----------------------------------------------------------------------- */

function initPhotoPreview() {
    var input = document.getElementById('photo_url');
    var preview = document.getElementById('photoPreview');

    if (!input || !preview) {
        return;
    }

    var defaultSrc = preview.getAttribute('src');
    var timer = null;

    input.addEventListener('input', function () {
        clearTimeout(timer);
        var url = input.value.trim();

        timer = setTimeout(function () {
            preview.src = url !== '' ? url : defaultSrc;
        }, 300);
    });

    preview.addEventListener('error', function () {
        preview.src = defaultSrc;
    });
}

/* ----------------------------------------------------------------------- */
/* 5) Disparition automatique des messages flash                           */
/* ----------------------------------------------------------------------- */

function initFlashAutoDismiss() {
    var alerts = document.querySelectorAll('.flash-stack .alert');

    alerts.forEach(function (alertEl) {
        setTimeout(function () {
            if (window.bootstrap && window.bootstrap.Alert) {
                var instance = window.bootstrap.Alert.getOrCreateInstance(alertEl);
                instance.close();
            } else {
                alertEl.remove();
            }
        }, 6000);
    });
}
