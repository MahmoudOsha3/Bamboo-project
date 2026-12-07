(function () {
    document.querySelectorAll('[data-admin-list]').forEach(function (list) {
        var tableBody = list.querySelector('tbody');
        var search = list.querySelector('[data-admin-search]');
        var emptyMessage = list.querySelector('[data-admin-empty]');
        var previousButton = list.querySelector('[data-page-previous]');
        var nextButton = list.querySelector('[data-page-next]');
        var pageStatus = list.querySelector('[data-page-status]');
        var pageSize = Math.max(1, Number(list.dataset.pageSize) || 10);
        var currentPage = 1;

        function renderPage() {
            var rows = Array.from(tableBody.querySelectorAll('[data-admin-row]'));
            var query = search ? search.value.trim().toLocaleLowerCase() : '';
            var matchingRows = rows.filter(function (row) {
                var searchableText = row.dataset.search || row.textContent;
                return searchableText.toLocaleLowerCase().includes(query);
            });
            var pageCount = Math.max(1, Math.ceil(matchingRows.length / pageSize));

            currentPage = Math.min(currentPage, pageCount);

            rows.forEach(function (row) {
                row.hidden = true;
            });

            matchingRows.slice((currentPage - 1) * pageSize, currentPage * pageSize).forEach(function (row) {
                row.hidden = false;
            });

            emptyMessage.hidden = matchingRows.length > 0;
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= pageCount || matchingRows.length === 0;
            pageStatus.textContent = pageStatus.dataset.template
                .replace(':current', currentPage)
                .replace(':total', pageCount);
        }

        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderPage();
            }
        });

        nextButton.addEventListener('click', function () {
            currentPage++;
            renderPage();
        });

        if (search) search.addEventListener('input', function () {
            currentPage = 1;
            renderPage();
        });

        document.addEventListener('admin-table-change', function () {
            currentPage = 1;
            renderPage();
        });

        renderPage();
    });
})();
