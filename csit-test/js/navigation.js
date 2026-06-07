(function () {
    const publicPages = ['index.html', '', '/'];
    const page = location.pathname.split('/').pop();

    if (!publicPages.includes(page)) {
        if (sessionStorage.getItem('isAuthenticated') !== 'true') {
            window.location.href = 'index.html';
        }
    }
})();
