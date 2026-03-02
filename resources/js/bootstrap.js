import axios from 'axios';
window.axios = axios;
https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
