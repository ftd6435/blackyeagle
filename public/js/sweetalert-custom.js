/**
 * ============================================
 * SWEETALERT2 + LIVEWIRE INTEGRATION
 * ============================================
 * Ajoutez ce code dans public/js/app.js
 * OU directement dans votre layout avant </body>
 */

// Configuration d'un toast type "Laravel Forge" (bas-centre)
const ForgeToast = Swal.mixin({
    toast: true,
    position: 'bottom',
    backdrop: false,
    showConfirmButton: false,
    showCloseButton: true,
    timer: 3000,
    timerProgressBar: true,
    iconColor: '#ffffff',
    background: '#111827', // gris très foncé
    color: '#ffffff', // texte blanc
    customClass: {
        popup: 'shadow-lg rounded-3 py-3 px-4',
        title: 'fw-semibold',
    },
    didOpen: (toast) => {
        // Force remove any backdrop/overlay the library may inject
        const container = toast.closest('.swal2-container');
        if (container) {
            container.style.setProperty('background', 'transparent', 'important');
            container.style.setProperty('background-color', 'transparent', 'important');
            container.style.setProperty('backdrop-filter', 'none', 'important');
            container.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
            container.style.setProperty('pointer-events', 'none', 'important');
            container.style.setProperty('box-shadow', 'none', 'important');
        }
        toast.style.setProperty('pointer-events', 'auto', 'important');
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    },
});

// Fonction globale pour confirmer avec SweetAlert2
window.confirmDelete = function(id, componentName, itemName = 'cet élément') {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: `Voulez-vous vraiment supprimer ${itemName} ?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Dispatch l'événement de suppression au composant Livewire
            Livewire.dispatch('confirmDelete', { id: id });

            // Afficher un message de chargement
            Swal.fire({
                title: 'Suppression en cours...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }
    });
};

// Confirmation spécifique pour la suppression d'une sous-catégorie
window.confirmSubcategoryDelete = function(id, itemName = 'cette sous-catégorie') {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: `Voulez-vous vraiment supprimer ${itemName} ?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            // Déclencher l'événement Livewire qui appellera deleteSubcategory
            Livewire.dispatch('confirm-subcategory-delete', { id: id });
        }
    });
};

// Écouter les événements Livewire pour fermer le loading et afficher le résultat
document.addEventListener('livewire:initialized', () => {

    // Événement de confirmation de suppression
    Livewire.on('confirm-delete', (event) => {
        const id = event.id;
        const itemName = event.itemName || 'cet élément';

        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: `Voulez-vous vraiment supprimer ${itemName} ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer la suppression
                Livewire.dispatch('confirmDelete', { id: id });

                // Afficher loading
                Swal.fire({
                    title: 'Suppression en cours...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }
        });
    });

    // Événement de succès (toast Forge)
    Livewire.on('delete-success', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || "L'élément a été supprimé avec succès.",
        });
    });

    // Événement d'erreur (toast Forge)
    Livewire.on('delete-error', (event) => {
        ForgeToast.fire({
            icon: 'error',
            title: event.message || 'Une erreur est survenue lors de la suppression.',
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR TOGGLE DEFAULT (DEVISE PAR DÉFAUT)
    // ============================================
    Livewire.on('confirm-toggle-default', (event) => {
        const id = event.id;
        const itemName = event.itemName || 'cet élément';
        const action = event.action || 'définir comme devise par défaut';
        const isCurrentDefault = event.isCurrentDefault || false;

        let htmlContent = `<div class="text-start">
            <p>Voulez-vous vraiment <strong>${action}</strong> la devise <strong>"${itemName}"</strong> ?</p>`;

        if (isCurrentDefault) {
            htmlContent += `<div class="alert alert-info small mt-2 mb-0">
                <i class="fas fa-info-circle me-2"></i>
                Une autre devise active sera automatiquement définie comme défaut si disponible.
            </div>`;
        } else if (action.includes('définir')) {
            htmlContent += `<div class="alert alert-info small mt-2 mb-0">
                <i class="fas fa-info-circle me-2"></i>
                Cette devise deviendra la devise par défaut du système.
            </div>`;
        }

        htmlContent += '</div>';

        Swal.fire({
            title: action.includes('définir') ? 'Définir comme devise par défaut ?' : 'Retirer devise par défaut ?',
            html: htmlContent,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: action.includes('définir') ? '#28a745' : '#6c757d',
            cancelButtonColor: '#6c757d',
            confirmButtonText: action.includes('définir') ? 'Oui, définir' : 'Oui, retirer',
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn ${action.includes('définir') ? 'btn-success' : 'btn-secondary'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de devise par défaut
                Livewire.dispatch('confirmToggleDefault', { id: id });

                // Afficher loading
                Swal.fire({
                    title: 'Traitement en cours...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR TOGGLE STATUS (ACTIVE/INACTIVE)
    // ============================================
    Livewire.on('confirm-toggle-status', (event) => {
        const id = event.id;
        const itemName = event.itemName || 'cet élément';
        const action = event.action || 'modifier';
        const warning = event.warning || '';

        let htmlContent = `<div class="text-start">
            <p>Voulez-vous vraiment <strong>${action}</strong> la devise <strong>"${itemName}"</strong> ?</p>`;

        if (warning) {
            htmlContent += `<div class="alert alert-warning small mt-2 mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i>
                ${warning}
            </div>`;
        }

        htmlContent += '</div>';

        Swal.fire({
            title: action === 'désactiver' ? 'Désactiver la devise ?' : 'Activer la devise ?',
            html: htmlContent,
            icon: action === 'désactiver' ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: action === 'désactiver' ? '#f39c12' : '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: action === 'désactiver' ? 'Oui, désactiver' : 'Oui, activer',
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn ${action === 'désactiver' ? 'btn-warning' : 'btn-primary'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de statut
                Livewire.dispatch('confirmToggleStatus', { id: id });

                // Afficher loading
                Swal.fire({
                    title: action === 'désactiver' ? 'Désactivation en cours...' : 'Activation en cours...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }
        });
    });

    // Événement de succès général (toast Forge)
    Livewire.on('success', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || 'Opération effectuée avec succès.',
        });
    });

    // Événement d'erreur général (toast Forge)
    Livewire.on('error', (event) => {
        ForgeToast.fire({
            icon: 'error',
            title: event.message || 'Une erreur est survenue.',
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR USER MANAGEMENT
    // ============================================

    // Confirmation de changement de statut utilisateur
    Livewire.on('confirm-status-change', (event) => {
        const id = event.id;
        const userName = event.userName;
        const currentStatus = event.currentStatus;
        const action = currentStatus ? 'désactiver' : 'activer';
        const actionCapitalized = currentStatus ? 'Désactiver' : 'Activer';

        Swal.fire({
            title: 'Confirmation',
            html: `<div class="text-start">
                <p>Êtes-vous sûr de vouloir <strong>${action}</strong> le compte de <strong>${userName}</strong> ?</p>
                <div class="alert alert-${currentStatus ? 'warning' : 'info'} small mt-2 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    ${currentStatus ? 'L\'utilisateur ne pourra plus se connecter.' : 'L\'utilisateur pourra à nouveau se connecter.'}
                </div>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentStatus ? '#ffc107' : '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: actionCapitalized,
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn btn-${currentStatus ? 'warning' : 'success'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de statut
                Livewire.dispatch('toggleUserStatus', { userId: id });
            }
        });
    });

    // Confirmation de changement de rôle utilisateur
    Livewire.on('confirm-role-change', (event) => {
        const id = event.id;
        const userName = event.userName;
        const currentRole = event.currentRole;

        Swal.fire({
            title: 'Modifier le rôle',
            html: `<div class="text-start">
                <p class="mb-3">Sélectionnez le nouveau rôle pour <strong>${userName}</strong></p>
                <select id="swal-role-select" class="form-select">
                    <option value="">Sélectionnez un rôle</option>
                    <option value="admin" ${currentRole === 'admin' ? 'selected' : ''}>Administrateur</option>
                    <option value="user" ${currentRole === 'user' ? 'selected' : ''}>Utilisateur</option>
                </select>
                <div class="alert alert-info small mt-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Seul un super administrateur peut modifier les rôles.
                </div>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Mettre à jour',
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false,
            preConfirm: () => {
                const selectedRole = document.getElementById('swal-role-select').value;
                if (!selectedRole) {
                    Swal.showValidationMessage('Veuillez sélectionner un rôle');
                    return false;
                }
                return selectedRole;
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                // Confirmer le changement de rôle
                Livewire.dispatch('updateUserRole', {
                    userId: id,
                    newRole: result.value
                });
            }
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR CATEGORY MANAGEMENT
    // ============================================

    // Confirmation de changement de statut catégorie
    Livewire.on('confirm-category-status', (event) => {
        const id = event.id;
        const categoryName = event.categoryName;
        const currentStatus = event.currentStatus;
        const action = currentStatus ? 'désactiver' : 'activer';
        const actionCapitalized = currentStatus ? 'Désactiver' : 'Activer';

        Swal.fire({
            title: 'Confirmation',
            html: `<div class="text-start">
                <p>Êtes-vous sûr de vouloir <strong>${action}</strong> la catégorie <strong>${categoryName}</strong> ?</p>
                <div class="alert alert-${currentStatus ? 'warning' : 'info'} small mt-2 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    ${currentStatus ? 'Cette catégorie ne sera plus visible dans les formulaires.' : 'Cette catégorie redeviendra disponible.'}
                </div>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentStatus ? '#ffc107' : '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: actionCapitalized,
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn btn-${currentStatus ? 'warning' : 'success'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de statut
                Livewire.dispatch('toggleCategoryStatus', { categoryId: id });
            }
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR CLIENT MANAGEMENT
    // ============================================

    // Confirmation de changement de statut client
    Livewire.on('confirm-client-status', (event) => {
        const id = event.id;
        const clientName = event.clientName;
        const currentStatus = event.currentStatus;
        const action = currentStatus ? 'désactiver' : 'activer';
        const actionCapitalized = currentStatus ? 'Désactiver' : 'Activer';

        Swal.fire({
            title: 'Confirmation',
            html: `<div class="text-start">
                <p>Êtes-vous sûr de vouloir <strong>${action}</strong> le client <strong>${clientName}</strong> ?</p>
                <div class="alert alert-${currentStatus ? 'warning' : 'info'} small mt-2 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    ${currentStatus ? 'Ce client sera marqué comme inactif dans le système.' : 'Ce client sera réactivé dans le système.'}
                </div>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentStatus ? '#ffc107' : '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: actionCapitalized,
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn btn-${currentStatus ? 'warning' : 'success'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de statut
                Livewire.dispatch('toggleClientStatus', { clientId: id });
            }
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR PRODUCT MANAGEMENT
    // ============================================

    // Confirmation de changement de statut produit
    Livewire.on('confirm-product-status', (event) => {
        const id = event.id;
        const productName = event.productName;
        const currentStatus = event.currentStatus;
        const action = currentStatus ? 'désactiver' : 'activer';
        const actionCapitalized = currentStatus ? 'Désactiver' : 'Activer';

        Swal.fire({
            title: 'Confirmation',
            html: `<div class="text-start">
                <p>Êtes-vous sûr de vouloir <strong>${action}</strong> le package <strong>${productName}</strong> ?</p>
                <div class="alert alert-${currentStatus ? 'warning' : 'info'} small mt-2 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    ${currentStatus ? 'Ce package ne sera plus disponible pour les commandes.' : 'Ce package redeviendra disponible pour les commandes.'}
                </div>
            </div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentStatus ? '#ffc107' : '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: actionCapitalized,
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: `btn btn-${currentStatus ? 'warning' : 'success'} me-2`,
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer le changement de statut
                Livewire.dispatch('toggleProductStatus', { productId: id });
            }
        });
    });

    // ============================================
    // ÉVÉNEMENTS POUR ACHAT PRODUITS (BOOKING & PAYMENT)
    // ============================================

    // Success - Booking saved (toast Forge)
    Livewire.on('booking-saved', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || 'Réservation enregistrée avec succès.',
        });
    });

    // Error - Booking error (toast Forge)
    Livewire.on('booking-error', (event) => {
        ForgeToast.fire({
            icon: 'error',
            title: event.message || 'Une erreur est survenue.',
        });
    });

    // Confirm cancel booking
    Livewire.on('confirm-cancel-booking', (event) => {
        const id = event.id;
        const itemName = event.itemName || 'cette réservation';

        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: `Voulez-vous vraiment annuler ${itemName} ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, annuler',
            cancelButtonText: 'Non',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-warning me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer l'annulation
                Livewire.dispatch('confirmCancelBooking', { id: id });
            }
        });
    });

    // Booking cancelled (toast Forge)
    Livewire.on('booking-cancelled', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || 'Réservation annulée avec succès.',
        });
    });

    // Confirm delete booking
    Livewire.on('confirm-delete-booking', (event) => {
        const id = event.id;
        const itemName = event.itemName || 'cette réservation';

        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: `Voulez-vous vraiment supprimer ${itemName} ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Confirmer la suppression
                Livewire.dispatch('confirmDeleteBooking', { id: id });
            }
        });
    });

    // Booking deleted (toast Forge)
    Livewire.on('booking-deleted', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || 'Réservation supprimée avec succès.',
        });
    });

    // Success - Payment saved (toast Forge)
    Livewire.on('payment-saved', (event) => {
        ForgeToast.fire({
            icon: 'success',
            title: event.message || 'Paiement enregistré avec succès.',
        });
    });

    // Error - Payment error (toast Forge)
    Livewire.on('payment-error', (event) => {
        ForgeToast.fire({
            icon: 'error',
            title: event.message || 'Une erreur est survenue.',
        });
    });

});

