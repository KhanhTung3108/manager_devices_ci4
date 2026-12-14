
document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('page-content');
    const navigation = document.getElementById('navigation');

    if (!content || !navigation) return;

    // Tải nội dung trang
    async function loadPage(url, addHistory = true) {
        try {
            content.innerHTML = `
                <div class="d-flex justify-content-center align-items-center p-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Không thể tải trang: ' + response.status);
            }

            const html = await response.text();

            content.innerHTML = html;

            // Cập nhật trạng thái menu
            updateActiveMenu(url);

            // Lưu lịch sử trình duyệt
            if (addHistory) {
                history.pushState({ page: url }, '', '?page=' + encodeURIComponent(url));
            }

            // Cuộn về đầu nội dung
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        } catch (error) {
            console.error(error);

            content.innerHTML = `
                <div class="container-fluid py-4">
                    <div class="alert alert-danger">
                        <h5><i class="bi bi-exclamation-triangle"></i> Lỗi tải trang</h5>
                        Không thể tải nội dung. Vui lòng kiểm tra đường dẫn hoặc máy chủ PHP.
                    </div>
                </div>
            `;
        }
    }

    // Cập nhật menu đang được chọn
    function updateActiveMenu(url) {
        const links = navigation.querySelectorAll('a[data-page]');

        links.forEach(function (link) {
            link.classList.remove('active');
        });

        const activeLink = Array.from(links).find(function (link) {
            return link.dataset.page === url;
        });

        if (activeLink) {
            activeLink.classList.add('active');

            // Mở menu cha nếu là menu con
            const treeview = activeLink.closest('.nav-treeview');

            if (treeview) {
                const parentItem = treeview.closest('.nav-item');
                const parentLink = parentItem?.querySelector(':scope > .nav-link');

                treeview.style.display = 'block';

                if (parentLink) {
                    parentLink.classList.add('active');
                }

                parentItem?.classList.add('menu-open');
            }
        }
    }

    // Bắt sự kiện click menu
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[data-page]');

        if (!link) return;

        event.preventDefault();

        const url = link.dataset.page;

        if (url) {
            loadPage(url);
        }
    });

    // Xử lý nút Back / Forward của trình duyệt
    window.addEventListener('popstate', function () {
        const params = new URLSearchParams(window.location.search);
        const page = params.get('page');

        if (page) {
            loadPage(page, false);
        } else {
            loadPage('pages/dashboard/index.php', false);
        }
    });

    // Mở trang theo URL nếu có tham số page
    const params = new URLSearchParams(window.location.search);
    const initialPage = params.get('page');

    if (initialPage) {
        loadPage(initialPage, false);
    }
});
