import './match.js';
import './errors.js';
import axios from 'axios';
import Toastify from 'toastify-js';

window.Toastify = Toastify;

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Support = {
    rupiah (number) {
        return new Intl.NumberFormat(
            "id-ID", {
            style: "currency",
            currency: "IDR",
        }).format(number);
    }
};

window.Debug = {
    trace(...val) {
        console.log(...val);
        console.trace();
        return val.length == 0 ? val : [...val];
    },
    traceAndStop(...val) {
        console.log(...val);
        throw 'stopped execution';
    },
}
