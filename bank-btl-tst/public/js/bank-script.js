/*
 * Fichier de scripts JavaScript généraux pour l'application bancaire.
 * Contient des fonctions utilitaires et des comportements globaux.
 */

document.addEventListener("DOMContentLoaded", () => {
    // Animation des cartes au chargement de la page
    const cards = document.querySelectorAll(".form-card")
    cards.forEach((card, index) => {
      card.style.animationDelay = `${index * 0.1}s` // Délai pour un effet d'apparition en cascade
    })
  
    // Auto-hide des alertes après 5 secondes
    const alerts = document.querySelectorAll(".alert")
    alerts.forEach((alert) => {
      setTimeout(() => {
        if (alert && alert.parentNode) {
          alert.style.opacity = "0" // Fait disparaître l'alerte
          setTimeout(() => {
            alert.remove() // Supprime l'alerte du DOM après la transition
          }, 300)
        }
      }, 5000)
    })
  
    // Confirmation avant suppression (exemple, si des boutons de suppression sont ajoutés)
    document.querySelectorAll(".btn-danger").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        if (!confirm("Êtes-vous sûr de vouloir effectuer cette action ?")) {
          e.preventDefault() // Empêche l'action par défaut si l'utilisateur annule
        }
      })
    })
  
    // Format des nombres dans les champs de montant (toFixed(3) au blur)
    const amountInputs = document.querySelectorAll('input[type="number"]')
    amountInputs.forEach((input) => {
      input.addEventListener("blur", function () {
        if (this.value) {
          const value = Number.parseFloat(this.value)
          if (!isNaN(value)) {
            this.value = value.toFixed(3) // Formate à 3 décimales
          }
        }
      })
    })
  
    // Les validations spécifiques aux formulaires sont gérées dans leurs propres fichiers Blade.
    // Ce fichier contient les fonctions utilitaires pour la validation.
  
    /**
     * Affiche un message d'erreur sous un champ de formulaire.
     * @param {HTMLElement} field - Le champ de formulaire.
     * @param {string} message - Le message d'erreur à afficher.
     */
    window.showFieldError = (field, message) => {
      let errorDiv = field.parentNode.querySelector(".invalid-feedback")
      if (!errorDiv) {
        // Crée le div d'erreur s'il n'existe pas
        errorDiv = document.createElement("small")
        errorDiv.className = "text-danger invalid-feedback"
        field.parentNode.appendChild(errorDiv)
      }
      errorDiv.textContent = message
      errorDiv.style.display = "block" // Rend le message visible
      field.classList.add("is-invalid") // Ajoute la classe d'erreur Bootstrap
      field.classList.remove("is-valid") // Retire la classe de succès
    }
  
    /**
     * Efface le message d'erreur et les styles de validation d'un champ.
     * @param {HTMLElement} field - Le champ de formulaire.
     */
    window.clearFieldError = (field) => {
      const errorDiv = field.parentNode.querySelector(".invalid-feedback")
      if (errorDiv) {
        errorDiv.textContent = ""
        errorDiv.style.display = "none" // Cache le message
      }
      field.classList.remove("is-invalid", "is-valid") // Retire les classes de validation
    }
  })
  
  // Fonctions utilitaires globales accessibles via window.BTL
  window.BTL = {
    /**
     * Formate un montant en devise.
     * @param {number} amount - Le montant à formater.
     * @param {string} currency - Le code de la devise (ex: "TND").
     * @returns {string} Le montant formaté.
     */
    formatCurrency: (amount, currency = "TND") =>
      new Intl.NumberFormat("fr-TN", {
        style: "currency",
        currency: currency,
        minimumFractionDigits: 3,
      }).format(amount),
  
    /**
     * Formate une date.
     * @param {string|Date} date - La date à formater.
     * @returns {string} La date formatée.
     */
    formatDate: (date) => new Intl.DateTimeFormat("fr-TN").format(new Date(date)),
  
    /**
     * Affiche une notification temporaire en haut de la page.
     * @param {string} message - Le message de la notification.
     * @param {string} type - Le type de notification (info, success, danger, warning).
     */
    showNotification: (message, type = "info") => {
      const alertDiv = document.createElement("div")
      alertDiv.className = `alert alert-${type} alert-dismissible fade show`
      alertDiv.innerHTML = `
              ${message}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          `
  
      const container = document.querySelector(".container") // Cible le conteneur principal
      if (container) {
        container.insertBefore(alertDiv, container.firstChild) // Insère l'alerte en haut du conteneur
  
        // Auto-hide après 5 secondes
        setTimeout(() => {
          alertDiv.remove()
        }, 5000)
      }
    },
  }
  