import axios from 'axios';

// Attach the axios instance to the global window object for easy access.
window.axios = axios;

// Set the default request header to allow Laravel to detect AJAX requests.
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';