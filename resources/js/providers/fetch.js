export default {
    FETCH_TO_COMMON: async (url, service, params = {}) => {
        return axios.get(url, { params: { service: service, ...params } });
    },
    COMMON_V2: async (url, _params, fallback = () => { }) => {
        let service = _params;
        let params = {};
        if (typeof _params === 'object') {
            service = _params.service;
            params = _params.params;
        }

        return new Promise((resolve, reject) => {
            axios.get(url, { params: { service: service, ...params } })
                .then((response) => {
                    resolve(response);
                })
                .catch((error) => {
                    fallback(error);
                    reject(error);
                });
        });
    }
}
