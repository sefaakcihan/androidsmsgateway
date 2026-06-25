document.addEventListener("DOMContentLoaded", () => {
    bindConfirmActions();
    initDataTables();
});

function bindConfirmActions() {
    document.querySelectorAll("[data-confirm]").forEach((element) => {
        element.addEventListener("click", (event) => {
            const message = element.getAttribute("data-confirm") || "Devam etmek istiyor musunuz?";

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

function initDataTables() {
    if (typeof window.DataTable !== "function") {
        return;
    }

    const tables = document.querySelectorAll("table:not([data-datatable='off'])");

    tables.forEach((table) => {
        if (table.dataset.datatableInitialized === "1") {
            return;
        }

        const bodyRows = table.querySelectorAll("tbody tr").length;
        const pageLength = bodyRows > 25 ? 25 : 10;

        new window.DataTable(table, {
            order: [],
            pageLength,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: "Ara:",
                lengthMenu: "_MENU_ kayıt göster",
                info: "_TOTAL_ kayıttan _START_ - _END_ arası",
                infoEmpty: "Kayıt bulunamadı",
                emptyTable: "Tabloda veri yok",
                zeroRecords: "Eşleşen kayıt yok",
                paginate: {
                    first: "İlk",
                    previous: "Önceki",
                    next: "Sonraki",
                    last: "Son",
                },
            },
        });

        table.dataset.datatableInitialized = "1";
    });
}
