document.addEventListener("DOMContentLoaded", function () {

    const loader = document.getElementById("loading-overlay");
    function showLoader() {
        if (loader) loader.style.display = "flex";
    }

    function hideLoader() {
        if (loader) loader.style.display = "none";
    }

    showLoader();


    const pdfModal = document.getElementById("pdfModal");
    const pdfFrame = document.getElementById("pdfFrame");
    const closePDF = document.getElementById("closePDF");

    const searchInput = document.getElementById("search");
    const typeSelect = document.getElementById("fType");
    const categorySelect = document.getElementById("fCategory");
    const startDate = document.getElementById("fStart");
    const endDate = document.getElementById("fEnd");
    const sortSelect = document.getElementById("fSort");

    const openFilter = document.getElementById("openFilter");
    const closeFilter = document.getElementById("closeFilter");
    const filterModal = document.getElementById("filterModal");



    /* ---------------- PDF MODAL ---------------- */
    // View button
    document.querySelectorAll(".view-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation(); // row click prevent
            pdfFrame.src = this.dataset.pdf;
            pdfModal.style.display = "flex";
        });
    });

    // Row / cells click
    document.querySelectorAll("#report_table tbody tr").forEach(row => {
        // Make all td except last column clickable
        row.querySelectorAll("td:not(:last-child)").forEach(cell => {
            cell.style.cursor = "pointer";
            cell.addEventListener("click", function () {
                const pdf = row.dataset.pdf;
                pdfFrame.src = pdf;
                pdfModal.style.display = "flex";
            });
        });
    });

    // Close modal
    closePDF.addEventListener("click", function () {
        pdfModal.style.display = "none";
        pdfFrame.src = "";
    });

    /* ---------------- FILTER LOGIC ---------------- */
    function applyFilters() {
        const search = searchInput.value.toLowerCase();
        const type = typeSelect.value.toLowerCase();
        const category = categorySelect.value.toLowerCase();
        const start = startDate.value;
        const end = endDate.value;
        const sort = sortSelect.value;

        let rows = Array.from(document.querySelectorAll("#report_table tbody tr"));

        rows.forEach(row => {
            const name = row.cells[0].innerText.toLowerCase();
            const rtype = row.cells[1].innerText.toLowerCase();
            const rcat = row.cells[2].innerText.toLowerCase();
            const rdate = row.dataset.date || "";

            let show = name.includes(search);
            if (type && !rtype.includes(type)) show = false;
            if (category && !rcat.includes(category)) show = false;
            if (start && rdate < start) show = false;
            if (end && rdate > end) show = false;

            row.style.display = show ? "" : "none";
        });

        // Sorting
        if (sort) {
            rows.sort((a, b) => {
                let colIndex = sort === "name" ? 0 : sort === "type" ? 1 : 2;
                return a.cells[colIndex].innerText.localeCompare(b.cells[colIndex].innerText);
            });

            const tbody = document.querySelector("#report_table tbody");
            rows.forEach(r => tbody.appendChild(r));
        }
    }

    // Filter events
    searchInput.addEventListener("keyup", applyFilters);
    typeSelect.addEventListener("change", () => { applyFilters(); closeFilterModal(); });
    categorySelect.addEventListener("change", () => { applyFilters(); closeFilterModal(); });
    startDate.addEventListener("change", () => { applyFilters(); closeFilterModal(); });
    endDate.addEventListener("change", () => { applyFilters(); closeFilterModal(); });
    sortSelect.addEventListener("change", () => { applyFilters(); closeFilterModal(); });

    // Filter modal open/close
    openFilter.addEventListener("click", () => filterModal.classList.toggle("hidden"));
    closeFilter.addEventListener("click", () => {
        typeSelect.value = "";
        categorySelect.value = "";
        startDate.value = "";
        endDate.value = "";
        sortSelect.value = "";
        applyFilters();
        closeFilterModal();
    });

    function closeFilterModal() {
        filterModal.classList.add("hidden");
    }

    document.addEventListener("click", function (e) {
        if (!filterModal.classList.contains("hidden")) {
            if (!filterModal.contains(e.target) && !openFilter.contains(e.target)) {
                closeFilterModal();
            }
        }
    });
    hideLoader();
});
