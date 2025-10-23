// resources/js/bootstrap.js

import 'vite/modulepreload-polyfill';

import axios from 'axios';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
