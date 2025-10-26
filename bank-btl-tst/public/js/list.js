/**
 * Script simplifié pour la gestion des filtres et de la recherche dans les transactions
 * Utilise DataTables avec filtrage par date et recherche globale uniquement
 */

// Declare the $ variable before using it
const $ = window.jQuery

$(document).ready(() => {
  // Configuration DataTables commune
  const tableConfig = {
    language: {
      url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json",
    },
    responsive: true,
    pageLength: 15,
    lengthMenu: [
      [10, 15, 25, 50, -1],
      [10, 15, 25, 50, "Tous"],
    ],
    order: [[1, "desc"]], // Trier par date décroissante
    columnDefs: [
      {
        targets: [4, 5], // Colonnes montants
        className: "text-end",
      },
      {
        targets: [6], // Colonne actions
        orderable: false,
        searchable: false,
      },
    ],
    dom:
      '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
      '<"row"<"col-sm-12"tr>>' +
      '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    searching: false, // Désactiver la recherche par défaut de DataTables
  }

  // Initialiser les tableaux
  const achatsTable = $("#achatsTable").DataTable(tableConfig)
  const ventesTable = $("#ventesTable").DataTable(tableConfig)

  // Fonction pour obtenir le tableau actif
  function getActiveTable() {
    const activeTab = document.querySelector(".nav-link.active").getAttribute("aria-controls")
    return activeTab === "achats" ? achatsTable : ventesTable
  }

  // Fonction de filtrage par date
  function filterByDate() {
    const dateFrom = $("#dateFrom").val()
    const dateTo = $("#dateTo").val()

    if (!dateFrom && !dateTo) {
      // Pas de filtre de date, afficher toutes les lignes
      $.fn.dataTable.ext.search.pop()
      achatsTable.draw()
      ventesTable.draw()
      return
    }

    // Supprimer le filtre précédent s'il existe
    if ($.fn.dataTable.ext.search.length > 0) {
      $.fn.dataTable.ext.search.pop()
    }

    // Ajouter le nouveau filtre
    $.fn.dataTable.ext.search.push((settings, data, dataIndex) => {
      const rowDate = new Date(data[1].split(" ")[0].split("/").reverse().join("-"))
      const fromDate = dateFrom ? new Date(dateFrom) : new Date("1900-01-01")
      const toDate = dateTo ? new Date(dateTo) : new Date("2100-12-31")

      return rowDate >= fromDate && rowDate <= toDate
    })

    // Redessiner les tableaux
    achatsTable.draw()
    ventesTable.draw()
  }

  // Fonction de recherche globale
  function globalSearch() {
    const searchTerm = $("#globalSearch").val()
    const activeTable = getActiveTable()

    // Appliquer la recherche au tableau actif
    activeTable.search(searchTerm).draw()
  }

  // Gestionnaires d'événements
  $("#dateFrom, #dateTo").on("change", () => {
    filterByDate()
  })

  $("#globalSearch").on("keyup", () => {
    // Délai pour éviter trop de requêtes
    clearTimeout(window.searchTimeout)
    window.searchTimeout = setTimeout(() => {
      globalSearch()
    }, 300)
  })

  // Bouton effacer
  $("#clearFilters").on("click", () => {
    // Réinitialiser les champs
    $("#dateFrom, #dateTo, #globalSearch").val("")

    // Effacer les filtres
    if ($.fn.dataTable.ext.search.length > 0) {
      $.fn.dataTable.ext.search.pop()
    }

    // Effacer la recherche et redessiner
    achatsTable.search("").draw()
    ventesTable.search("").draw()

    // Notification simple
    showNotification("Filtres effacés", "info")
  })

  // Gestionnaire pour les changements d'onglets
  $('button[data-bs-toggle="tab"]').on("shown.bs.tab", () => {
    // Redessiner le tableau actif et appliquer la recherche
    setTimeout(() => {
      const activeTable = getActiveTable()
      const searchTerm = $("#globalSearch").val()
      activeTable.columns.adjust()
      if (searchTerm) {
        activeTable.search(searchTerm).draw()
      }
    }, 100)
  })

  // Fonction pour afficher les notifications
  function showNotification(message, type = "success") {
    const alertClass = type === "success" ? "alert-success" : type === "error" ? "alert-danger" : "alert-info"

    const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 250px;" role="alert">
                <i class="fas fa-${
                  type === "success" ? "check-circle" : type === "error" ? "exclamation-circle" : "info-circle"
                } me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `

    $("body").append(alertHtml)

    // Auto-hide après 3 secondes
    setTimeout(() => {
      $(".alert").fadeOut(function () {
        $(this).remove()
      })
    }, 3000)
  }

  // Raccourci clavier Enter pour la recherche
  $("#globalSearch").on("keypress", (e) => {
    if (e.which === 13) {
      // Touche Enter
      globalSearch()
    }
  })

  console.log("Système de filtrage simplifié initialisé")
})
